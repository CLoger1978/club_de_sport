<?php

namespace App\Tests\Service;

use App\Entity\User;
use App\Repository\CompetitionRepository;
use App\Repository\GroupeRepository;
use App\Repository\UserRepository;
use App\Service\ImportService;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class ImportServiceTest extends TestCase
{
    /** @var list<string> */
    private array $temporaryFiles = [];

    protected function tearDown(): void
    {
        foreach ($this->temporaryFiles as $path) {
            if (is_file($path)) {
                unlink($path);
            }
        }
    }

    public function testCreatesAthleteAndReturnsOneTimePassword(): void
    {
        $entityManager = $this->createMock(EntityManagerInterface::class);
        $entityManager->expects(self::once())
            ->method('wrapInTransaction')
            ->willReturnCallback(static fn (callable $callback) => $callback());
        $entityManager->expects(self::once())->method('persist');

        $users = $this->createMock(UserRepository::class);
        $users->expects(self::once())->method('findOneBy')->willReturn(null);

        $hasher = $this->createMock(UserPasswordHasherInterface::class);
        $hasher->expects(self::once())
            ->method('hashPassword')
            ->willReturn('hashed-temporary-password');

        $service = new ImportService(
            $entityManager,
            $users,
            $this->createMock(CompetitionRepository::class),
            $this->createMock(GroupeRepository::class),
            $hasher,
        );

        $result = $service->import($this->uploadedFile('sportifs.json', json_encode([
            'sportifs' => [[
                'email' => 'lea@example.fr',
                'prenom' => 'Léa',
                'nom' => 'Martin',
                'dateNaissance' => '2007-05-03',
                'numero' => 12,
            ]],
        ], JSON_THROW_ON_ERROR)), 'sportifs');

        self::assertSame(1, $result['created']);
        self::assertSame(0, $result['updated']);
        self::assertSame('lea@example.fr', $result['credentials'][0]['email']);
        self::assertSame(16, strlen($result['credentials'][0]['password']));
    }

    public function testUpdatesExistingAthleteWithoutChangingRolesOrPassword(): void
    {
        $existing = (new User())
            ->setEmail('lea@example.fr')
            ->setPassword('existing-hash')
            ->setRoles(['ROLE_USER', 'ROLE_ADMIN']);

        $entityManager = $this->createMock(EntityManagerInterface::class);
        $entityManager->expects(self::once())
            ->method('wrapInTransaction')
            ->willReturnCallback(static fn (callable $callback) => $callback());
        $entityManager->expects(self::once())->method('persist')->with($existing);

        $users = $this->createMock(UserRepository::class);
        $users->expects(self::once())->method('findOneBy')->willReturn($existing);

        $hasher = $this->createMock(UserPasswordHasherInterface::class);
        $hasher->expects(self::never())->method('hashPassword');

        $service = new ImportService(
            $entityManager,
            $users,
            $this->createMock(CompetitionRepository::class),
            $this->createMock(GroupeRepository::class),
            $hasher,
        );

        $result = $service->import($this->uploadedFile('sportifs.json', json_encode([
            'sportifs' => [[
                'email' => 'LEA@example.fr',
                'prenom' => 'Léa',
                'nom' => 'Martin',
                'dateNaissance' => '2007-05-03',
            ]],
        ], JSON_THROW_ON_ERROR)), 'sportifs');

        self::assertSame(0, $result['created']);
        self::assertSame(1, $result['updated']);
        self::assertSame([], $result['credentials']);
        self::assertSame('existing-hash', $existing->getPassword());
        self::assertContains('ROLE_ADMIN', $existing->getRoles());
    }

    public function testRejectsXmlWithDoctypeBeforeImporting(): void
    {
        $entityManager = $this->createMock(EntityManagerInterface::class);
        $entityManager->expects(self::never())->method('wrapInTransaction');

        $service = new ImportService(
            $entityManager,
            $this->createMock(UserRepository::class),
            $this->createMock(CompetitionRepository::class),
            $this->createMock(GroupeRepository::class),
            $this->createMock(UserPasswordHasherInterface::class),
        );

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('DOCTYPE');

        $service->import($this->uploadedFile(
            'sportifs.xml',
            '<!DOCTYPE sportifs [<!ENTITY x "test">]><sportifs><sportif /></sportifs>',
        ), 'sportifs');
    }

    private function uploadedFile(string $name, string $content): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'm2l-import-');
        if ($path === false || file_put_contents($path, $content) === false) {
            self::fail('Unable to prepare a temporary import file.');
        }
        $this->temporaryFiles[] = $path;

        return new UploadedFile($path, $name, test: true);
    }
}
