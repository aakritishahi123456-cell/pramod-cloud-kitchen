# Pramod Kitchen - Setup Guide

## 🚀 Quick Setup for Windows

### Step 1: Install XAMPP (Easiest Method)

1. **Download XAMPP**
   - Go to: https://www.apachefriends.org/download.html
   - Download "XAMPP for Windows" (latest version)

2. **Install XAMPP**
   - Run the installer as Administrator
   - Install to: `C:\xampp`
   - Install Apache and MySQL components

3. **Start Services**
   - Open XAMPP Control Panel
   - Start Apache service
   - Start MySQL service
   - Both should show green status

### Step 2: Setup Project

1. **Move Project**
   - Move your project to: `C:\xampp\htdocs\pramod-kitchen`

2. **Open Terminal**
   - Open XAMPP Shell (from XAMPP Control Panel)
   - Or use Command Prompt as Administrator

3. **Navigate to Project**
   ```bash
   cd C:\xampp\htdocs\pramod-kitchen
   ```

### Step 3: Install Dependencies

1. **Install Composer Dependencies**
   ```bash
   composer install
   ```

2. **Install Node Dependencies**
   ```bash
   npm install
   ```

### Step 4: Database Setup

1. **Access phpMyAdmin**
   - Go to: http://localhost/phpmyadmin
   - Create new database: `pramod_kitchen`

2. **Setup Environment**
   ```bash
   copy .env.example .env
   ```

3. **Generate App Key**
   ```bash
   php artisan key:generate
   ```

### Step 5: Run Migrations

1. **Fresh Migration with Seed**
   ```bash
   php artisan migrate:fresh --seed
   ```

### Step 6: Start Application

1. **Start Laravel Server**
   ```bash
   php artisan serve
   ```

2. **Access Application**
   - Frontend: http://localhost:8000
   - Admin Login: http://localhost:8000/login

### 🔑 Login Credentials

- **Email**: admin@pramodkitchen.com
- **Password**: admin123

### 🛠️ Troubleshooting

If you get "php command not found":

1. **Use XAMPP Shell**
   - Open XAMPP Control Panel
   - Click "Shell" button
   - This shell has PHP in PATH

2. **Or use full path**
   ```bash
   C:\xampp\php\php.exe artisan serve
   ```

3. **Check PHP is working**
   ```bash
   C:\xampp\php\php.exe --version
   ```

### 📱 Alternative: Use Docker

If XAMPP doesn't work, try Docker:

1. **Install Docker Desktop**
2. **Create docker-compose.yml** (I can help create this)
3. **Run**: `docker-compose up -d`

### 🎯 Success Indicators

You'll know it's working when:
- ✅ Apache and MySQL are green in XAMPP
- ✅ `composer install` completes successfully
- ✅ `php artisan migrate:fresh --seed` shows success
- ✅ `php artisan serve` shows "Server running on http://127.0.0.1:8000"
- ✅ Browser shows Laravel welcome page at localhost:8000

### 📞 Need Help?

If you're still stuck:
1. Tell me exactly what error you see
2. Share your XAMPP version
3. Confirm Apache and MySQL are running
4. Check if port 8000 is available

Let me know which step you're having trouble with!
