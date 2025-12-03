<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DojahService
{
    protected $appId;
    protected $apiKey;
    protected $publicKey;
    protected $baseUrl;

    public function __construct()
    {
        $this->appId = config('services.dojah.app_id');
        $this->apiKey = config('services.dojah.api_key');
        $this->publicKey = config('services.dojah.public_key');
        
        $environment = config('services.dojah.environment', 'sandbox');
        $this->baseUrl = $environment === 'production'
            ? 'https://api.dojah.io'
            : 'https://sandbox.dojah.io';
    }

    /**
     * Verify ID document
     */
    public function verifyIdDocument($idType, $idNumber, $firstName, $lastName, $dateOfBirth)
    {
        try {
            $endpoint = $this->getVerificationEndpoint($idType);
            
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
                'AppId' => $this->appId,
                'Authorization' => $this->apiKey,
            ])->post($this->baseUrl . $endpoint, [
                'id_number' => $idNumber,
                'first_name' => $firstName,
                'last_name' => $lastName,
                'dob' => $dateOfBirth,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                return [
                    'success' => true,
                    'verified' => $data['entity']['validation']['status'] ?? false,
                    'data' => $data,
                ];
            }

            return [
                'success' => false,
                'error' => $response->json()['error'] ?? 'Verification failed',
            ];
        } catch (\Exception $e) {
            Log::error('Dojah ID verification error: ' . $e->getMessage());
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Verify selfie with liveness detection
     */
    public function verifyLiveness($selfieImagePath)
    {
        try {
            $imageData = base64_encode(file_get_contents($selfieImagePath));
            
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
                'AppId' => $this->appId,
                'Authorization' => $this->apiKey,
            ])->post($this->baseUrl . '/api/v1/ml/liveness', [
                'image' => $imageData,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                return [
                    'success' => true,
                    'is_live' => $data['entity']['liveness'] ?? false,
                    'confidence' => $data['entity']['confidence'] ?? 0,
                    'data' => $data,
                ];
            }

            return [
                'success' => false,
                'error' => $response->json()['error'] ?? 'Liveness check failed',
            ];
        } catch (\Exception $e) {
            Log::error('Dojah liveness check error: ' . $e->getMessage());
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Analyze ID document image
     */
    public function analyzeDocument($documentImagePath)
    {
        try {
            $imageData = base64_encode(file_get_contents($documentImagePath));
            
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
                'AppId' => $this->appId,
                'Authorization' => $this->apiKey,
            ])->post($this->baseUrl . '/api/v1/document/analysis', [
                'image' => $imageData,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                return [
                    'success' => true,
                    'is_authentic' => $data['entity']['is_authentic'] ?? false,
                    'document_type' => $data['entity']['document_type'] ?? null,
                    'extracted_data' => $data['entity']['extracted_data'] ?? [],
                    'data' => $data,
                ];
            }

            return [
                'success' => false,
                'error' => $response->json()['error'] ?? 'Document analysis failed',
            ];
        } catch (\Exception $e) {
            Log::error('Dojah document analysis error: ' . $e->getMessage());
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Get verification endpoint based on ID type
     */
    protected function getVerificationEndpoint($idType)
    {
        $endpoints = [
            'national_id' => '/api/v1/kyc/national_id',
            'passport' => '/api/v1/kyc/passport',
            'drivers_license' => '/api/v1/kyc/drivers_license',
        ];

        return $endpoints[$idType] ?? '/api/v1/kyc/national_id';
    }

    /**
     * Get monthly usage statistics (for free tier monitoring)
     */
    public function getUsageStats()
    {
        try {
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'AppId' => $this->appId,
                'Authorization' => $this->apiKey,
            ])->get($this->baseUrl . '/api/v1/usage');

            if ($response->successful()) {
                return $response->json();
            }

            return null;
        } catch (\Exception $e) {
            Log::error('Dojah usage stats error: ' . $e->getMessage());
            return null;
        }
    }
}
