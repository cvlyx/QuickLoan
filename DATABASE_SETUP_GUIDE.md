# QuickLoan Database Setup Guide

## Prerequisites
- PHP 8.1 or higher
- MySQL 5.7+ or MariaDB 10.3+
- Composer installed
- Node.js and NPM installed

## Step 1: Database Configuration

### 1.1 Create MySQL Database
Open your MySQL client (phpMyAdmin, MySQL Workbench, or command line) and create a new database:

```sql
CREATE DATABASE quickloan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 1.2 Configure Environment File
The `.env` file contains your database credentials. Update the following values:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=quickloan
DB_USERNAME=root
DB_PASSWORD=your_password_here
```

**Important:** Replace `your_password_here` with your actual MySQL root password. If you don't have a password, leave it empty.

## Step 2: Install Dependencies

### 2.1 Install PHP Dependencies
```bash
composer install
```

### 2.2 Install Node Dependencies
```bash
npm install
```

## Step 3: Generate Application Key

```bash
php artisan key:generate
```

This will generate a unique application key in your `.env` file.

## Step 4: Create Storage Symlink

```bash
php artisan storage:link
```

This creates a symbolic link from `public/storage` to `storage/app/public` for file uploads (KYC documents).

## Step 5: Run Database Migrations

```bash
php artisan migrate
```

This will create all necessary tables:
- `users` - User accounts with role-based access
- `verifications` - KYC verification records
- `loans` - Loan applications and records
- `lender_profiles` - Lender-specific information
- `transactions` - Payment and transaction history
- `reviews` - User reviews and ratings

## Step 6: Seed Database (Optional)

To create test data including admin, lender, and borrower accounts:

```bash
php artisan db:seed
```

**Default Test Accounts:**
- Admin: admin@quickloan.com / password
- Lender: lender@quickloan.com / password
- Borrower: borrower@quickloan.com / password

## Step 7: Build Frontend Assets

```bash
npm run dev
```

For production:
```bash
npm run build
```

## Step 8: Start Development Server

```bash
php artisan serve
```

The application will be available at: `http://localhost:8000`

## Testing the Implementation

### Test Signup Flow
1. Visit `http://localhost:8000/register`
2. Choose role (Borrower or Lender)
3. Fill in registration details:
   - Full Name
   - Email
   - Phone Number
   - Password
4. Submit the form
5. You'll be redirected to KYC verification

### Test KYC Verification
1. After registration, you'll see the KYC verification page
2. Complete the 3-step process:
   - **Step 1:** Upload ID document (National ID, Passport, or Driver's License)
   - **Step 2:** Upload selfie photo
   - **Step 3:** Fill in additional details (Date of Birth, Address)
3. Submit verification
4. For demo purposes, verification is auto-approved
5. You'll be redirected to your role-specific dashboard

### Test Login Flow
1. Visit `http://localhost:8000/login`
2. Enter email and password
3. Click "Sign In"
4. You'll be redirected to your role-based dashboard:
   - **Borrower:** Browse lenders, apply for loans
   - **Lender:** View loan requests, manage lending portfolio
   - **Admin:** Manage users, verifications, and system analytics

## Database Schema Overview

### Users Table
- Basic authentication fields (name, email, password)
- Role field (borrower, lender, admin)
- KYC fields (id_type, id_number, id_document_path, selfie_path)
- Verification status (is_verified, verified_at)
- Financial fields (balance, lender_balance, trust_score)
- Profile fields (phone, address, date_of_birth, profile_photo)

### Verifications Table
- Links to users table
- Type (id_document, facial_recognition, phone, email, address)
- Status (pending, approved, rejected)
- Document storage paths
- Verification metadata (JSON)
- Admin approval tracking

## File Storage

KYC documents are stored in:
- ID Documents: `storage/app/public/kyc/id_documents/`
- Selfies: `storage/app/public/kyc/selfies/`

Make sure the `storage/app/public` directory has write permissions.

## Troubleshooting

### Database Connection Error
- Verify MySQL is running
- Check database credentials in `.env`
- Ensure database exists: `CREATE DATABASE quickloan;`
- Test connection: `php artisan tinker` then `DB::connection()->getPdo();`

### Migration Errors
- Reset database: `php artisan migrate:fresh`
- Check for duplicate migrations
- Verify MySQL version compatibility

### Storage Permission Issues
- Windows: Ensure IIS/Apache has write access to `storage` folder
- Run: `php artisan storage:link` again
- Check folder permissions

### Assets Not Loading
- Run: `npm run dev` or `npm run build`
- Clear browser cache
- Check Vite is running for development

## Security Notes

### Production Deployment
1. Set `APP_ENV=production` in `.env`
2. Set `APP_DEBUG=false` in `.env`
3. Remove KYC skip option in production
4. Implement proper admin review for KYC verification
5. Use HTTPS for all connections
6. Set strong `APP_KEY`
7. Configure proper file upload limits
8. Implement rate limiting for auth endpoints

### KYC Security
- Currently auto-approves for demo purposes
- In production, remove `autoApproveVerification()` method
- Implement manual admin review or integrate with KYC API services
- Add document verification (OCR, face matching)
- Store sensitive documents encrypted

## Next Steps

1. **Configure Payment Gateway:** Set up PayChangu or other payment provider
2. **Email Verification:** Configure SMTP settings for email verification
3. **SMS Verification:** Add phone number verification via SMS
4. **Admin Panel:** Use admin dashboard to review KYC submissions
5. **Testing:** Create test users and verify all flows work correctly

## Support

For issues or questions:
- Check Laravel logs: `storage/logs/laravel.log`
- Enable debug mode: Set `APP_DEBUG=true` in `.env`
- Review database queries: Use Laravel Telescope or Debugbar
