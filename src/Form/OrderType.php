<?php
// src/Form/OrderType.php

namespace App\Form;

use App\Entity\Order;
use App\Entity\OrderStatus;
use App\Entity\Table;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class OrderType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('laTable', EntityType::class, [
                'class' => Table::class,
                'choice_label' => function (Table $table) {
                    return sprintf('Table %d (%d places)', $table->getId(), $table->getPlaces());
                },
                'placeholder' => 'Choisissez une table',
                'required' => true,
                'label' => 'Table',
                'attr' => ['class' => 'form-select'],
            ])
            ->add('status', EntityType::class, [
                'class' => OrderStatus::class,
                'choice_label' => 'name',
                'label' => 'Statut',
                'placeholder' => 'Choisir un statut',
                'required' => true,
                'attr' => ['class' => 'form-select'],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Order::class,
        ]);
    }
}
