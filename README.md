# Todo App


## ⚙️ Installation

### Requirements
- PHP 8.4+
- Composer
- Node.js & npm
- Laravel Herd (recommended) or any local server

### Steps

1. Clone the repository:
```bash
git clone https://github.com/ivanfrasquetmascarell/Prueba-Mini-Gestor-de-Tareas-Laravel.git
cd todo-app
```

2. Install PHP dependencies:
```bash
composer install
```

3. Install JS dependencies:
```bash
npm install
```

4. Copy the environment file:
```bash
cp .env.example .env
```

5. Generate the application key:
```bash
php artisan key:generate
```

6. Run migrations and seeders:
```bash
php artisan migrate --seed
```

7. Start the development servers:
```bash
npm run dev
php artisan serve
```

8. Open your browser at **http://localhost:8000** or **http://todo-app.test** if using Herd.
