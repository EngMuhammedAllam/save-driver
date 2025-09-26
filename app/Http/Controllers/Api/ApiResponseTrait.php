<?php

namespace App\Http\Controllers\Api;

trait ApiResponseTrait
{
    public function apiResponse($data, $message, $status)
    {
        return response()->json([
            'data' => $data,
            'message' => $message,
            'status' => $status
        ]);
        
    }
}
