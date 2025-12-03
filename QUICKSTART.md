# QuickLoan - Quick Start Guide

## 🚀 Get Started in 5 Minutes

### Step 1: Run Migrations
```bash
php artisan migrate
```

### Step 2: Install Dependencies
```bash
composer install
npm install
npm run build
```

### Step 3: Create Storage Link
```bash
php artisan storage:link
```

### Step 4: Start Servers
```bash
# Terminal 1
php artisan serve

# Terminal 2  
npm run dev
```

### Step 5: Access the Application
Open your browser and go to: **http://localhost:8000**

---

## 📝 Testing the Application

### Create Test Accounts

#### 1. Create a Borrower Account
1. Go to http://localhost:8000
2. Click "Get Started" or "Sign Up"
3. Select "I need a loan" (Borrower)
4. Fill in details:
   - Name: John Borrower
   - Email: borrower@test.com
   - Phone: +265 999 123 456
   - Password: password
5. Complete KYC verification (or skip for demo)

#### 2. Create a Lender Account
1. Click "Sign Up"
2. Select "I want to lend" (Lender)
3. Fill in details:
   - Name: Jane Lender
   - Email: lender@test.com
   - Phone: +265 999 654 321
   - Password: password
4. Complete KYC verification (or skip for demo)

#### 3. Create an Admin Account
Manually in database:
```sql
INSERT INTO users (name, email, password, role, email_verified_at, created_at, updated_at) 
VALUES ('Admin User', 'admin@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NOW(), NOW(), NOW());
-- Password is: password
```

---

## 🎯 Feature Testing Guide

### As a Borrower:
1. **Browse Lenders**
   - Go to `/borrower/browse-lenders`
   - Use filters to find lenders
   - View lender profiles

2. **Apply for Loan**
   - Click "Apply for Loan" on any lender
   - Fill in loan details
   - Submit application

3. **View My Loans**
   - Go to `/borrower/my-loans`
   - See all loan applications
   - Track loan status

### As a Lender:
1. **Deposit Funds**
   - Go to `/lender/dashboard`
   - Use "Deposit Funds" form
   - Enter amount and payment method

2. **Set Lending Preferences**
   - Update your profile
   - Set interest rates
   - Set loan amount ranges
   - Set minimum trust score

3. **Approve Loans**
   - View pending loan requests
   - Review borrower details
   - Approve or reject

4. **Withdraw Earnings**
   - Use "Withdraw Funds" form
   - Enter amount and account details
   - Submit withdrawal request

### As an Admin:
1. **Access Admin Panel**
   - Go to `/admin/dashboard`
   - View platform statistics

2. **Manage Users**
   - Go to `/admin/users`
   - Filter and search users
   - Update user status
   - Adjust trust scores

3. **Review KYC Verifications**
   - Go to `/admin/verifications`
   - View uploaded documents
   - Approve or reject verifications

4. **Monitor Loans**
   - Go to `/admin/loans`
   - View all loans
   - Filter by status

5. **View Analytics**
   - Go to `/admin/analytics`
   - See platform trends
   - View top users

---

## 🔑 Default Credentials

After creating accounts, use:

- **Borrower**: borrower@test.com / password
- **Lender**: lender@test.com / password  
- **Admin**: admin@test.com / password

---

## 📱 Key URLs

| Page | URL | Access |
|------|-----|--------|
| Landing Page | `/` | Public |
| Sign In | `/login` | Public |
| Sign Up | `/register` | Public |
| KYC Verification | `/kyc/verify` | Authenticated |
| Borrower Dashboard | `/app` | Borrower |
| Browse Lenders | `/borrower/browse-lenders` | Borrower |
| Lender Dashboard | `/lender/dashboard` | Lender |
| Admin Dashboard | `/admin/dashboard` | Admin |
| User Management | `/admin/users` | Admin |
| Loan Management | `/admin/loans` | Admin |
| KYC Review | `/admin/verifications` | Admin |

---

## ⚡ Quick Tips

1. **Skip KYC for Testing**: Click "Skip for now" on KYC page
2. **Auto-Approval**: KYC is auto-approved in demo mode
3. **Test Deposits**: Any amount works for testing
4. **Admin Access**: Create admin user via database
5. **Trust Scores**: Default is 50/100 for new users

---

## 🐛 Troubleshooting

### "Class not found" errors
```bash
composer dump-autoload
```

### Assets not loading
```bash
npm run build
php artisan optimize:clear
```

### Migration errors
```bash
php artisan migrate:fresh
```

### Storage errors
```bash
php artisan storage:link
chmod -R 775 storage bootstrap/cache
```

---

## 📚 Next Steps

1. Read the full `SETUP_GUIDE.md` for detailed documentation
2. Customize the landing page content
3. Configure email settings for notifications
4. Set up payment gateway integration
5. Deploy to production server

---

## 🎉 You're Ready!

Your QuickLoan platform is now fully functional with:
- ✅ Landing page
- ✅ User authentication with roles
- ✅ KYC verification system
- ✅ Lender deposit/withdrawal
- ✅ Borrower loan applications
- ✅ Browse lenders with filters
- ✅ Admin panel with full management
- ✅ Transaction tracking
- ✅ Mobile responsive design

Happy lending! 🚀
