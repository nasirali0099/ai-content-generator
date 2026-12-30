<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class KnowledgeController extends Controller
{
    public function index(): JsonResponse
    {
        $path = storage_path(
            'app/knowledge/company.txt'
        );

        if (!is_file($path)) {
            return response()->json([
                'message' => 'Knowledge file not found'
            ], 404);
        }

        return response()->json([
            'content' => file_get_contents($path),
            'source' => 'company.txt'
        ]);
    }
}
