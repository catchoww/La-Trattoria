<?php

namespace App\Form;

use App\Entity\MenuItem;
use App\Entity\Order;
use App\Entity\OrderStatus;
use App\Entity\Table;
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
                'required' => true,
                'label' => 'Table',
            ])
            // ENTRÉES
            ->add('menu_item_entrees', EntityType::class, [
                'class' => MenuItem::class,
                'choice_label' => function (MenuItem $item) {
                    return sprintf('%s - %.2f€', $item->getName(), $item->getPrice());
                },
                'label' => 'Entrées',
                'multiple' => true,
                'expanded' => true,
                'required' => false,
                'mapped' => false, // Important : pas mappé directement
                'query_builder' => function ($repository) {
                    return $repository->createQueryBuilder('m')
                        ->where('m.menuCategory = :category')
                        ->setParameter('category', 1)
                        ->orderBy('m.name', 'ASC');
                },
            ])

            // PLATS
            ->add('menu_item_plats', EntityType::class, [
                'class' => MenuItem::class,
                'choice_label' => function (MenuItem $item) {
                    return sprintf('%s - %.2f€', $item->getName(), $item->getPrice());
                },
                'label' => 'Plats',
                'multiple' => true,
                'expanded' => true,
                'required' => false,
                'mapped' => false,
                'query_builder' => function ($repository) {
                    return $repository->createQueryBuilder('m')
                        ->where('m.menuCategory = :category')
                        ->setParameter('category', 2)
                        ->orderBy('m.name', 'ASC');
                },
            ])

            // BOISSONS
            ->add('menu_item_boissons', EntityType::class, [
                'class' => MenuItem::class,
                'choice_label' => function (MenuItem $item) {
                    return sprintf('%s - %.2f€', $item->getName(), $item->getPrice());
                },
                'label' => 'Boissons',
                'multiple' => true,
                'expanded' => true,
                'required' => false,
                'mapped' => false,
                'query_builder' => function ($repository) {
                    return $repository->createQueryBuilder('m')
                        ->where('m.menuCategory = :category')
                        ->setParameter('category', 4)
                        ->orderBy('m.name', 'ASC');
                },
            ])

            // DESSERTS
            ->add('menu_item_desserts', EntityType::class, [
                'class' => MenuItem::class,
                'choice_label' => function (MenuItem $item) {
                    return sprintf('%s - %.2f€', $item->getName(), $item->getPrice());
                },
                'label' => 'Desserts',
                'multiple' => true,
                'expanded' => true,
                'required' => false,
                'mapped' => false,
                'query_builder' => function ($repository) {
                    return $repository->createQueryBuilder('m')
                        ->where('m.menuCategory = :category')
                        ->setParameter('category', 3)
                        ->orderBy('m.name', 'ASC');
                },
            ])
            ->add('status', EntityType::class, [
                'class' => OrderStatus::class,
                'choice_label' => 'name',
                'label' => 'Statut',
                'placeholder' => 'Choisir un statut',
                'required' => true,
            ]);
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Order::class,
        ]);
    }
}
