# KYC Integration with Smile Identity

## Overview
Smile Identity is Africa's leading digital identity verification platform with support for Malawi and other African countries. This guide shows how to integrate it with QuickLoan.

## Why Smile Identity?

- ✅ **Free Sandbox:** Test environment for development
- ✅ **Pan-African Coverage:** Works in Malawi and 40+ African countries
- ✅ **High Accuracy:** 99.8% facial recognition accuracy for African faces
- ✅ **Document Verification:** Validates ID authenticity
- ✅ **Liveness Detection:** Prevents photo spoofing
- ✅ **Easy Integration:** REST API and SDKs available

## Setup Steps

### 1. Sign Up for Smile Identity

1. Visit: https://portal.usesmileid.com/signup
2. Create a free account
3. Get your API credentials:
   - Partner ID
   - API Key
   - Callback URL (optional)

### 2. Install Smile Identity PHP SDK

```bash
composer require smile-identity/smile-identity-core-php
```

### 3. Configure Environment Variables

Add to your `.env` file:

```env
# Smile Identity Configuration
SMILE_PARTNER_ID=your_partner_id_here
SMILE_API_KEY=your_api_key_here
SMILE_SID_SERVER=0  # 0 for sandbox, 1 for production
```

### 4. Alternative: Use Dojah (10,000 Free Monthly Verifications)

If you prefer Dojah for the generous free tier:

```bash
composer require guzzlehttp/guzzle
```

Add to `.env`:
```env
# Dojah Configuration
DOJAH_APP_ID=your_app_id_here
DOJAH_API_KEY=your_api_key_here
DOJAH_PUBLIC_KEY=your_public_key_here
DOJAH_ENVIRONMENT=sandbox  # or production
```

## Integration Options

### Option A: Smile Identity (Recommended)
- Best for: Production-ready, high accuracy
- Free tier: Sandbox testing
- Pricing: Pay-per-verification after testing

### Option B: Dojah
- Best for: High volume (10,000 free/month)
- Free tier: 10,000 verifications monthly
- Pricing: Free tier then pay-per-use

### Option C: Manual Review (Current Implementation)
- Best for: MVP/Demo
- Cost: Free
- Note: Requires admin manual review

## Quick Start: Smile Identity Integration

I'll create a service class to integrate Smile Identity with your existing KYC flow.

### Features to Implement:
1. **Document Verification:** Validate ID authenticity
2. **Facial Recognition:** Match selfie to ID photo
3. **Liveness Detection:** Prevent photo spoofing
4. **Data Extraction:** Extract info from ID documents
5. **Fraud Detection:** Check for forged documents

## Next Steps

1. **Choose Platform:** Decide between Smile Identity or Dojah
2. **Sign Up:** Create account and get API credentials
3. **Configure:** Add credentials to `.env` file
4. **Test:** Use sandbox mode for testing
5. **Deploy:** Switch to production when ready

## Comparison Table

| Feature | Smile Identity | Dojah | Manual Review |
|---------|---------------|-------|---------------|
| Free Tier | Sandbox only | 10,000/month | Unlimited |
| African Coverage | 40+ countries | 10+ countries | N/A |
| Accuracy | 99.8% | 95%+ | Varies |
| Setup Time | 1-2 hours | 1-2 hours | Already done |
| Liveness Detection | ✅ Yes | ✅ Yes | ❌ No |
| Document OCR | ✅ Yes | ✅ Yes | ❌ No |
| Fraud Detection | ✅ Yes | ✅ Yes | ⚠️ Manual |
| Cost (after free) | $0.50-1.00/verify | $0.30-0.80/verify | Free |

## Recommended Approach

For QuickLoan, I recommend:

1. **Development/Testing:** Use Dojah (10,000 free verifications)
2. **Production:** Switch to Smile Identity for better accuracy
3. **Fallback:** Keep manual admin review for edge cases

Would you like me to implement the integration with either Smile Identity or Dojah?
