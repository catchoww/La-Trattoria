<?php

namespace App\Controller\Admin;

use App\Entity\FoodStock;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\MoneyField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class FoodStockCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return FoodStock::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('name', 'Nom du produit'),
            MoneyField::new('price', 'Prix')
                ->setCurrency('EUR')
                ->setStoredAsCents(false),
            IntegerField::new('quantity', 'Quantité')
                ->formatValue(function ($value) {
                    if ($value < 5) {
                        return sprintf(
                            '<span class="badge badge-danger" style="background-color: #dc3545;">%d</span>',
                            $value);
                    }

                    return $value;
                }),
            DateField::new('expirationDate', 'Date de péremption')
                ->formatValue(function ($value, $entity) {
                    if (!$value) {
                        return '';
                    }
                    $limitDate = (new \DateTime())->modify('+7 days');
                    if ($entity->getExpirationDate() <= $limitDate) {
                        return sprintf(
                            '<span class="badge badge-danger" style="background-color: #dc3545;">%s</span>',
                            $value->format('d/m/Y')
                        );
                    }

                    return $value->format('d/m/Y');
                }),
        ];
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Aliment')
            ->setEntityLabelInPlural('Nourriture')
            ->setPageTitle('index', 'Gestion de la Nourriture');
    }
}
