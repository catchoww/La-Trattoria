<?php

namespace App\Factory;

use App\Entity\MenuItem;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<MenuItem>
 */
final class MenuItemFactory extends PersistentObjectFactory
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
        return MenuItem::class;
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#model-factories
     *
     * @todo add your default values here
     */
    #[\Override]
    protected function defaults(): array|callable
    {
        /*
         * return [
         * 'name' => self::faker()->word(),
         * 'price' => self::faker()->randomFloat(2, 4, 25),
         * 'menuCategory' => MenuCategoryFactory::random(),
         * ];
         */
        return [
            'name' => ucfirst(self::faker()->word()),
        ];
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    #[\Override]
    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(MenuItem $menuItem): void {})
        ;
    }
}
