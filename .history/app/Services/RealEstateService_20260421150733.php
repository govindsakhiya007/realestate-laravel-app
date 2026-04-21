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
        $this->repository = $repository;
    }

    public function list()
    {
        return $this->repository->all();
    }

    public function show($id)
    {
        return $this->repository->find($id);
    }

    public function store($data)
    {
        return $this->repository->create($data);
    }

    public function update($id,$data)
    {
        return $this->repository->update($id,$data);
    }

    public function destroy($id)
    {
        return $this->repository->delete($id);
    }
}
