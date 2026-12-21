<?php

namespace App\Form;

use App\Entity\Director;
use App\Entity\Film;
use App\Entity\Genre;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class FilmType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, ['label' => 'Название'])
            ->add('year', NumberType::class, ['label' => 'Год', 'html5' => true])
            ->add('description', TextareaType::class, [
                'label' => 'Описание', 'required' => false,
            ])
            ->add('rating', NumberType::class, [
                'label' => 'Рейтинг (0–10)', 'required' => false, 'scale' => 1,
            ])
            ->add('genre', EntityType::class, [
                'class' => Genre::class, 'label' => 'Жанр', 'placeholder' => '— выберите —',
            ])
            ->add('director', EntityType::class, [
                'class' => Director::class, 'label' => 'Режиссёр', 'placeholder' => '— выберите —',
            ])
            ->add('poster', FileType::class, [
                'label' => 'Постер (изображение)',
                'mapped' => false,
                'required' => false,
                'constraints' => [
                    new \Symfony\Component\Validator\Constraints\File([
                        'maxSize' => '3M',
                        'mimeTypes' => ['image/jpeg', 'image/png', 'image/webp'],
                        'mimeTypesMessage' => 'Загрузите картинку JPG, PNG или WEBP',
                    ]),
                ],
            ])
            ->add('save', SubmitType::class, ['label' => 'Сохранить']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Film::class]);
    }
}
