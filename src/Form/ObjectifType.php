<?php

namespace App\Form;

use App\Entity\Objectif;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ObjectifType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titre')
            ->add('description')
            ->add('statut')
            ->add('commentaireEntraineur', null, ['label' => 'Commentaire de l’entraîneur'])
            ->add('sportif', EntityType::class, [
                'class' => User::class,
                'choice_label' => 'email', // Affiche l'adresse email au lieu de l'ID dans la liste déroulante
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Objectif::class,
        ]);
    }
}