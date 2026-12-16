<?php

namespace App\Service;

use App\Entity\Competition;
use App\Entity\Groupe;
use App\Entity\User;
use App\Repository\CompetitionRepository;
use App\Repository\GroupeRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class ImportService
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private UserRepository $userRepository,
        private CompetitionRepository $competitionRepository,
        private GroupeRepository $groupeRepository,
        private UserPasswordHasherInterface $passwordHasher,
    ) {
    }

    /**
     * @return array{created: int, updated: int, credentials: list<array{email: string, password: string}>}
     */
    public function import(UploadedFile $file, string $type): array
    {
        if (!in_array($type, ['nageurs', 'sportifs', 'competitions'], true)) {
            throw new \InvalidArgumentException('Le type de données sélectionné est invalide.');
        }
        $type = $type === 'sportifs' ? 'nageurs' : $type;

        if ($file->getSize() > 2 * 1024 * 1024) {
            throw new \InvalidArgumentException('Le fichier dépasse la taille maximale de 2 Mo.');
        }

        $extension = strtolower($file->getClientOriginalExtension());
        if (!in_array($extension, ['json', 'xml'], true)) {
            throw new \InvalidArgumentException('Le fichier doit être au format JSON ou XML.');
        }

        $content = file_get_contents($file->getPathname());
        if ($content === false) {
            throw new \InvalidArgumentException('Le fichier importé est illisible.');
        }

        $rows = $extension === 'json'
            ? $this->parseJson($content, $type)
            : $this->parseXml($content, $type);

        if ($rows === []) {
            throw new \InvalidArgumentException('Le fichier ne contient aucun élément à importer.');
        }

        $records = $type === 'nageurs'
            ? $this->prepareAthletes($rows)
            : $this->prepareCompetitions($rows);

        return $this->entityManager->wrapInTransaction(function () use ($records, $type): array {
            $created = 0;
            $updated = 0;
            $credentials = [];

            foreach ($records as $record) {
                if ($type === 'nageurs') {
                    /** @var User|null $user */
                    $user = $record['existing'];
                    if ($user === null) {
                        $user = new User();
                        $user->setRoles(['ROLE_USER']);
                        $temporaryPassword = bin2hex(random_bytes(8));
                        $user->setPassword($this->passwordHasher->hashPassword($user, $temporaryPassword));
                        $credentials[] = ['email' => $record['email'], 'password' => $temporaryPassword];
                        ++$created;
                    } else {
                        ++$updated;
                    }

                    $user
                        ->setEmail($record['email'])
                        ->setNom($record['nom'])
                        ->setPrenom($record['prenom'])
                        ->setDateNaissance($record['dateNaissance'])
                        ->setNumero($record['numero'])
                        ->setGroupe($record['groupe']);
                    $this->entityManager->persist($user);

                    continue;
                }

                /** @var Competition|null $competition */
                $competition = $record['existing'];
                if ($competition === null) {
                    $competition = new Competition();
                    ++$created;
                } else {
                    ++$updated;
                }

                $competition
                    ->setNom($record['nom'])
                    ->setDateDebut($record['dateDebut'])
                    ->setLieu($record['lieu'])
                    ->setCategorie($record['categorie'])
                    ->setSport('Natation');
                $this->entityManager->persist($competition);
            }

            return ['created' => $created, 'updated' => $updated, 'credentials' => $credentials];
        });
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function parseJson(string $content, string $type): array
    {
        try {
            $data = json_decode($content, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $exception) {
            throw new \InvalidArgumentException('Le fichier JSON est invalide : '.$exception->getMessage(), previous: $exception);
        }

        $rows = is_array($data) && array_is_list($data)
            ? $data
            : (is_array($data)
                ? ($data[$type] ?? ($type === 'nageurs' ? ($data['sportifs'] ?? null) : null))
                : null);

        if (!is_array($rows) || !array_is_list($rows)) {
            throw new \InvalidArgumentException(sprintf('Le JSON doit contenir une liste "%s".', $type));
        }

        foreach ($rows as $index => $row) {
            if (!is_array($row) || array_is_list($row)) {
                throw new \InvalidArgumentException(sprintf('L’élément %d du JSON doit être un objet.', $index + 1));
            }
        }

        return $rows;
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function parseXml(string $content, string $type): array
    {
        if (preg_match('/<!DOCTYPE/i', $content) === 1) {
            throw new \InvalidArgumentException('Les déclarations DOCTYPE ne sont pas autorisées dans les fichiers XML.');
        }

        $previousErrorSetting = libxml_use_internal_errors(true);

        try {
            $xml = simplexml_load_string($content, \SimpleXMLElement::class, LIBXML_NONET | LIBXML_NOBLANKS);
            $rootName = $xml === false ? '' : $xml->getName();
            $itemName = $type === 'nageurs'
                ? match ($rootName) {
                    'nageurs' => 'nageur',
                    'sportifs' => 'sportif',
                    default => null,
                }
                : ($rootName === 'competitions' ? 'competition' : null);
            if ($xml === false || $itemName === null) {
                $expectedRoots = $type === 'nageurs' ? '<nageurs> (ou l’ancien format pour compatibilité)' : '<competitions>';
                throw new \InvalidArgumentException(sprintf('Le XML doit avoir une racine %s valide.', $expectedRoots));
            }

            $rows = [];
            foreach ($xml->{$itemName} as $item) {
                $row = [];
                foreach ($item->children() as $field) {
                    $row[$field->getName()] = trim((string) $field);
                }
                $rows[] = $row;
            }

            return $rows;
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previousErrorSetting);
        }
    }

    /**
     * @param list<array<string, mixed>> $rows
     * @return list<array{existing: ?User, email: string, nom: string, prenom: string, dateNaissance: \DateTime, numero: ?int, groupe: ?Groupe}>
     */
    private function prepareAthletes(array $rows): array
    {
        $records = [];
        $seenEmails = [];

        foreach ($rows as $index => $row) {
            $rowNumber = $index + 1;
            $email = strtolower($this->requiredString($row, 'email', $rowNumber));
            if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || strlen($email) > 180) {
                throw new \InvalidArgumentException(sprintf('L’adresse e-mail de la ligne %d est invalide.', $rowNumber));
            }
            if (isset($seenEmails[$email])) {
                throw new \InvalidArgumentException(sprintf('L’adresse e-mail "%s" apparaît plusieurs fois dans le fichier.', $email));
            }
            $seenEmails[$email] = true;

            $nom = $this->requiredString($row, 'nom', $rowNumber);
            $prenom = $this->requiredString($row, 'prenom', $rowNumber);
            if (strlen($nom) > 255 || strlen($prenom) > 255) {
                throw new \InvalidArgumentException(sprintf('Le nom ou le prénom de la ligne %d dépasse 255 caractères.', $rowNumber));
            }

            $dateNaissance = $this->parseDate($this->requiredString($row, 'dateNaissance', $rowNumber), $rowNumber, 'dateNaissance');
            $numeroValue = trim((string) ($row['numero'] ?? ''));
            $numero = null;
            if ($numeroValue !== '') {
                if (filter_var($numeroValue, FILTER_VALIDATE_INT) === false || (int) $numeroValue < 1) {
                    throw new \InvalidArgumentException(sprintf('Le numéro de la ligne %d doit être un entier positif.', $rowNumber));
                }
                $numero = (int) $numeroValue;
            }

            $groupeName = trim((string) ($row['groupe'] ?? ''));
            $groupe = null;
            if ($groupeName !== '') {
                if (strlen($groupeName) > 255) {
                    throw new \InvalidArgumentException(sprintf('Le nom du groupe de la ligne %d dépasse 255 caractères.', $rowNumber));
                }
                $groupe = $this->groupeRepository->findOneBy(['nom' => $groupeName]);
                if ($groupe === null) {
                    throw new \InvalidArgumentException(sprintf('Le groupe "%s" de la ligne %d n’existe pas.', $groupeName, $rowNumber));
                }
            }

            $records[] = [
                'existing' => $this->userRepository->findOneBy(['email' => $email]),
                'email' => $email,
                'nom' => $nom,
                'prenom' => $prenom,
                'dateNaissance' => $dateNaissance,
                'numero' => $numero,
                'groupe' => $groupe,
            ];
        }

        return $records;
    }

    /**
     * @param list<array<string, mixed>> $rows
     * @return list<array{existing: ?Competition, nom: string, dateDebut: \DateTime, lieu: string, categorie: string}>
     */
    private function prepareCompetitions(array $rows): array
    {
        $records = [];
        $seenKeys = [];

        foreach ($rows as $index => $row) {
            $rowNumber = $index + 1;
            $nom = $this->requiredString($row, 'nom', $rowNumber);
            $lieu = $this->requiredString($row, 'lieu', $rowNumber);
            $categorie = $this->requiredString($row, 'categorie', $rowNumber);
            if (strlen($nom) > 255 || strlen($lieu) > 255 || strlen($categorie) > 255) {
                throw new \InvalidArgumentException(sprintf('Le nom, le lieu ou la catégorie de la ligne %d dépasse 255 caractères.', $rowNumber));
            }

            $dateDebut = $this->parseDate($this->requiredString($row, 'dateDebut', $rowNumber), $rowNumber, 'dateDebut', true);
            $key = $this->normalizeKey($nom.'|'.$lieu).'|'.$dateDebut->format('Y-m-d H:i:s');
            if (isset($seenKeys[$key])) {
                throw new \InvalidArgumentException(sprintf('La compétition de la ligne %d est présente plusieurs fois dans le fichier.', $rowNumber));
            }
            $seenKeys[$key] = true;

            $records[] = [
                'existing' => $this->competitionRepository->findOneBy([
                    'nom' => $nom,
                    'dateDebut' => $dateDebut,
                    'lieu' => $lieu,
                ]),
                'nom' => $nom,
                'dateDebut' => $dateDebut,
                'lieu' => $lieu,
                'categorie' => $categorie,
            ];
        }

        return $records;
    }

    /**
     * @param array<string, mixed> $row
     */
    private function requiredString(array $row, string $field, int $rowNumber): string
    {
        $value = $row[$field] ?? null;
        if (!is_string($value) && !is_int($value)) {
            throw new \InvalidArgumentException(sprintf('Le champ "%s" est obligatoire à la ligne %d.', $field, $rowNumber));
        }

        $value = trim((string) $value);
        if ($value === '') {
            throw new \InvalidArgumentException(sprintf('Le champ "%s" est obligatoire à la ligne %d.', $field, $rowNumber));
        }

        return $value;
    }

    private function parseDate(string $value, int $rowNumber, string $field, bool $allowTime = false): \DateTime
    {
        $formats = $allowTime
            ? ['!Y-m-d\TH:i:s', '!Y-m-d\TH:i', '!Y-m-d H:i:s', '!Y-m-d']
            : ['!Y-m-d'];

        foreach ($formats as $format) {
            $date = \DateTime::createFromFormat($format, $value);
            $errors = \DateTime::getLastErrors();
            if ($date !== false
                && ($errors === false || ($errors['warning_count'] === 0 && $errors['error_count'] === 0))
                && $date->format(substr($format, 1)) === $value
            ) {
                return $date;
            }
        }

        $expected = $allowTime ? 'AAAA-MM-JJ ou AAAA-MM-JJTHH:MM[:SS]' : 'AAAA-MM-JJ';
        throw new \InvalidArgumentException(sprintf('Le champ "%s" de la ligne %d doit respecter le format %s.', $field, $rowNumber, $expected));
    }

    private function normalizeKey(string $value): string
    {
        $ascii = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value);

        return strtolower($ascii === false ? $value : $ascii);
    }
}
