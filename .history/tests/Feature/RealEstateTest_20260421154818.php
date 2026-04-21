<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

use App\Models\RealEstate;

class RealEstateTest extends TestCase
{
     public function test_index()
    {
        RealEstate::factory()
            ->count(5)
            ->create();

        $response =
            $this->getJson(
                '/api/real-estates'
            );

        $response->assertStatus(200);
    }

    public function test_store()
    {
        $data =
            RealEstate::factory()
                ->make()
                ->toArray();

        $response =
            $this->postJson(
                '/api/real-estates',
                $data
            );

        $response->assertStatus(201);
    }

    public function test_destroy()
    {
        $realEstate =
            RealEstate::factory()
                ->create();

        $response =
            $this->deleteJson(
                "/api/real-estates/$realEstate->id"
            );

        $response->assertStatus(200);
    }/**
     public function test_index()
    {
        RealEstate::factory()
            ->count(5)
            ->create();

        $response =
            $this->getJson(
                '/api/real-estates'
            );

        $response->assertStatus(200);
    }

    public function test_store()
    {
        $data =
            RealEstate::factory()
                ->make()
                ->toArray();

        $response =
            $this->postJson(
                '/api/real-estates',
                $data
            );

        $response->assertStatus(201);
    }

    public function test_destroy()
    {
        $realEstate =
            RealEstate::factory()
                ->create();

        $response =
            $this->deleteJson(
                "/api/real-estates/$realEstate->id"
            );

        $response->assertStatus(200);
    } * A basic feature test example.
     public function test_index()
    {
        RealEstate::factory()
            ->count(5)
            ->create();

        $response =
            $this->getJson(
                '/api/real-estates'
            );

        $response->assertStatus(200);
    }

    public function test_store()
    {
        $data =
            RealEstate::factory()
                ->make()
                ->toArray();

        $response =
            $this->postJson(
                '/api/real-estates',
                $data
            );

        $response->assertStatus(201);
    }

    public function test_destroy()
    {
        $realEstate =
            RealEstate::factory()
                ->create();

        $response =
            $this->deleteJson(
                "/api/real-estates/$realEstate->id"
            );

        $response->assertStatus(200);
    } */
     public function test_index()
    {
        RealEstate::factory()
            ->count(5)
            ->create();

        $response =
            $this->getJson(
                '/api/real-estates'
            );

        $response->assertStatus(200);
    }

    public function test_store()
    {
        $data =
            RealEstate::factory()
                ->make()
                ->toArray();

        $response =
            $this->postJson(
                '/api/real-estates',
                $data
            );

        $response->assertStatus(201);
    }

    public function test_destroy()
    {
        $realEstate =
            RealEstate::factory()
                ->create();

        $response =
            $this->deleteJson(
                "/api/real-estates/$realEstate->id"
            );

        $response->assertStatus(200);
    }public function test_example(): void
     public function test_index()
    {
        RealEstate::factory()
            ->count(5)
            ->create();

        $response =
            $this->getJson(
                '/api/real-estates'
            );

        $response->assertStatus(200);
    }

    public function test_store()
    {
        $data =
            RealEstate::factory()
                ->make()
                ->toArray();

        $response =
            $this->postJson(
                '/api/real-estates',
                $data
            );

        $response->assertStatus(201);
    }

    public function test_destroy()
    {
        $realEstate =
            RealEstate::factory()
                ->create();

        $response =
            $this->deleteJson(
                "/api/real-estates/$realEstate->id"
            );

        $response->assertStatus(200);
    }{
     public function test_index()
    {
        RealEstate::factory()
            ->count(5)
            ->create();

        $response =
            $this->getJson(
                '/api/real-estates'
            );

        $response->assertStatus(200);
    }

    public function test_store()
    {
        $data =
            RealEstate::factory()
                ->make()
                ->toArray();

        $response =
            $this->postJson(
                '/api/real-estates',
                $data
            );

        $response->assertStatus(201);
    }

    public function test_destroy()
    {
        $realEstate =
            RealEstate::factory()
                ->create();

        $response =
            $this->deleteJson(
                "/api/real-estates/$realEstate->id"
            );

        $response->assertStatus(200);
    }    $response = $this->get('/');
 public function test_index()
    {
        RealEstate::factory()
            ->count(5)
            ->create();

        $response =
            $this->getJson(
                '/api/real-estates'
            );

        $response->assertStatus(200);
    }

    public function test_store()
    {
        $data =
            RealEstate::factory()
                ->make()
                ->toArray();

        $response =
            $this->postJson(
                '/api/real-estates',
                $data
            );

        $response->assertStatus(201);
    }

    public function test_destroy()
    {
        $realEstate =
            RealEstate::factory()
                ->create();

        $response =
            $this->deleteJson(
                "/api/real-estates/$realEstate->id"
            );

        $response->assertStatus(200);
    }
     public function test_index()
    {
        RealEstate::factory()
            ->count(5)
            ->create();

        $response =
            $this->getJson(
                '/api/real-estates'
            );

        $response->assertStatus(200);
    }

    public function test_store()
    {
        $data =
            RealEstate::factory()
                ->make()
                ->toArray();

        $response =
            $this->postJson(
                '/api/real-estates',
                $data
            );

        $response->assertStatus(201);
    }

    public function test_destroy()
    {
        $realEstate =
            RealEstate::factory()
                ->create();

        $response =
            $this->deleteJson(
                "/api/real-estates/$realEstate->id"
            );

        $response->assertStatus(200);
    }    $response->assertStatus(200);
     public function test_index()
    {
        RealEstate::factory()
            ->count(5)
            ->create();

        $response =
            $this->getJson(
                '/api/real-estates'
            );

        $response->assertStatus(200);
    }

    public function test_store()
    {
        $data =
            RealEstate::factory()
                ->make()
                ->toArray();

        $response =
            $this->postJson(
                '/api/real-estates',
                $data
            );

        $response->assertStatus(201);
    }

    public function test_destroy()
    {
        $realEstate =
            RealEstate::factory()
                ->create();

        $response =
            $this->deleteJson(
                "/api/real-estates/$realEstate->id"
            );

        $response->assertStatus(200);
    }}
}
