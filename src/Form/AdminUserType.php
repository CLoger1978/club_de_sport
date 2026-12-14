<?php

namespace App\Form;

use App\Entity\Groupe;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Range;

class AdminUserType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email', EmailType::class, ['label' => 'Adresse e-mail'])
            ->add('prenom', null, ['label' => 'Prénom'])
            ->add('nom', null, ['label' => 'Nom'])
            ->add('dateNaissance', DateType::class, [
                'label' => 'Date de naissance',
                'widget' => 'single_text',
            ])
            ->add('roles', ChoiceType::class, [
                'label' => 'Rôles',
                'choices' => [
                    'Sportif' => 'ROLE_USER',
                    'Animateur' => 'ROLE_ANIMATEUR',
                    'Responsable' => 'ROLE_RESPONSABLE',
                    'Administrateur' => 'ROLE_ADMIN',
                    'Super président' => 'ROLE_SUPER_PRESIDENT',
                ],
                'multiple' => true,
                'expanded' => true,
            ])
            ->add('numero', IntegerType::class, [
                'label' => 'Numéro du sportif',
                'required' => false,
                'constraints' => [new Range(min: 1)],
            ])
            ->add('groupe', EntityType::class, [
                'class' => Groupe::class,
                'choice_label' => 'nom',
                'label' => 'Groupe',
                'placeholder' => 'Aucun groupe',
                'required' => false,
            ])
            ->add('nouveauMotDePasse', PasswordType::class, [
                'label' => 'Nouveau mot de passe',
                'mapped' => false,
                'required' => false,
                'help' => 'Laisser vide pour conserver le mot de passe actuel.',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
