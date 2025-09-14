<?php

namespace App\Http\Traits;

trait ApiResponseTrait
{
    protected function success($data = null, string $message = null, int $status = 200)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data
        ], $status);
    }

    protected function error($errors = null, string $message = 'An error occurred', int $status = 400)
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
            'status' => $status
        ], $status);
    }

    protected function validationError($validator, $input = null)
    {
        return $this->error(
            $validator->errors(),
            'Validation failed',
            422
        );
    }
}
