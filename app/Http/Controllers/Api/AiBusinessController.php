<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

class AiBusinessController extends Controller
{
    public function services()
    {
        return response()->json([
            'company' => 'AgentCognivo Technologies',
            'services' => [
                'Laravel Development',
                'AI Workflow Automation',
                'REST API Development',
                'Payment Gateway Integration',
                'SaaS Development',
                'Custom Software Development',
            ],
            'consultation_url' =>
                'https://calendly.com/agentcognivotech/30min',
        ]);
    }
}
