<?php

namespace App\Http\Controllers;

use App\Models\Verification;
use App\Services\SmileIdentityService;
use App\Services\DojahService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Models\User;

class KYCController extends Controller
{
    public function showVerificationForm()
    {
        /** @var User $user */
        $user = Auth::user();
        
        // If already verified, redirect to appropriate dashboard
        if ($user->is_verified) {
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            } elseif ($user->role === 'lender') {
                return redirect()->route('lender.dashboard');
            } else {
                return redirect()->route('borrower.dashboard');
            }
        }

        return view('kyc.verify');
    }

    public function submitVerification(Request $request)
    {
        $request->validate([
            'id_type' => 'required|in:national_id,passport,drivers_license',
            'id_number' => 'required|string|max:50',
            'id_document' => 'required|image|mimes:jpeg,png,jpg|max:5120',
            'selfie' => 'required|image|mimes:jpeg,png,jpg|max:5120',
            'date_of_birth' => 'required|date|before:today',
            'address' => 'required|string|max:500',
        ]);

        /** @var User $user */
        $user = Auth::user();

        // Store ID document
        $idDocumentPath = $request->file('id_document')->store('kyc/id_documents', 'public');
        
        // Store selfie
        $selfiePath = $request->file('selfie')->store('kyc/selfies', 'public');

        // Update user information
        $user->update([
            'id_type' => $request->id_type,
            'id_number' => $request->id_number,
            'id_document_path' => $idDocumentPath,
            'selfie_path' => $selfiePath,
            'date_of_birth' => $request->date_of_birth,
            'address' => $request->address,
        ]);

        // Get KYC provider from config
        $kycProvider = env('KYC_PROVIDER', 'manual');
        $verificationResult = null;

        // Perform automated verification if configured
        if ($kycProvider === 'smile_identity') {
            $verificationResult = $this->verifyWithSmileIdentity(
                storage_path('app/public/' . $idDocumentPath),
                storage_path('app/public/' . $selfiePath),
                $request->id_type,
                $request->id_number
            );
        } elseif ($kycProvider === 'dojah') {
            $verificationResult = $this->verifyWithDojah(
                storage_path('app/public/' . $idDocumentPath),
                storage_path('app/public/' . $selfiePath),
                $request->id_type,
                $request->id_number,
                $user->name,
                $request->date_of_birth
            );
        }

        // Create verification records
        $idVerification = Verification::create([
            'user_id' => $user->id,
            'type' => 'id_document',
            'status' => $verificationResult && $verificationResult['verified'] ? 'approved' : 'pending',
            'document_path' => $idDocumentPath,
            'verification_data' => [
                'id_type' => $request->id_type,
                'id_number' => $request->id_number,
                'provider' => $kycProvider,
                'provider_response' => $verificationResult ?? null,
            ],
        ]);

        $faceVerification = Verification::create([
            'user_id' => $user->id,
            'type' => 'facial_recognition',
            'status' => $verificationResult && $verificationResult['verified'] ? 'approved' : 'pending',
            'document_path' => $selfiePath,
            'verification_data' => [
                'provider' => $kycProvider,
            ],
        ]);

        // Auto-approve if verification was successful or if using manual mode
        if ($kycProvider === 'manual' || ($verificationResult && $verificationResult['verified'])) {
            $this->autoApproveVerification($user);
            $message = 'Verification submitted successfully! You can now use QuickLoan.';
        } else {
            $message = 'Verification submitted. Our team will review your documents shortly.';
        }

        // Redirect to role-based dashboard
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard')->with('success', $message);
        } elseif ($user->role === 'lender') {
            return redirect()->route('lender.dashboard')->with('success', $message);
        } else {
            return redirect()->route('borrower.dashboard')->with('success', $message);
        }
    }

    private function autoApproveVerification($user)
    {
        // Auto-approve for demo purposes
        $user->update([
            'is_verified' => true,
            'verified_at' => now(),
        ]);

        $user->verifications()->update([
            'status' => 'approved',
            'verified_at' => now(),
        ]);
    }

    public function skipVerification()
    {
        // Allow users to skip KYC for demo purposes
        // In production, this should be removed
        /** @var User $user */
        $user = Auth::user();
        
        // Redirect to role-based dashboard
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->role === 'lender') {
            return redirect()->route('lender.dashboard');
        } else {
            return redirect()->route('borrower.dashboard');
        }
    }

    /**
     * Verify identity using Smile Identity
     */
    protected function verifyWithSmileIdentity($idImagePath, $selfieImagePath, $idType, $idNumber)
    {
        try {
            $smileService = new SmileIdentityService();
            $result = $smileService->verifyIdentity(
                $idImagePath,
                $selfieImagePath,
                $idType,
                $idNumber
            );

            Log::info('Smile Identity verification result', $result);
            return $result;
        } catch (\Exception $e) {
            Log::error('Smile Identity verification failed: ' . $e->getMessage());
            return ['success' => false, 'verified' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Verify identity using Dojah
     */
    protected function verifyWithDojah($idImagePath, $selfieImagePath, $idType, $idNumber, $fullName, $dateOfBirth)
    {
        try {
            $dojahService = new DojahService();
            
            // Split name for Dojah API
            $nameParts = explode(' ', $fullName, 2);
            $firstName = $nameParts[0] ?? '';
            $lastName = $nameParts[1] ?? '';

            // Verify ID document
            $idResult = $dojahService->verifyIdDocument(
                $idType,
                $idNumber,
                $firstName,
                $lastName,
                $dateOfBirth
            );

            // Verify liveness
            $livenessResult = $dojahService->verifyLiveness($selfieImagePath);

            // Analyze document authenticity
            $documentResult = $dojahService->analyzeDocument($idImagePath);

            $verified = ($idResult['verified'] ?? false) && 
                       ($livenessResult['is_live'] ?? false) && 
                       ($documentResult['is_authentic'] ?? false);

            Log::info('Dojah verification result', [
                'id_verified' => $idResult['verified'] ?? false,
                'liveness' => $livenessResult['is_live'] ?? false,
                'document_authentic' => $documentResult['is_authentic'] ?? false,
            ]);

            return [
                'success' => true,
                'verified' => $verified,
                'id_result' => $idResult,
                'liveness_result' => $livenessResult,
                'document_result' => $documentResult,
            ];
        } catch (\Exception $e) {
            Log::error('Dojah verification failed: ' . $e->getMessage());
            return ['success' => false, 'verified' => false, 'error' => $e->getMessage()];
        }
    }
}