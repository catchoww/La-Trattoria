<?php

namespace App\Controller\Admin;

use App\Entity\Restaurant;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class RestaurantCrudController extends BaseCrudController
{
    public static function getEntityFqcn(): string
    {
        return Restaurant::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        $crud = parent::configureCrud($crud);

        return $crud
            ->setEntityLabelInSingular('Restaurant')
            ->setEntityLabelInPlural('Restaurants')
            ->setPageTitle('index', 'Liste des restaurants')
            ->setPageTitle('new', 'Ajouter un restaurant')
            ->setPageTitle('edit', 'Modifier un restaurant');
    }

    public function configureActions(Actions $actions): Actions
    {
        $crud = parent::configureActions($actions);
        return $actions
            ->disable(
                Action::NEW,
                Action::DELETE,
                Action::BATCH_DELETE,
                Action::SAVE_AND_ADD_ANOTHER
            );
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id', 'Identifiant')
                ->hideOnForm()
                ->hideOnIndex(),
            TextField::new('name', 'Nom du restaurant'),
            IntegerField::new('capacity', 'Capacité (nombre de places)'),
            TextField::new('address', 'Adresse'),
            TextField::new('phone', 'Numéro de téléphone'),
        ];
    }
}
