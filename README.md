# CRM App (Laravel + Inertia + Vue 3 + Tailwind CSS)

A modern, fast and user-friendly **Customer Relationship Management (CRM)** system.  
Lead management, follow-up tracking, lead update history, filtering, pagination and everything included.

## Features

- **Laravel 12** – Backend
- **Inertia.js + Vue 3** – SPA-like UX without page reloads
- **Tailwind CSS** – Beautiful UI
- **Lead Management** – Create, View, Edit, Delete
- **Lead History / Timeline** – Tracks every update
- **Modal-based UI** – View, Create, Edit all in modals
- **Search + Filter** – By name, status, follow-up date
- **Pagination** – Dynamic, icon-based
- **Authentication** – Custom authentication with laravel + Inertia + Vue

## Tech Stack

| Layer       | Technology                     |
|-------------|--------------------------------|
| Backend     | Laravel 12                     |
| Frontend    | Vue 3 + Inertia.js             |
| Styling     | Tailwind CSS                   |
| Database    | MySQL                          |
| Icons       | Heroicons                      |

## Installation

### 1. Clone the repo
```bash
HTTPS: git clone https://github.com/gsshohel1314/CRM.git
SSH: git clone git@github.com:gsshohel1314/CRM.git
cd CRM
```

### 2. Install dependencies
```bash
composer install
npm install
```

### 3. Copy .env
```bash
cp .env.example .env
```

### 4. Generate app key
```bash
php artisan key:generate
```

### 5. Configure database (.env)
```bash
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_db_name
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 6. Run migrations
```bash
php artisan migrate
```

### 7. Start development servers
```bash
# Terminal 1
php artisan serve

# Terminal 2
npm run dev
```

## Authentication
- **Register** → Create a new user
- **Login** → Access leads list
- Each lead can only be viewed/edited/deleted by its creator

## Usage
- **Add Lead:** Click Add New button → Modal opens → Fill form → Create
- **View Lead:** Click "Eye" icon → Modal with details + lead history
- **Edit Lead:** Click "Pencil" icon → Edit + add update note
- **Delete Lead:** Click "Trash" icon → Confirm → Deleted (with history)
- **Search/Filter:** Search box + status + followup date → Auto-filter
- **Reset Filters:** "Reset" → Clear all filters + clean URL

