# PayChangu Setup Guide for QuickLoan

## 🚨 **IMPORTANT: Complete These Steps**

### **Step 1: Get Your API Keys from PayChangu Dashboard**

1. Go to your PayChangu Dashboard
2. Navigate to **Developer** → **Api & Webhook**
3. Copy your **Public key** (starts with `pub-live-`)
4. Copy your **Secret key** (starts with `sec-live-`)

---

### **Step 2: Update QuickLoan Configuration**

Open `config/paychangu.php` and update with your actual keys:

```php
return [
    'public_key' => env('PAYCHANGU_PUBLIC_KEY', 'YOUR_PUBLIC_KEY_HERE'),
    'secret_key' => env('PAYCHANGU_SECRET_KEY', 'YOUR_SECRET_KEY_HERE'),
    'api_url' => 'https://api.paychangu.com',
    'currency' => 'MWK',
    'callback_url' => env('APP_URL') . '/payment/callback',
    'return_url' => env('APP_URL') . '/payment/return',
];
```

**OR** add to your `.env` file:
```env
PAYCHANGU_PUBLIC_KEY=pub-live-YOUR_KEY_HERE
PAYCHANGU_SECRET_KEY=sec-live-YOUR_KEY_HERE
APP_URL=https://yourdomain.com
```

---

### **Step 3: Configure Webhook in PayChangu Dashboard**

1. Go to **Developer** → **Api & Webhook**
2. In the **Webhook url** field, enter:
   ```
   https://yourdomain.com/payment/callback
   ```
   Replace `yourdomain.com` with your actual domain

3. **Enable** "Receive Webhook Notifications"
4. Click **Save**

---

### **Step 4: Test the Integration**

#### **For Local Testing (Development):**

If you're testing locally, you need to expose your local server to the internet so PayChangu can send webhooks:

**Option A: Use ngrok**
```bash
ngrok http 8000
```
This will give you a URL like: `https://abc123.ngrok.io`

Then update your webhook URL in PayChangu dashboard to:
```
https://abc123.ngrok.io/payment/callback
```

**Option B: Use Laravel Valet (if on Mac)**
```bash
valet share
```

#### **For Production:**
Use your actual domain:
```
https://quickloan.mw/payment/callback
```

---

### **Step 5: Verify Routes Are Working**

The following routes should be accessible:

1. **Deposit Page** (requires login):
   ```
   https://yourdomain.com/payment/deposit
   ```

2. **Callback URL** (public, no auth):
   ```
   POST https://yourdomain.com/payment/callback
   ```

3. **Return URL** (public):
   ```
   GET https://yourdomain.com/payment/return
   ```

---

## 🔍 **Troubleshooting 403 Forbidden Error**

### **Common Causes:**

1. **❌ Wrong Public Key Format**
   - Must start with `pub-live-` or `pub-test-`
   - NOT `PUB-` (uppercase)

2. **❌ API Restriction Enabled**
   - In PayChangu dashboard, check if "Enable Api Restriction" is ON
   - If enabled, you may need to whitelist your domain

3. **❌ Wrong Environment (Test vs Live)**
   - Make sure you're using `pub-live-` keys for production
   - Use `pub-test-` keys for testing

4. **❌ Webhook Not Configured**
   - PayChangu needs a valid webhook URL
   - Must be publicly accessible (not localhost)

---

## ✅ **Correct Configuration Example**

### **In PayChangu Dashboard:**
```
Public key: pub-live-2Gv1hPxqu1KqhbH3VJ3886NlQxEZeXjiSEC-S1l5Jkcc9FSgJao8tlm2kcFwbb9xi13u
Secret key: sec-live-XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX
Webhook URL: https://quickloan.mw/payment/callback
Receive Webhook Notifications: ✅ Enabled
```

### **In config/paychangu.php:**
```php
'public_key' => 'pub-live-2Gv1hPxqu1KqhbH3VJ3886NlQxEZeXjiSEC-S1l5Jkcc9FSgJao8tlm2kcFwbb9xi13u',
'secret_key' => 'sec-live-XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX',
```

---

## 🧪 **Testing Checklist**

- [ ] Public key starts with `pub-live-` or `pub-test-`
- [ ] Secret key starts with `sec-live-` or `sec-test-`
- [ ] Webhook URL is publicly accessible
- [ ] Webhook URL is configured in PayChangu dashboard
- [ ] "Receive Webhook Notifications" is enabled
- [ ] APP_URL in .env matches your domain
- [ ] CSRF exception added for `/payment/callback`
- [ ] Callback route is outside auth middleware

---

## 📞 **Still Getting 403 Error?**

1. **Check PayChangu Dashboard Logs**
   - Go to **Audit Logs** in your dashboard
   - Look for failed API calls

2. **Verify Your Account Status**
   - Make sure your PayChangu account is fully verified
   - Check if there are any restrictions on your account

3. **Contact PayChangu Support**
   - Email: support@paychangu.com
   - Provide them with:
     - Your public key
     - The error message
     - Your webhook URL

---

## 🎯 **Next Steps After Setup**

Once the 403 error is resolved:

1. Test a small deposit (MWK 100,000)
2. Verify the payment completes
3. Check that balance is updated
4. Verify transaction is recorded
5. Test the return URL flow

---

## 📝 **Important Notes**

- **Never commit API keys to Git** - Use `.env` file
- **Use test keys for development** - Switch to live keys for production
- **Webhook URL must be HTTPS** - HTTP won't work in production
- **Callback route has no CSRF protection** - This is intentional for webhooks
- **Callback route is public** - PayChangu needs to access it without login

---

## 🔐 **Security Best Practices**

1. Store API keys in `.env` file
2. Add `.env` to `.gitignore`
3. Use different keys for test/production
4. Verify webhook signatures (implement in future)
5. Log all payment attempts
6. Monitor for suspicious activity

---

**Your payment system is configured! Just update the API keys and webhook URL in your PayChangu dashboard.** 🎉
