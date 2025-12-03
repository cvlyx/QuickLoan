<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmileIdentityService
{
    protected $partnerId;
    protected $apiKey;
    protected $baseUrl;

    public function __construct()
    {
        $this->partnerId = config('services.smile_identity.partner_id');
        $this->apiKey = config('services.smile_identity.api_key');
        
        // 0 = sandbox, 1 = production
        $environment = config('services.smile_identity.environment', 0);
        $this->baseUrl = $environment == 1 
            ? 'https://api.smileidentity.com/v1' 
            : 'https://testapi.smileidentity.com/v1';
    }

    /**
     * Verify ID document and selfie
     */
    public function verifyIdentity($idImagePath, $selfieImagePath, $idType, $idNumber, $country = 'MW')
    {
        try {
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'SmileIdentity-Partner-Id' => $this->partnerId,
                'SmileIdentity-API-Key' => $this->apiKey,
            ])->attach(
                'id_image', file_get_contents($idImagePath), 'id_document.jpg'
            )->attach(
                'selfie_image', file_get_contents($selfieImagePath), 'selfie.jpg'
            )->post($this->baseUrl . '/id_verification', [
                'id_type' => $this->mapIdType($idType),
                'id_number' => $idNumber,
                'country' => $country,
                'partner_params' => [
                    'job_type' => 5, // Enhanced KYC
                    'user_id' => uniqid('user_'),
                ],
            ]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                    'verified' => $this->isVerificationSuccessful($response->json()),
                ];
            }

            return [
                'success' => false,
                'error' => $response->json()['error'] ?? 'Verification failed',
            ];
        } catch (\Exception $e) {
            Log::error('Smile Identity verification error: ' . $e->getMessage());
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Map our ID types to Smile Identity format
     */
    protected function mapIdType($idType)
    {
        $mapping = [
            'national_id' => 'NATIONAL_ID',
            'passport' => 'PASSPORT',
            'drivers_license' => 'DRIVERS_LICENSE',
        ];

        return $mapping[$idType] ?? 'NATIONAL_ID';
    }

    /**
     * Check if verification was successful
     */
    protected function isVerificationSuccessful($response)
    {
        if (!isset($response['ResultCode'])) {
            return false;
        }

        // ResultCode 1 means successful verification
        return $response['ResultCode'] === '1';
    }

    /**
     * Extract data from verification response
     */
    public function extractVerificationData($response)
    {
        if (!isset($response['data'])) {
            return null;
        }

        $data = $response['data'];

        return [
            'full_name' => $data['FullName'] ?? null,
            'date_of_birth' => $data['DOB'] ?? null,
            'id_number' => $data['IDNumber'] ?? null,
            'gender' => $data['Gender'] ?? null,
            'address' => $data['Address'] ?? null,
            'confidence_score' => $data['ConfidenceValue'] ?? null,
            'is_document_authentic' => $data['DocumentAuthenticity'] ?? null,
            'face_match_score' => $data['FaceMatchScore'] ?? null,
        ];
    }
}
