<?php

namespace App\Form;

use App\Entity\Category;
use App\Entity\Post;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;

class PostFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, [
                'label' => 'Titre de l\'article ',
                'attr' => [
                    'placeholder' => 'Titre de l\'article'
                ]
            ])
            ->add('slug', TextType::class, [
                'label' => 'Slug de l\'article', 
                'attr' => [
                    'placeholder' => 'Slug de l\'article'
                ]
            ])
            ->add('content', TextareaType::class, [
                'label' => 'Description de l\'article',
                'attr' => [
                    'placeholder' => 'Description de l\'article '
                ]
            ])
            ->add('image', FileType::class, [
                'label' => "Télecharger une image", 
            ])

            ->add('category', EntityType::class, [
                'label' => 'Nom de la catégorie',
                'class' => Category::class,
                'choice_label' => 'name',
            ])
            ->add('user', EntityType::class, [
                'label' => 'Prenom de l\'utilisateur concerné',
                'class' => User::class,
                'choice_label' => 'firstname',
            ])
            ->add('submit', SubmitType::class, [
                'label' => 'Ajouter un article',
                'attr' => [
                    'class' => 'w-100 mt-4 btn btn-dark'
                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Post::class,
        ]);
    }
}
