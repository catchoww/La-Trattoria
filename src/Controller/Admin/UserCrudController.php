<?php

namespace App\Controller\Admin;

use App\Entity\User;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ArrayField;
use EasyCorp\Bundle\EasyAdminBundle\Field\EmailField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class UserCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return User::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('employé')
            ->setEntityLabelInPlural('employés')
            ->setPageTitle('index', 'Gestion des employés')
            ->setPageTitle('new', 'Créer un employé')
            ->setPageTitle('edit', 'Modifier un employé');
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),

            EmailField::new('email', 'Adresse email'),

            TextField::new('firstname', 'Prénom'),
            TextField::new('lastname', 'Nom'),

            ArrayField::new('roles', 'Rôles'),

            TextField::new('password', 'Mot de passe'),
        ];
    }
    */
}
