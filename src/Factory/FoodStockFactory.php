<?php

namespace App\Factory;

use App\Entity\FoodStock;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<FoodStock>
 */
final class FoodStockFactory extends PersistentObjectFactory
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
        return FoodStock::class;
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#model-factories
     *
     * @todo add your default values here
     */
    #[\Override]
    protected function defaults(): array|callable
    {
        // @todo modifier les noms pour utiliser src/DataFixtures/data/MenuItem.json
        return [
            'name' => self::faker()->words(2, true),
            'quantity' => self::faker()->numberBetween(1, 200),
            'expirationDate' => \DateTimeImmutable::createFromMutable(self::faker()->dateTimeBetween('now', '+1 year')),
            'price' => self::faker()->randomFloat(2, 5, 100),
        ];
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    #[\Override]
    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(FoodStock $foodStock): void {})
        ;
    }
}
