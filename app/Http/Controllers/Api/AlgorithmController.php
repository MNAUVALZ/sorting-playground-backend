<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\SortingSimulatorService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AlgorithmController extends Controller
{
    protected $simulatorService;

    public function __construct(SortingSimulatorService $simulatorService)
    {
        $this->simulatorService = $simulatorService;
    }

    /**
     * Endpoint API untuk menjalankan simulasi animasi (POST /api/simulate)
     */
    public function simulate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'algorithm' => 'required|string',
            'array' => 'required|array|min:2|max:20',
            'array.*' => 'integer|min:1|max:100',
        ]);

        $steps = $this->simulatorService->generateSteps(
            $validated['algorithm'],
            $validated['array']
        );

        return response()->json([
            'success' => true,
            'algorithm' => $validated['algorithm'],
            'total_steps' => count($steps),
            'steps' => $steps,
        ], 200);
    }
}