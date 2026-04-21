<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use App\Services\RealEstateService;
use App\Http\Requests\StoreRealEstateRequest;
use App\Http\Requests\UpdateRealEstateRequest;
use App\Http\Resources\RealEstateResource;
use App\Http\Resources\RealEstateListResource;
use App\Traits\ApiResponseTrait;

use Exception;

class RealEstateController extends Controller
{
    use ApiResponseTrait;

    private $service;

    public function __construct(
        RealEstateService $service
    ){
        $this->service = $service;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $realEstates = RealEstateListResource
                ::collection(
                    $this->service->list()
                );
                
            return $this->successResponse(
                $realEstates,
                'Real estates retrieved successfully'
            );
        } catch(Exception $e) {
            return $this->errorResponse(
                $e->getMessage(),
                [],
                500
            );
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRealEstateRequest $request)
    {
        try {
            $realEstate = $this->service->store(
                $request->validated()
            );

            return $this->successResponse(
                $realEstate,
                'Real estates created successfully'
            );
        } catch(Exception $e) {
            return $this->errorResponse(
                $e->getMessage(),
                [],
                500
            );
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $realEstate = new RealEstateResource(
                $this->service->show($id)
            );
            
            return $this->successResponse(
                $realEstate,
                'Real estates retrieved successfully'
            );

        } catch(Exception $e) {
            return $this->errorResponse(
                $e->getMessage(),
                [],
                500
            );
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRealEstateRequest  $request, string $id)
    {
        try {
            $realEstate = $this->service->update(
                $id,
                $request->validated()
            );

            $realEstate = new RealEstateResource(
                $realEstate
            );

            return $this->successResponse(
                $realEstate,
                'Real estate updated successfully'
            );
        } catch(Exception $e) {
            return $this->errorResponse(
                $e->getMessage(),
                [],
                500
            );
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $realEstate = $this->service->destroy($id);

            $realEstate = new RealEstateResource(
                $realEstate
            );
            
            return $this->successResponse(
                $realEstate,
                'Real estate deleted successfully'
            );
        } catch(\Exception $e) {
            return $this->errorResponse(
                $e->getMessage(),
                [],
                500
            );
        }
    }
}
