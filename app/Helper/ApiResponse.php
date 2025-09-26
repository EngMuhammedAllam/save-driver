<?php

     function apiResponse($data, $message, $status)
    {
        return response()->json([
            'data' => $data,
            'message' => $message,
            'status' => $status
        ]);
        
    }

?>