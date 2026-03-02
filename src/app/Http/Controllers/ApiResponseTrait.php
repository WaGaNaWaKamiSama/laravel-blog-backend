<?php

namespace App\Http\Controllers;

trait ApiResponseTrait
{
    protected function successResponse($data = null, $message = 'İşlem başarılı', $statusCode = 200)
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $data
        ], $statusCode);
    }

    protected function errorResponse($message = 'Bir hata oluştu', $statusCode = 400, $errors = null)
    {
        $response = [
            'status' => 'error',
            'message' => $message,
            'data' => null
        ];

        if ($errors) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $statusCode);
    }

    protected function validationErrorResponse($errors)
    {
        return response()->json([
            'status' => 'error',
            'message' => 'Doğrulama hatası',
            'data' => null,
            'errors' => $errors
        ], 422);
    }
}