<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * Redirect to Google OAuth
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle Google OAuth callback
     */
    public function handleGoogleCallback(Request $request)
    {
        try {
            // Log the request for debugging
            Log::info('Google OAuth callback received', [
                'request' => $request->all(),
                'headers' => $request->headers->all()
            ]);

            // Try to get the user with more detailed error handling
            try {
                // Log the Socialite configuration
                Log::info('Socialite configuration', [
                    'driver' => 'google',
                    'config' => config('services.google')
                ]);

                // Try to manually handle the OAuth flow to see what's happening
                $code = $request->get('code');
                Log::info('Authorization code received', ['code' => $code]);

                // Try to manually exchange the code for an access token
                try {
                    $tokenResponse = Http::asForm()->post('https://oauth2.googleapis.com/token', [
                        'client_id' => config('services.google.client_id'),
                        'client_secret' => config('services.google.client_secret'),
                        'code' => $code,
                        'grant_type' => 'authorization_code',
                        'redirect_uri' => config('services.google.redirect'),
                    ]);

                    Log::info('Token exchange response', [
                        'status' => $tokenResponse->status(),
                        'body' => $tokenResponse->body()
                    ]);

                    if ($tokenResponse->successful()) {
                        $tokenData = $tokenResponse->json();
                        Log::info('Token data received', $tokenData);
                    } else {
                        Log::error('Token exchange failed', [
                            'status' => $tokenResponse->status(),
                            'body' => $tokenResponse->body()
                        ]);
                    }
                } catch (\Exception $tokenException) {
                    Log::error('Token exchange exception', [
                        'message' => $tokenException->getMessage(),
                        'file' => $tokenException->getFile(),
                        'line' => $tokenException->getLine()
                    ]);
                }

                // Use the access token to get user info directly from Google
                $accessToken = $tokenData['access_token'];
                $userInfoResponse = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $accessToken
                ])->get('https://www.googleapis.com/oauth2/v2/userinfo');

                if ($userInfoResponse->successful()) {
                    $userInfo = $userInfoResponse->json();
                    Log::info('User info from Google API', $userInfo);

                    // Create a mock user object similar to what Socialite would return
                    $googleUser = new class($userInfo) {
                        private $data;

                        public function __construct($data)
                        {
                            $this->data = $data;
                        }

                        public function getId()
                        {
                            return $this->data['id'];
                        }

                        public function getName()
                        {
                            return $this->data['name'];
                        }

                        public function getEmail()
                        {
                            return $this->data['email'];
                        }

                        public function getAvatar()
                        {
                            return $this->data['picture'] ?? null;
                        }
                    };
                } else {
                    Log::error('Failed to get user info from Google API', [
                        'status' => $userInfoResponse->status(),
                        'body' => $userInfoResponse->body()
                    ]);
                    throw new \Exception('Failed to get user info from Google API');
                }
            } catch (\Exception $socialiteException) {
                Log::error('Socialite specific error', [
                    'message' => $socialiteException->getMessage(),
                    'file' => $socialiteException->getFile(),
                    'line' => $socialiteException->getLine(),
                    'trace' => $socialiteException->getTraceAsString(),
                    'previous' => $socialiteException->getPrevious() ? [
                        'message' => $socialiteException->getPrevious()->getMessage(),
                        'file' => $socialiteException->getPrevious()->getFile(),
                        'line' => $socialiteException->getPrevious()->getLine()
                    ] : null
                ]);
                throw $socialiteException;
            }

            // Log the Google user data
            Log::info('Google user data received', [
                'id' => $googleUser->getId(),
                'name' => $googleUser->getName(),
                'email' => $googleUser->getEmail(),
                'avatar' => $googleUser->getAvatar()
            ]);

            $user = User::updateOrCreate([
                'google_id' => $googleUser->getId(),
            ], [
                'name' => $googleUser->getName(),
                'email' => $googleUser->getEmail(),
                'avatar' => $googleUser->getAvatar(),
                'password' => Hash::make(Str::random(24)),
            ]);

            Auth::login($user);

            $token = $user->createToken('auth-token')->plainTextToken;

            // Redirect back to frontend with token and user data
            $frontendUrl = env('FRONTEND_URL', 'http://localhost:8000');
            $redirectUrl = $frontendUrl . '?token=' . urlencode($token) . '&user=' . urlencode(json_encode($user));

            return redirect($redirectUrl);
        } catch (\Exception $e) {
            // Log the full error details
            Log::error('Google OAuth callback error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to authenticate with Google: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Logout user
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Successfully logged out'
        ]);
    }

    /**
     * Get authenticated user
     */
    public function user(Request $request)
    {
        return response()->json([
            'success' => true,
            'user' => $request->user()
        ]);
    }
}
