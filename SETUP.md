# 🚀 Study Buddy - Complete Setup Guide

## 📋 Quick Setup Instructions

### Step 1: Create MySQL Database

Open MySQL command line or phpMyAdmin and run:

```sql
CREATE DATABASE studybuddy;
```

### Step 2: Run Migrations

```bash
php artisan migrate
```

This will create all the necessary tables:
- users
- courses
- notes
- quizzes
- questions
- discussions
- comments

### Step 3: Seed the Database (Recommended)

```bash
php artisan db:seed
```

This creates sample data including:
- **Admin User**: admin@studybuddy.com (password: password123)
- **Student Users**: john@studybuddy.com, jane@studybuddy.com (password: password123)
- **3 Sample Courses**
- **Sample Notes, Quizzes, and Discussions**

### Step 4: Create Storage Symlink

```bash
php artisan storage:link
```

### Step 5: Build Frontend Assets

```bash
npm run build
```

Or for development with hot reload:

```bash
npm run dev
```

### Step 6: Start the Server

```bash
php artisan serve
```

Visit: **http://localhost:8000**

---

## ✅ Verification Checklist

After setup, verify:

- [ ] Can access homepage at http://localhost:8000
- [ ] Can register a new account
- [ ] Can login with seeded accounts
- [ ] Dashboard shows properly
- [ ] Can view courses list
- [ ] Can create and view notes
- [ ] Can take quizzes
- [ ] Can create discussions and comments

---

## 🔑 Default Login Credentials

### Admin Account
```
Email: admin@studybuddy.com
Password: password123
```

**Admin Capabilities:**
- Create, edit, and delete courses
- Manage all content
- Access all features

### Student Accounts
```
Email: john@studybuddy.com
Password: password123
```
```
Email: jane@studybuddy.com
Password: password123
```

**Student Capabilities:**
- Browse and access courses
- Create and share notes
- Take quizzes
- Start discussions
- Comment on posts

---

## 🎯 Features Tour

### 1. **Dashboard**
   - Overview of recent courses, notes, quizzes, and discussions
   - Quick action buttons
   - Statistics cards

### 2. **Courses**
   - Browse all available courses
   - View course details
   - Access related notes, quizzes, and discussions
   - Admin can create/edit/delete courses

### 3. **Notes**
   - Create study notes with file attachments (PDF, DOC, TXT)
   - Link notes to specific courses
   - View and share notes with others

### 4. **Quizzes**
   - Take interactive multiple-choice quizzes
   - Get instant results with scores
   - View quiz details and questions

### 5. **Discussions**
   - Start new discussion topics
   - Link discussions to courses
   - Comment on discussions
   - Real-time conversation threads

---

## 🛠️ Troubleshooting

### Issue: "Access denied for user 'root'@'localhost'"

**Solution:** Update database credentials in `.env` file:
```env
DB_USERNAME=your_mysql_username
DB_PASSWORD=your_mysql_password
```

### Issue: "SQLSTATE[HY000] [1049] Unknown database 'studybuddy'"

**Solution:** Create the database first:
```sql
CREATE DATABASE studybuddy;
```

### Issue: "The stream or file could not be opened"

**Solution:** Fix permissions:
```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

### Issue: "Mix manifest does not exist"

**Solution:** Build the assets:
```bash
npm install
npm run build
```

### Issue: "Class 'Storage' not found"

**Solution:** Create storage link:
```bash
php artisan storage:link
```

---

## 📊 Database Structure Overview

### Users Table
- id, name, email, password, role (student/admin)

### Courses Table
- id, title, description, created_by (user_id)

### Notes Table
- id, title, content, course_id, user_id, file_path

### Quizzes Table
- id, title, description, course_id, total_marks, duration_minutes

### Questions Table
- id, quiz_id, question_text, options (a,b,c,d), correct_answer, marks

### Discussions Table
- id, topic, content, user_id, course_id

### Comments Table
- id, discussion_id, user_id, comment

---

## 🎨 Customization

### Change App Name
Edit `.env`:
```env
APP_NAME="Your App Name"
```

### Change Colors
Edit Tailwind classes in views:
- Blue = Primary color (courses)
- Green = Notes
- Yellow = Quizzes
- Purple = Discussions

### Add More Quiz Questions
Edit `database/seeders/DatabaseSeeder.php` and run:
```bash
php artisan db:seed --class=DatabaseSeeder
```

---

## 📱 Testing the Application

### Test User Registration
1. Click "Register" on homepage
2. Fill in details
3. Should redirect to dashboard

### Test Course Creation (Admin Only)
1. Login as admin
2. Go to Courses
3. Click "Create Course"
4. Fill form and submit

### Test Quiz Taking
1. Go to Quizzes
2. Click "Take Quiz" on any quiz
3. Answer questions
4. Submit and view results

### Test Discussions
1. Go to Discussions
2. Click "Start Discussion"
3. Create topic
4. Add comments

---

## 🚀 Going to Production

### 1. Update .env for Production
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com
```

### 2. Optimize Application
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
npm run build
```

### 3. Set Proper Permissions
```bash
chmod -R 755 storage
chmod -R 755 bootstrap/cache
```

### 4. Use HTTPS
Enable SSL certificate on your server

### 5. Regular Backups
Backup database regularly:
```bash
mysqldump -u username -p studybuddy > backup.sql
```

---

## 📞 Need Help?

- Check Laravel documentation: https://laravel.com/docs
- Check Tailwind CSS docs: https://tailwindcss.com/docs
- Review error logs: `storage/logs/laravel.log`

---

**🎉 Congratulations! Your Study Buddy platform is ready!**
