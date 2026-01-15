<?php

namespace App\Factory;

use App\Entity\EquipmentStock;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<EquipmentStock>
 */
final class EquipmentStockFactory extends PersistentObjectFactory
{
    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#factories-as-services
     *
     * @todo inject services if required
     */
    public function __construct()
    {
    }

    #[\Override]
    public static function class(): string
    {
        return EquipmentStock::class;
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#model-factories
     *
     * @todo add your default values here
     */
    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'name' => self::faker()->word(),
            'quantity' => self::faker()->numberBetween(1, 5),
            'conditionState' => self::faker()->randomElement(['Neuf', 'Bon état', 'Usagé', 'À remplacer']),
            'price' => self::faker()->randomFloat(2, 10, 500),
        ];
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    #[\Override]
    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(EquipmentStock $equipmentStock): void {})
        ;
    }
}
