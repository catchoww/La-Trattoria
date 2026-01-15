<?php

namespace App\Service;

use App\Repository\RestaurantRepository;

class RestaurantProvider
{
    private RestaurantRepository $repo;

    public function __construct(RestaurantRepository $repo)
    {
        $this->repo = $repo;
    }

    public function get()
    {
        return $this->repo->findOneBy([]);
    }
}
