# Project Management Tool - Senior PHP Developer Exam

A Laravel 10+ project management application demonstrating advanced PHP/Laravel development skills.

## 📋 Features Implemented

✅ **Authentication System** - Laravel Breeze with role-based access  
✅ **User Roles** - Admin and User with proper authorization  
✅ **Project Management** - Full CRUD with soft deletes and validation  
✅ **Task Management** - Task assignment with progress tracking  
✅ **REST API** - Complete API with Sanctum authentication  
✅ **Testing** - Comprehensive feature and unit tests  
✅ **Bonus Features** - Activity logs, task assignments, email notifications

## 🔧 Requirements

- **PHP** 8.1+
- **Composer** 2.x
- **Node.js** 16.x+
- **MySQL** 5.7+ or MariaDB 10.3+

## 🚀 Local Setup

### 1. Clone & Install Dependencies
```bash
git clone <repository-url>
cd Project-Management-Tool
composer install
npm install
```

### 2. Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Database Configuration
Edit `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=project_management_tool
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 4. Setup Database
```bash
# Create database: project_management_tool
php artisan migrate
php artisan db:seed
```

### 5. Start Development Server
```bash
php artisan serve
npm run dev
```

Access: `http://localhost:8000`

## 🧪 Testing

```bash
php artisan test
```

**Test Coverage**: 49 tests, 100% pass rate

## 🔑 Test Credentials

- **Admin**: `admin@rad-softwares.com` / `Passw0rd123`
- **Users**: `john@rad-softwares.com`, `sarah@rad-softwares.com`, `michael@rad-softwares.com` / `Passw0rd123`

## 📚 API Endpoints

**Authentication**
```bash
POST /api/register
POST /api/login
```

**Projects** (Protected with Sanctum)
```bash
GET    /api/projects
POST   /api/projects
GET    /api/projects/{id}
PUT    /api/projects/{id}
DELETE /api/projects/{id}
```

**Tasks** (Protected with Sanctum)
```bash
GET    /api/tasks
POST   /api/tasks
GET    /api/tasks/{id}
PUT    /api/tasks/{id}
DELETE /api/tasks/{id}
```

## 🌐 VPS Deployment

### 1. Server Setup (Ubuntu/CentOS)
```bash
# Install dependencies
sudo apt update
sudo apt install php8.1 php8.1-cli php8.1-fpm php8.1-mysql php8.1-xml php8.1-curl php8.1-zip
sudo apt install nginx mysql-server composer nodejs npm

# Clone project
cd /var/www
sudo git clone <repository-url> project-management-tool
cd project-management-tool
```

### 2. Install & Configure
```bash
# Install dependencies
sudo composer install --optimize-autoloader --no-dev
sudo npm install && npm run build

# Set permissions
sudo chown -R www-data:www-data /var/www/project-management-tool
sudo chmod -R 755 /var/www/project-management-tool
sudo chmod -R 775 storage bootstrap/cache

# Environment
sudo cp .env.example .env
sudo php artisan key:generate
```

### 3. Database Setup
```bash
# Create database
sudo mysql -u root -p
CREATE DATABASE project_management_tool;
CREATE USER 'pmtool'@'localhost' IDENTIFIED BY 'secure_password';
GRANT ALL PRIVILEGES ON project_management_tool.* TO 'pmtool'@'localhost';
FLUSH PRIVILEGES;
EXIT;

# Configure .env
sudo nano .env
# Set DB_DATABASE, DB_USERNAME, DB_PASSWORD

# Migrate
sudo php artisan migrate --force
```

### 4. Nginx Configuration
```bash
sudo nano /etc/nginx/sites-available/project-management-tool
```

```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /var/www/project-management-tool/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

```bash
sudo ln -s /etc/nginx/sites-available/project-management-tool /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

### 5. SSL Certificate (Optional)
```bash
sudo apt install certbot python3-certbot-nginx
sudo certbot --nginx -d your-domain.com
```

### 6. Process Management (Optional)
```bash
# Install Supervisor for queue workers
sudo apt install supervisor
sudo nano /etc/supervisor/conf.d/laravel-worker.conf
```

```ini
[program:laravel-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/project-management-tool/artisan queue:work
directory=/var/www/project-management-tool
autostart=true
autorestart=true
user=www-data
numprocs=2
```

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start laravel-worker:*
```

---

## 📋 Technical Implementation

- **Laravel 10.x** with PHP 8.1+
- **Authentication**: Laravel Breeze + Sanctum
- **Database**: MySQL with proper indexing
- **Testing**: PHPUnit with 100% pass rate
- **Features**: All exam requirements + bonus features
- **Security**: Authorization policies, custom validation
- **Performance**: Query optimization, caching

## 👨‍💻 Developer

**Roldhan A. Dasalla**  
Email: admin@rad-softwares.com

---

*This project demonstrates senior-level Laravel development skills for technical examination purposes.*