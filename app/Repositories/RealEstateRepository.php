<?php
namespace App\Repositories;

use App\Repositories\Interfaces\RealEstateRepositoryInterface;
use App\Models\RealEstate;

class RealEstateRepository implements RealEstateRepositoryInterface
{
    public function all()
    {
        return RealEstate::latest()->get();
    }

    public function find($id)
    {
        return RealEstate::findOrFail($id);
    }

    public function create(array $data)
    {
        return RealEstate::create($data);
    }

    public function update($id, array $data)
    {
        $realEstate = $this->find($id);

        $realEstate->update($data);

        return $realEstate;
    }

    public function delete($id)
    {
        $realEstate = $this->find($id);

        $realEstate->delete();

        return $realEstate;
    }
}