<?php

namespace App\Services;

use App\Repositories\Interfaces\RealEstateRepositoryInterface;

class RealEstateService
{
    private $repository;

    /**
     * Create a new class instance.
     */
    public function __construct(RealEstateRepositoryInterface $repository)
    {
        $this->repository=$repository;
    }
}
