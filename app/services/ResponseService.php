<?php

namespace App\services;

class ResponseService {
    public static function success($data, $message = 'Success') {
        return response()->json([
            'data' => $data,
            'message' => $message
        ],200);
    }

    public static function error($data, $message = 'Error') {
        return response()->json([
            'data' => $data,
            'message' => $message
        ],400);
    }
}
