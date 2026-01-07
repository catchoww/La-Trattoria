<?php

namespace App\Controller\Admin;

use App\Entity\MenuItem;
use App\Form\RecipeIngredientType;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\CollectionField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\MoneyField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class MenuItemCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return MenuItem::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Élément du menu')
            ->setEntityLabelInPlural('Éléments du menu')
            ->setPageTitle('index', 'Liste des éléments du menu')
            ->setPageTitle('new', 'Ajouter un élément')
            ->setPageTitle('edit', 'Modifier un élément');
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id', 'Identifiant')
                ->hideOnForm()
                ->hideOnIndex(),

            TextField::new('name', 'Nom du plat'),

            MoneyField::new('price', 'Prix')
                ->setCurrency('EUR')
                ->setStoredAsCents(false),

            AssociationField::new('menuCategory', 'Catégorie')
                ->setFormTypeOption('choice_label', 'name')
                ->setQueryBuilder(fn ($qb) => $qb->orderBy('entity.name', 'ASC'))
                ->formatValue(fn ($value, $entity) => $entity->getMenuCategory()?->getName()),

            CollectionField::new('recipeIngredients', 'Recette (Nombre d\'ingrédients)')
                ->setEntryType(RecipeIngredientType::class)
                ->allowAdd()
                ->allowDelete()
                ->setEntryIsComplex(false)
                ->renderExpanded(),
        ];
    }
}
