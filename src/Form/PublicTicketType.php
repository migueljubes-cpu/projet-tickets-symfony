<?php

namespace App\Form;

use App\Entity\Category;
use App\Entity\Ticket;
use App\Repository\CategoryRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class PublicTicketType extends AbstractType
{
    public function buildForm(
        FormBuilderInterface $builder,
        array $options
    ): void {
        $builder
            ->add('authorEmail', EmailType::class, [
                'label' => 'Adresse e-mail',
                'attr' => [
                    'autocomplete' => 'email',
                    'placeholder' => 'client@example.com',
                ],
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'attr' => [
                    'rows' => 6,
                    'minlength' => 20,
                    'maxlength' => 250,
                    'placeholder' =>
                        'Décrivez votre demande entre 20 et 250 caractères.',
                ],
            ])
            ->add('category', EntityType::class, [
                'class' => Category::class,
                'choice_label' => 'name',
                'label' => 'Catégorie',
                'placeholder' => 'Choisissez une catégorie',
                'query_builder' => static fn (
                    CategoryRepository $repository
                ) => $repository
                    ->createQueryBuilder('category')
                    ->orderBy('category.name', 'ASC'),
            ])
            ->add('submit', SubmitType::class, [
                'label' => 'Envoyer le ticket',
                'attr' => [
                    'class' => 'button button-primary',
                ],
            ]);
    }

    public function configureOptions(
        OptionsResolver $resolver
    ): void {
        $resolver->setDefaults([
            'data_class' => Ticket::class,
        ]);
    }
}