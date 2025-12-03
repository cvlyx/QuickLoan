# QuickLoan Complete Setup Instructions

## ✅ What's Already Implemented

Your QuickLoan application already has:
- ✅ User authentication (signup/login)
- ✅ Role-based access (Borrower, Lender, Admin)
- ✅ KYC verification system
- ✅ Database migrations
- ✅ Payment integration (PayChangu)
- ✅ P2P lending marketplace
- ✅ Beautiful UI with Tailwind CSS

## 🚀 Quick Start (5 Minutes)

### Step 1: Configure Database

1. **Create MySQL Database:**
```sql
CREATE DATABASE quickloan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. **Update `.env` file** (copy from `.env.example` if needed):
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=quickloan
DB_USERNAME=root
DB_PASSWORD=your_mysql_password
```

### Step 2: Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node dependencies
npm install
```

### Step 3: Setup Application

```bash
# Generate application key
php artisan key:generate

# Create storage symlink for file uploads
php artisan storage:link

# Run database migrations
php artisan migrate

# Optional: Seed with test data
php artisan db:seed
```

### Step 4: Choose KYC Verification Method

You have **3 options** for KYC verification:

#### **Option A: Manual Review (Default - FREE)**
No additional setup needed. Admin reviews documents manually.

In `.env`:
```env
KYC_PROVIDER=manual
```

#### **Option B: Dojah (10,000 FREE verifications/month) - RECOMMENDED**

1. **Sign up at:** https://dojah.io
2. **Get credentials** from dashboard
3. **Add to `.env`:**
```env
KYC_PROVIDER=dojah
DOJAH_APP_ID=your_app_id
DOJAH_API_KEY=your_api_key
DOJAH_PUBLIC_KEY=your_public_key
DOJAH_ENVIRONMENT=sandbox
```

**Benefits:**
- ✅ 10,000 FREE verifications per month
- ✅ Automated ID verification
- ✅ Liveness detection (anti-spoofing)
- ✅ Document authenticity check
- ✅ Works in 10+ African countries

#### **Option C: Smile Identity (Production-ready)**

1. **Sign up at:** https://portal.usesmileid.com/signup
2. **Get credentials** from dashboard
3. **Add to `.env`:**
```env
KYC_PROVIDER=smile_identity
SMILE_PARTNER_ID=your_partner_id
SMILE_API_KEY=your_api_key
SMILE_SID_SERVER=0
```

**Benefits:**
- ✅ 99.8% accuracy for African faces
- ✅ Pan-African coverage (40+ countries)
- ✅ Enterprise-grade security
- ✅ Facial recognition + ID verification

### Step 5: Build & Run

```bash
# Build frontend assets
npm run dev

# In a new terminal, start the server
php artisan serve
```

Visit: **http://localhost:8000**

## 📝 Testing the Complete Flow

### 1. Test User Registration

1. Go to: http://localhost:8000/register
2. Choose role: **Borrower** or **Lender**
3. Fill in details:
   - Name: John Doe
   - Email: john@example.com
   - Phone: +265 999 123 456
   - Password: password123
4. Click "Create Account"

### 2. Test KYC Verification

After registration, you'll be redirected to KYC:

**Step 1: ID Document**
- Select ID Type (National ID, Passport, or Driver's License)
- Enter ID Number
- Upload clear photo of ID document

**Step 2: Selfie**
- Upload a selfie photo
- Make sure face is clearly visible

**Step 3: Additional Details**
- Enter Date of Birth
- Enter Residential Address
- Submit

**What Happens Next:**

- **Manual Mode:** Auto-approved for demo
- **Dojah/Smile Identity:** Real verification happens
  - Document authenticity checked
  - Face matching performed
  - Liveness detection applied
  - Auto-approved if all checks pass

### 3. Test Login

1. Go to: http://localhost:8000/login
2. Enter email and password
3. You'll be redirected to your dashboard based on role:
   - **Borrower:** Browse lenders, apply for loans
   - **Lender:** View loan requests, fund loans
   - **Admin:** Manage users and verifications

## 🔐 Default Test Accounts (After Seeding)

```
Admin:
Email: admin@quickloan.com
Password: password

Lender:
Email: lender@quickloan.com
Password: password

Borrower:
Email: borrower@quickloan.com
Password: password
```

## 📊 Database Tables Created

After migration, you'll have:

- `users` - User accounts with roles
- `verifications` - KYC verification records
- `loans` - Loan applications
- `lender_profiles` - Lender information
- `transactions` - Payment history
- `reviews` - User ratings
- `password_resets` - Password recovery
- `failed_jobs` - Queue management
- `personal_access_tokens` - API tokens

## 🎯 Feature Checklist

### Authentication ✅
- [x] User registration with role selection
- [x] Email/password login
- [x] Password reset
- [x] Remember me functionality
- [x] Session management

### KYC Verification ✅
- [x] Multi-step verification form
- [x] ID document upload
- [x] Selfie capture
- [x] Manual admin review
- [x] **NEW:** Automated verification (Dojah/Smile Identity)
- [x] Document storage
- [x] Verification status tracking

### Borrower Features ✅
- [x] Browse available lenders
- [x] Apply for loans
- [x] View loan status
- [x] Make repayments
- [x] Transaction history

### Lender Features ✅
- [x] View loan requests
- [x] Approve/reject loans
- [x] Fund management
- [x] Portfolio tracking
- [x] Earnings dashboard

### Admin Features ✅
- [x] User management
- [x] Verification review
- [x] Loan oversight
- [x] Analytics dashboard
- [x] Transaction monitoring

## 🔧 Configuration Options

### KYC Provider Comparison

| Provider | Cost | Setup Time | Accuracy | Best For |
|----------|------|------------|----------|----------|
| **Manual** | FREE | 0 min | Varies | MVP/Demo |
| **Dojah** | 10k free/mo | 15 min | 95%+ | Development |
| **Smile Identity** | Pay-per-use | 20 min | 99.8% | Production |

### Switching KYC Providers

Just update `.env`:
```env
# Switch to Dojah
KYC_PROVIDER=dojah

# Switch to Smile Identity
KYC_PROVIDER=smile_identity

# Switch to Manual
KYC_PROVIDER=manual
```

No code changes needed!

## 🐛 Troubleshooting

### Database Connection Error
```bash
# Test connection
php artisan tinker
>>> DB::connection()->getPdo();
```

### Storage Permission Issues
```bash
# Re-create symlink
php artisan storage:link

# Check permissions (Windows)
# Right-click storage folder → Properties → Security
```

### KYC Verification Not Working
1. Check `.env` has correct provider credentials
2. Check `storage/logs/laravel.log` for errors
3. Verify API credentials are valid
4. Test in sandbox mode first

### Assets Not Loading
```bash
# Rebuild assets
npm run build

# Or run dev server
npm run dev
```

## 🚀 Deployment to Production

### Before Going Live:

1. **Update `.env`:**
```env
APP_ENV=production
APP_DEBUG=false
KYC_PROVIDER=smile_identity  # or dojah
SMILE_SID_SERVER=1  # production mode
```

2. **Remove demo features:**
   - Remove "Skip KYC" button
   - Disable auto-approval for manual mode

3. **Security:**
   - Use HTTPS
   - Set strong APP_KEY
   - Configure proper CORS
   - Enable rate limiting

4. **Optimize:**
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
npm run build
```

## 📞 Support & Resources

### Documentation
- Laravel: https://laravel.com/docs
- Dojah API: https://docs.dojah.io
- Smile Identity: https://docs.usesmileid.com

### Logs
- Application: `storage/logs/laravel.log`
- Web server: Check your server logs
- Database: Enable query logging in config

### Getting Help
1. Check logs first
2. Enable debug mode: `APP_DEBUG=true`
3. Review error messages
4. Check API documentation

## 🎉 You're All Set!

Your QuickLoan platform is now ready with:
- ✅ Working authentication system
- ✅ Database connected
- ✅ KYC verification (manual or automated)
- ✅ Role-based dashboards
- ✅ P2P lending marketplace
- ✅ Payment integration

**Next Steps:**
1. Test all user flows
2. Configure your preferred KYC provider
3. Customize branding and content
4. Add real payment gateway credentials
5. Deploy to production

**Happy lending! 🚀**
