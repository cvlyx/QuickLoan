# QuickLoan - Complete Setup Guide

## Overview
QuickLoan is a comprehensive peer-to-peer lending platform built with Laravel. It connects borrowers with lenders directly, featuring KYC verification, role-based dashboards, and a complete admin panel.

## Features Implemented

### 1. Landing Page
- ✅ Fully responsive design (mobile & desktop)
- ✅ Hero section with statistics
- ✅ Features showcase
- ✅ How it works section
- ✅ Testimonials
- ✅ Call-to-action sections
- ✅ Mobile-first navigation

### 2. Authentication System
- ✅ Custom sign-up page with role selection (Borrower/Lender)
- ✅ Custom sign-in page
- ✅ Role-based registration (borrower, lender, admin)
- ✅ Phone number collection
- ✅ Password visibility toggle
- ✅ Remember me functionality
- ✅ Forgot password flow

### 3. KYC Verification System
- ✅ Multi-step verification process
- ✅ ID document upload (National ID, Passport, Driver's License)
- ✅ ID number capture
- ✅ Selfie/facial recognition upload
- ✅ Date of birth collection
- ✅ Address verification
- ✅ Image preview before upload
- ✅ Auto-approval for demo (can be disabled)
- ✅ Admin verification review system

### 4. Lender Features
- ✅ Dedicated lender dashboard
- ✅ Portfolio statistics (total lent, earned, active loans)
- ✅ Deposit funds system
  - Bank transfer
  - Mobile money
- ✅ Withdrawal system
  - Minimum withdrawal amount
  - Account details capture
- ✅ Lender profile management
  - Set minimum/maximum loan amounts
  - Set default interest rates
  - Set minimum trust score requirements
  - Bio/description
- ✅ Loan approval system
- ✅ Recent loans overview
- ✅ Transaction history

### 5. Borrower Features
- ✅ Browse lenders page with filters
  - Sort by interest rate
  - Sort by rating
  - Sort by trust score
  - Filter by minimum amount
  - Filter by maximum interest
- ✅ Lender profiles with:
  - Trust score
  - Interest rates
  - Loan range
  - Reviews and ratings
  - Completed loans count
  - Verification status
- ✅ Loan application system
  - Select specific lender
  - Choose loan amount
  - Select purpose
  - Choose repayment period
- ✅ My loans page
- ✅ Loan statistics

### 6. Admin Panel
- ✅ Comprehensive admin dashboard
- ✅ Platform statistics
  - Total users (borrowers/lenders)
  - Verified users count
  - Total loans
  - Active/pending loans
  - Total disbursed/repaid amounts
  - Pending verifications
- ✅ User management
  - View all users
  - Filter by role
  - Filter by verification status
  - Search users
  - Update user status
  - Suspend users
  - Adjust trust scores
- ✅ Loan management
  - View all loans
  - Filter by status
  - Search by borrower
  - Loan details
- ✅ KYC verification review
  - View pending verifications
  - Approve verifications
  - Reject with reason
  - View uploaded documents
- ✅ Transaction monitoring
  - View all transactions
  - Filter by type
  - Filter by status
- ✅ Analytics dashboard
  - Monthly loan trends
  - Loans by status
  - Top borrowers
  - Top lenders

### 7. Database Structure
- ✅ Users table with role-based fields
- ✅ Loans table with complete loan lifecycle
- ✅ Lender profiles table
- ✅ Transactions table
- ✅ Reviews table
- ✅ Verifications table

### 8. Models & Relationships
- ✅ User model with role helpers
- ✅ Loan model with calculations
- ✅ LenderProfile model
- ✅ Transaction model with auto-reference
- ✅ Review model
- ✅ Verification model
- ✅ All relationships properly defined

## Installation Steps

### 1. Prerequisites
- PHP 8.1 or higher
- Composer
- Node.js & NPM
- MySQL or PostgreSQL

### 2. Database Setup
```bash
# Run migrations
php artisan migrate

# (Optional) Create an admin user manually in database
# Set role = 'admin' for admin access
```

### 3. Install Dependencies
```bash
# Install PHP dependencies
composer install

# Install NPM dependencies
npm install

# Build assets
npm run build
```

### 4. Environment Configuration
Make sure your `.env` file has:
```env
APP_NAME=QuickLoan
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=quickloan
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 5. Storage Setup
```bash
# Create storage link for file uploads
php artisan storage:link
```

### 6. Start Development Server
```bash
# Start Laravel server
php artisan serve

# In another terminal, start Vite
npm run dev
```

## User Roles & Access

### Borrower
- Can browse lenders
- Can apply for loans
- Can view loan history
- Can make repayments
- Default role for new users

### Lender
- Can deposit/withdraw funds
- Can set lending preferences
- Can approve loan applications
- Can view portfolio
- Can earn interest on loans
- Must deposit minimum amount to be verified as active lender

### Admin
- Full platform access
- User management
- Loan oversight
- KYC verification approval
- Analytics and reporting
- Transaction monitoring

## Key Routes

### Public Routes
- `/` - Landing page
- `/login` - Sign in
- `/register` - Sign up with role selection

### Authenticated Routes
- `/kyc/verify` - KYC verification process
- `/app` - Main application dashboard

### Lender Routes
- `/lender/dashboard` - Lender dashboard
- `/lender/deposit` - Deposit funds
- `/lender/withdraw` - Withdraw funds

### Borrower Routes
- `/borrower/browse-lenders` - Browse available lenders
- `/borrower/apply-loan` - Apply for loan
- `/borrower/my-loans` - View my loans

### Admin Routes
- `/admin/dashboard` - Admin dashboard
- `/admin/users` - User management
- `/admin/loans` - Loan management
- `/admin/verifications` - KYC verification review
- `/admin/transactions` - Transaction history
- `/admin/analytics` - Platform analytics

## Default Values

### Trust Score
- New users: 50/100
- Increases with successful repayments
- Decreases with defaults

### Interest Rates
- Default: 8.5%
- Lenders can set custom rates
- Range: 1% - 50%

### Loan Amounts
- Minimum: MWK 175,000
- Maximum: MWK 8,750,000
- Lenders can set their own ranges

### Repayment Periods
- 3, 6, 12, 18, or 24 months

## Security Features

1. **KYC Verification**
   - ID document upload
   - Facial recognition/selfie
   - Admin review process

2. **Role-Based Access Control**
   - Middleware protection
   - Controller-level checks
   - View-level permissions

3. **Transaction Security**
   - Database transactions
   - Balance verification
   - Audit trail

4. **Data Protection**
   - CSRF protection
   - Password hashing
   - Secure file storage

## Development Notes

### For Demo Purposes
- KYC auto-approval is enabled (can be disabled in `KYCController.php`)
- Skip KYC option available (should be removed in production)

### Production Recommendations
1. Remove KYC skip functionality
2. Implement manual verification review
3. Add email verification
4. Add SMS verification
5. Implement payment gateway integration
6. Add automated credit scoring
7. Implement loan repayment reminders
8. Add notification system
9. Implement real-time updates
10. Add comprehensive logging

## File Structure

```
app/
├── Http/Controllers/
│   ├── AdminController.php
│   ├── BorrowerController.php
│   ├── KYCController.php
│   ├── LenderController.php
│   └── Auth/
│       ├── RegisteredUserController.php
│       └── AuthenticatedSessionController.php
├── Models/
│   ├── User.php
│   ├── Loan.php
│   ├── LenderProfile.php
│   ├── Transaction.php
│   ├── Review.php
│   └── Verification.php

resources/views/
├── landing.blade.php
├── auth/
│   ├── custom-login.blade.php
│   └── custom-register.blade.php
├── kyc/
│   └── verify.blade.php
├── lender/
│   └── dashboard.blade.php
├── borrower/
│   └── browse-lenders.blade.php
├── admin/
│   └── dashboard.blade.php
└── layouts/
    └── app.blade.php

database/migrations/
├── 2024_01_01_000001_add_role_fields_to_users_table.php
├── 2024_01_01_000002_create_loans_table.php
├── 2024_01_01_000003_create_lender_profiles_table.php
├── 2024_01_01_000004_create_transactions_table.php
├── 2024_01_01_000005_create_reviews_table.php
└── 2024_01_01_000006_create_verifications_table.php
```

## Support & Troubleshooting

### Common Issues

1. **Migration Errors**
   - Ensure database is created
   - Check database credentials in `.env`
   - Run `php artisan migrate:fresh` for clean start

2. **Asset Not Loading**
   - Run `npm run build`
   - Clear browser cache
   - Check Vite is running

3. **File Upload Errors**
   - Run `php artisan storage:link`
   - Check storage permissions
   - Verify upload limits in `php.ini`

4. **Role Access Issues**
   - Verify user role in database
   - Check middleware configuration
   - Clear application cache

## Future Enhancements

- [ ] Email notifications
- [ ] SMS notifications
- [ ] Real-time chat between lenders and borrowers
- [ ] Automated loan matching
- [ ] Credit score calculation
- [ ] Payment gateway integration
- [ ] Mobile app (React Native/Flutter)
- [ ] Advanced analytics
- [ ] Loan insurance
- [ ] Multi-currency support

## License
This project is built for educational/demonstration purposes.
