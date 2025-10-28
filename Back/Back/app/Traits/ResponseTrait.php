<?php

namespace App\Traits;

use http\Env\Response;

trait ResponseTrait
{
    public function errors(string $message = 'Validation errors', mixed $errors = null, int $code = 422)
    {
        $data = [
            'message' => $message,
        ];

        if ($errors) $data['errors'] = $errors;

        return response()->json($data, $code);
    }
}
