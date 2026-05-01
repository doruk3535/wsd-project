<?php

namespace App\Support;

use Illuminate\Http\Request;

class ApiError
{
    public static function make(Request $request, int $status, string $message, array $details = [])
    {
        $payload = [
            'error' => [
                'status' => $status,
                'message' => $message,
                'path' => $request->getRequestUri(),
            ],
        ];

        if (!empty($details)) {
            $payload['error']['details'] = $details;
        }

        return response()->json($payload, $status);
    }
}
