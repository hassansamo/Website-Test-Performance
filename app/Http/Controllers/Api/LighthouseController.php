<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;

class LighthouseController extends Controller
{
    /**
     * Test website performance using Google PageSpeed API
     */
    public function testPerformance(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'url' => 'required|url',
            'platform' => 'required|in:mobile,desktop'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $url = $request->input('url');
            $platform = $request->input('platform');

            // Google PageSpeed API endpoint
            $apiUrl = 'https://www.googleapis.com/pagespeedonline/v5/runPagespeed';

            $response = Http::timeout(120)->get($apiUrl, [
                'url' => $url,
                'strategy' => $platform,
                'key' => config('services.google.pagespeed_key'),
                'category' => 'performance'
            ]);

            if ($response->successful()) {
                $data = $response->json();

                // Extract performance score
                $performanceScore = $data['lighthouseResult']['categories']['performance']['score'] ?? null;

                if ($performanceScore !== null) {
                    // Convert score from 0-1 to 0-100
                    $performanceScore = round($performanceScore * 100);
                }

                return response()->json([
                    'success' => true,
                    'data' => [
                        'url' => $url,
                        'platform' => $platform,
                        'performance_score' => $performanceScore,
                        'raw_data' => $data
                    ]
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to fetch performance data from Google API'
                ], $response->status());
            }
        } catch (\Exception $e) {
            $errorMessage = $e->getMessage();

            // Handle timeout errors specifically
            if (strpos($errorMessage, 'cURL error 28') !== false || strpos($errorMessage, 'Operation timed out') !== false) {
                $errorMessage = 'The performance test timed out. This can happen with slower websites. Please try again or test a different URL.';
            }

            return response()->json([
                'success' => false,
                'message' => 'Error testing website performance: ' . $errorMessage
            ], 500);
        }
    }
}
