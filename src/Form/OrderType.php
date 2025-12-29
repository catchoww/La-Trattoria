<?php

namespace App\Form;

use App\Entity\Order;
use App\Entity\Table;
use App\Entity\MenuItem;
use App\Entity\OrderStatus;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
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
                    // Id comme numéro + nb de places
                    return sprintf('Table %d (%d places)', $table->getId(), $table->getPlaces());
                },
                'placeholder' => 'Choisissez une table',
                'required' => false,
                'label' => 'Table',
            ])
            ->add('relation', EntityType::class, [
                'class' => MenuItem::class,
                'choice_label' => 'name',
                'multiple' => true,
                'expanded' => true,
                'label' => 'Plats',
            ])
            // Statut de la commande
            ->add('status', EntityType::class, [
                'class' => OrderStatus::class,
                'choice_label' => 'name',
                'placeholder' => 'Choisissez un statut',
                'label' => 'Statut',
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

