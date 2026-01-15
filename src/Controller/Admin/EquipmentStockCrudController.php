<?php

namespace App\Controller\Admin;

use App\Entity\EquipmentStock;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\MoneyField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class EquipmentStockCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return EquipmentStock::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('name', 'Nom de l\'équipement'),
            MoneyField::new('price', 'Prix')
                ->setCurrency('EUR')
                ->setStoredAsCents(false),
            IntegerField::new('quantity', 'Quantité'),
            ChoiceField::new('conditionState', 'État')
                ->setChoices([
                    'Neuf' => 'Neuf',
                    'Bon état' => 'Bon état',
                    'Usagé' => 'Usagé',
                    'À remplacer' => 'À remplacer',
                ])
                ->formatValue(function ($value) {
                    if ('À remplacer' === $value) {
                        return sprintf(
                            '<span class="badge badge-danger" style="background-color: #dc3545;">%s</span>',
                            $value);
                    }

                    return $value;
                }),
        ];
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Equipement')
            ->setEntityLabelInPlural('Equipements')
            ->setPageTitle('index', 'Gestion des Equipements');
    }
}
