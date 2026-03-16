<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponse
{
    protected function success(
        mixed $data = null,
        string $message = 'Success',
        int $code = 200
    ): JsonResponse {
        $response = [
            'status'  => 'success',
            'message' => $message,
        ];

        if (!is_null($data)) {
            $response['data'] = $data;
        }

        return response()->json($response, $code);
    }

    protected function error(
        string $message = 'Something went wrong.',
        int $code = 400,
        mixed $errors = null
    ): JsonResponse {
        $response = [
            'status'  => 'error',
            'message' => $message,
        ];

        if (!is_null($errors)) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $code);
    }

    protected function validationError(mixed $errors): JsonResponse
    {
        return $this->error('Validation failed.', 422, $errors);
    }

    protected function notFound(string $message = 'Record not found.'): JsonResponse
    {
        return $this->error($message, 404);
    }
}
