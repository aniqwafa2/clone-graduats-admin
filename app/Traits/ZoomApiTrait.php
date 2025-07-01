<?php

namespace App\Traits;

use Carbon\Carbon;
use Firebase\JWT\JWT;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

trait ZoomApiTrait
{
    private $client;
    private $baseClient;
    private $accessToken;

    public function __construct()
    {
        $this->baseClient = 'https://zoom.us/';
        $this->client = 'https://api.zoom.us/v2/';
        $this->accessToken = $this->getAccessToken();
    }

    /**
     * Get Zoom Access Token using Server-to-Server OAuth.
     */
    private function getAccessToken()
    {
        $accountId = env('ZOOM_ACCOUNT_ID');
        $clientId = env('ZOOM_CLIENT_ID');
        $clientSecret = env('ZOOM_CLIENT_SECRET');

        try {
            $response = Http::withBasicAuth($clientId, $clientSecret)->asForm()->post(
                $this->baseClient . 'oauth/token',
                [
                    'grant_type'    => 'account_credentials',
                    'account_id'    => $accountId,
                ]
            );
            $data = json_decode($response->getBody()->getContents(), true);
            return $data['access_token'] ?? null;
        } catch (\Exception $e) {
            Log::error("Zoom Access Token Error: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Make a generic Zoom API request.
     */
    protected function zoomRequest(string $method, string $path, array $data = [])
    {
        if (!$this->accessToken) {
            Log::error("Zoom API: Access Token not available.");
            return ['success' => false, 'message' => 'Access Token not available.'];
        }

        try {
            $request = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->accessToken,
                'Content-Type'  => 'application/json',
                'Accept'        => 'application/json',
            ])->baseUrl($this->client); // Menentukan base URL untuk permintaan ini

            $response = null;

            switch (strtoupper($method)) {
                case 'GET':
                    $response = $request->get($path, $data);
                    break;
                case 'POST':
                    $response = $request->post($path, $data);
                    break;
                case 'PATCH':
                    $response = $request->patch($path, $data);
                    break;
                case 'PUT':
                    $response = $request->put($path, $data);
                    break;
                case 'DELETE':
                    $response = $request->delete($path, $data);
                    break;
                default:
                    Log::error("Unsupported HTTP method: {$method}");
                    return ['success' => false, 'message' => 'Unsupported HTTP method.'];
            }

            // Periksa apakah permintaan berhasil (status code 2xx)
            if ($response->successful()) {
                $body = $response->json();
                return ['success' => true, 'status_code' => $response->status(), 'data' => $body];
            } else {
                // Log error jika permintaan tidak berhasil
                Log::error("Zoom API Client Error (HTTP Status: {$response->status()}) for {$path}: " . $response->body());
                return ['success' => false, 'status_code' => $response->status(), 'message' => $response->json()];
            }
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            $responseBody = $e->getResponse()->getBody()->getContents();
            Log::error("Zoom API Client Error ({$e->getCode()}): " . $responseBody);
            return ['success' => false, 'status_code' => $e->getCode(), 'message' => json_decode($responseBody, true)];
        } catch (\Exception $e) {
            Log::error("Zoom API Error: " . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Create a Zoom Meeting.
     */
    public function createZoomMeeting(array $meetingData)
    {
        $path = 'users/me/meetings'; // 'me' refers to the user associated with the account ID
        $defaultSettings = [
            'host_video'        => true,
            'participant_video' => true,
            'join_before_host'  => true, // Allows participants to join before the host
            'mute_upon_entry'   => true,
            'watermark'         => false,
            'use_pmi'           => false, // Personal Meeting ID
            'approval_type'     => 2, // 0 = Automatically Approve, 1 = Manually Approve, 2 = No Registration Required
            'audio'             => 'both', // voip, teleconference, both
            'auto_recording'    => 'none', // none, local, cloud
            'waiting_room'      => false,
        ];

        $data = [
            'topic'      => $meetingData['topic'],
            'type'       => $meetingData['type'] ?? 2, // 2 for Scheduled Meeting, 1 for Instant
            'start_time' => $meetingData['start_time'] ?? now()->addMinutes(5)->format('Y-m-d\TH:i:s'),
            'duration'   => $meetingData['duration'] ?? 60, // minutes
            'password'   => $meetingData['password'] ?? null,
            'agenda'     => $meetingData['agenda'] ?? null,
            'timezone'   => config('app.timezone', 'Asia/Jakarta'), // Or dynamically set
            'settings'   => array_merge($defaultSettings, $meetingData['settings'] ?? []),
        ];

        return $this->zoomRequest('POST', $path, $data);
    }

    /**
     * Get a Zoom Meeting by ID.
     */
    public function getMeeting(string $meetingId)
    {
        $path = 'meetings/' . $meetingId;
        return $this->zoomRequest('GET', $path);
    }

    /**
     * Update a Zoom Meeting.
     */
    public function updateMeeting(string $meetingId, array $meetingData)
    {
        $path = 'meetings/' . $meetingId;
        return $this->zoomRequest('PATCH', $path, $meetingData);
    }

    /**
     * Delete a Zoom Meeting.
     */
    public function deleteZoomMeeting(string $meetingId)
    {
        $path = 'meetings/' . $meetingId;
        return $this->zoomRequest('DELETE', $path);
    }

    public function generateSdkSignature($meetingNumber, $role, $userIdentity)
    {
        $clientId = env('ZOOM_CLIENT_ID');
        $clientSecret = env('ZOOM_CLIENT_SECRET');

        // Validasi kredensial SDK
        if (empty($clientId) || empty($clientSecret)) {
            Log::error("Zoom SDK credentials (SDK_KEY/CLIENT_ID, SDK_SECRET/CLIENT_SECRET) are missing or empty in .env.");
            return null;
        }

        // Payload untuk SDK JWT
        // 'mn': Meeting Number
        // 'role': Peran dalam meeting (0/1)
        // 'iat': Issued At (timestamp saat ini)
        // 'exp': Expiration Time (timestamp kadaluarsa) - disarankan singkat (misalnya 2 menit)
        // 'tokenExp': Sama dengan 'exp' untuk SDK
        // 'app_key', 'sdk_secret': Kredensial aplikasi Meeting SDK / Client ID
        // 'user_identity': ID unik untuk pengguna yang bergabung (akan ditampilkan di Zoom)
        $exp = Carbon::now()->addMinutes(10)->getTimestamp();
        $payload = [
            'appKey' => $clientId,
            'sdkKey' => $clientId,
            'mn' => (int) $meetingNumber,
            'role' => (int) $role,
            'iat' => Carbon::now()->getTimestamp(),
            'exp' => $exp, // Berlaku selama 2 menit
            'tokenExp' => $exp, // Sama dengan exp
        ];

        try {
            // Encode payload menjadi JWT menggunakan SDK Secret dan algoritma HS256
            // Pastikan Anda sudah menginstal library firebase/php-jwt (composer require firebase/php-jwt)
            $signature = JWT::encode($payload, $clientSecret, 'HS256');
            return $signature;
        } catch (\Exception $e) {
            Log::error("Failed to generate Zoom SDK Signature: " . $e->getMessage());
            return null;
        }
    }
}
