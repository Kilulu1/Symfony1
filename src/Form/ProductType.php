<?php

namespace App\Form;

use App\Entity\Product;
use App\Entity\Warehouse;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ProductType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, ['label' => 'Название'])
            ->add('description', TextareaType::class, [
                'label' => 'Описание', 'required' => false,
            ])
            ->add('price', MoneyType::class, [
                'label' => 'Цена', 'currency' => 'RUB',
            ])
            ->add('weight', NumberType::class, [
                'label' => 'Вес (кг)', 'scale' => 2,
            ])
            ->add('warehouse', EntityType::class, [
                'class' => Warehouse::class,
                'label' => 'Склад',
                'placeholder' => '— выберите склад —',
            ])
            ->add('save', SubmitType::class, ['label' => 'Добавить товар']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Product::class]);
    }
}
