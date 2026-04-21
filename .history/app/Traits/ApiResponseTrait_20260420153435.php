<?php

namespace App\Traits;

trait ApiResponseTrait
{

    protected function successResponse(
        $data,
        $message = 'Success',
        $status = 200
    ) {

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data
        ], $status);

    }


    protected function errorResponse(
        $message = 'Error',
        $errors = [],
        $status = 400
    ) {

        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors
        ], $status);

    }

}