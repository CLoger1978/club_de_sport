<?php

namespace App\Form;

use App\Entity\Entrainement;
use App\Entity\Groupe;
use App\Entity\User;
use App\Repository\GroupeRepository;
use App\Repository\UserRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Count;

class EntrainementType extends AbstractType
{
    public function __construct(
        private readonly GroupeRepository $groupeRepository,
        private readonly UserRepository $userRepository,
    ) {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $groupChoices = [
            'Toutes les équipes' => 'all',
            'Nageurs sans équipe' => 'none',
        ];
        foreach ($this->groupeRepository->findBy([], ['nom' => 'ASC']) as $groupe) {
            $groupChoices[$groupe->getNom()] = 'group_'.$groupe->getId();
        }

        $builder
            ->add('titre', null, ['label' => 'Nom de l’entraînement'])
            ->add('dateHeure', DateTimeType::class, [
                'label' => 'Date et heure',
                'widget' => 'single_text',
            ])
            ->add('groupeFiltre', ChoiceType::class, [
                'label' => 'Équipe des nageurs',
                'mapped' => false,
                'choices' => $groupChoices,
                'data' => 'all',
            ])
            ->add('nageurs', EntityType::class, $this->athleteFieldOptions('all'))
            ->add('entraineurs', EntityType::class, [
                'class' => User::class,
                'choices' => $this->findTrainers(),
                'choice_label' => static fn (User $user): string => $user->getPrenom().' '.$user->getNom(),
                'label' => 'Entraîneurs',
                'multiple' => true,
                'expanded' => true,
                'constraints' => [new Count(min: 1, minMessage: 'Sélectionnez au moins un entraîneur.')],
            ])
        ;

        $builder->addEventListener(FormEvents::PRE_SUBMIT, function (FormEvent $event): void {
            $data = $event->getData();
            $filter = is_array($data) && is_string($data['groupeFiltre'] ?? null)
                ? $data['groupeFiltre']
                : 'all';
            $event->getForm()->add('nageurs', EntityType::class, $this->athleteFieldOptions($filter));
        });
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Entrainement::class,
        ]);
    }

    private function athleteFieldOptions(string $filter): array
    {
        return [
            'class' => User::class,
            'choices' => $this->findAthletes($filter),
            'choice_label' => static fn (User $user): string => $user->getPrenom().' '.$user->getNom(),
            'group_by' => static fn (User $user): string => $user->getGroupe()?->getNom() ?? 'Sans équipe',
            'choice_attr' => static fn (User $user): array => [
                'data-groupe-id' => $user->getGroupe()?->getId() ?? 'none',
            ],
            'label' => 'Nageurs',
            'multiple' => true,
            'constraints' => [new Count(min: 1, minMessage: 'Sélectionnez au moins un nageur.')],
        ];
    }

    /**
     * @return list<User>
     */
    private function findAthletes(string $filter): array
    {
        $groupId = str_starts_with($filter, 'group_') ? substr($filter, 6) : null;
        $groupe = $groupId !== null && ctype_digit($groupId)
            ? $this->groupeRepository->find((int) $groupId)
            : null;

        return array_values(array_filter(
            $this->userRepository->findBy([], ['nom' => 'ASC', 'prenom' => 'ASC']),
            static function (User $user) use ($filter, $groupId, $groupe): bool {
                $roles = $user->getRoles();
                if (in_array('ROLE_ENTRAINEUR', $roles, true) || in_array('ROLE_ADMIN', $roles, true)) {
                    return false;
                }

                if ($filter === 'none') {
                    return $user->getGroupe() === null;
                }
                if ($groupId !== null) {
                    return $groupe !== null && $user->getGroupe() === $groupe;
                }

                return true;
            },
        ));
    }

    /**
     * @return list<User>
     */
    private function findTrainers(): array
    {
        return array_values(array_filter(
            $this->userRepository->findBy([], ['nom' => 'ASC', 'prenom' => 'ASC']),
            static fn (User $user): bool => in_array('ROLE_ENTRAINEUR', $user->getRoles(), true),
        ));
    }
}
