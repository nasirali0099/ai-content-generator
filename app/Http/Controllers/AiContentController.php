<?php

namespace App\Http\Controllers;

use App\Services\AiContentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class AiContentController extends Controller
{
    public function generate(
        Request $request,
        AiContentService $service
    ) {
        $validated = $request->validate([
            'product' => 'required|string|max:200',
            'description' => 'required|string|max:2000',
            'audience' => 'required|string|max:200',
        ]);

        try {
            $content = $service->generate($validated);

            return response()->json([
                'success' => true,
                'data' => $content,
            ]);
        } catch (Throwable $exception) {
            Log::warning('AI content generation failed', [
                'error_type' => get_class($exception),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to generate valid content.',
            ], 502);
        }
    }
}
