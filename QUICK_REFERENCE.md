# GIGA Shop - Quick Reference

## 🎯 Архитектура MVC

```
Request → Router (index.php) → Controller → Model → View → Response
           ↓
    public/index.php (маршрутизация)
    ↓
    src/Controllers/* (обработка логики)
    ↓
    src/Models/* (работа с БД)
    ↓
    src/Views/* (вывод HTML)
```

## 📁 Файлы по типам

### Контроллеры (src/Controllers/)
| Файл | Назначение |
|------|-----------|
| `BaseController.php` | Базовый класс (render, json, auth) |
| `HomeController.php` | Каталог, категории, поиск |
| `AuthController.php` | Регистрация, вход, выход |
| `AccountController.php` | Личный кабинет, профиль |
| `ApiCartController.php` | AJAX корзина (add/remove/update) |
| `ApiFavoriteController.php` | AJAX лайки (toggle/get/remove) |
| `Admin/*` | Админ-панель (Auth, Dashboard, Products, Categories, Users, Ads) |

### Модели (src/Models/)
| Файл | Таблица | Основные методы |
|------|--------|-----------------|
| `BaseModel.php` | - | find, all, where, create, update, delete, count |
| `User.php` | users | findByEmail, register, getUserWithCartCount |
| `Product.php` | products | getWithCategory, getByCategory, search |
| `Category.php` | categories | getTreeStructure, getRootCategories, getSubcategories |
| `Cart.php` | carts | getOrCreateCart, addItem, removeItem, getCartTotal |
| `Favorite.php` | favorites | isFavorite, addFavorite, removeFavorite |
| `Ad.php` | ads | getByPosition, getActive |
| `Admin.php` | admins | findByEmail, createAdmin |

### Helpers (src/Helpers/)
| Файл | Функции |
|------|---------|
| `Database.php` | getInstance() - Singleton PDO connection |
| `Security.php` | hashPassword, verifyPassword, validateEmail, generateToken, sanitize |

### Views (src/Views/)
| Файл | Содержимое |
|------|-----------|
| `layout.php` | Главная обертка (header, sidebar, footer) |
| `home/home.php` | Главная страница с сеткой товаров |
| `home/category.php` | Товары по категориям |
| `home/product.php` | Детали товара |
| `home/search.php` | Результаты поиска |
| `auth/login.php` | Форма входа |
| `auth/register.php` | Форма регистрации |
| `account/dashboard.php` | Личный кабинет (корзина, лайки) |
| `admin/dashboard.php` | Статистика |
| `admin/products/index.php` | Список товаров |
| `admin/products/form.php` | Форма товара (create/edit) |
| `admin/categories/index.php` | Управление категориями |
| `admin/users/index.php` | Список пользователей |
| `admin/users/view.php` | Профиль пользователя |
| `admin/ads/index.php` | Управление объявлениями |

## 🔄 Маршруты

```php
// Главные маршруты
GET  /                           // HomeController::index
GET  /category?slug=...          // HomeController::category
GET  /product?slug=...           // HomeController::product
GET  /search?q=...               // HomeController::search

// Авторизация
GET  /auth/login                 // AuthController::loginPage
POST /auth/login                 // AuthController::login (JSON)
GET  /auth/register              // AuthController::registerPage
POST /auth/register              // AuthController::register (JSON)
GET  /auth/logout                // AuthController::logout

// Личный кабинет (требует auth)
GET  /account/dashboard          // AccountController::dashboard
POST /account/update-profile     // AccountController::updateProfile (JSON)
POST /account/change-password    // AccountController::changePassword (JSON)

// API AJAX (требует auth)
POST /api/cart/add               // ApiCartController::addToCart (JSON)
POST /api/cart/remove            // ApiCartController::removeFromCart (JSON)
POST /api/cart/update            // ApiCartController::updateQuantity (JSON)
POST /api/favorite/toggle        // ApiFavoriteController::toggle (JSON)

// Админ
GET  /admin/login                // Admin\AuthController::login
POST /admin/login                // Admin\AuthController::handleLogin (JSON)
GET  /admin/dashboard            // Admin\DashboardController::index
GET  /admin/products             // Admin\ProductsController::index
POST /admin/products/store       // Admin\ProductsController::store (JSON)
```

## 💾 Использование БД

### Получить товар
```php
$productModel = new Product();
$product = $productModel->find($id);
// SELECT * FROM products WHERE id = ?
```

### Получить товары категории
```php
$products = $productModel->getByCategory($categoryId, limit: 12);
// SELECT p.*, c.name FROM products p LEFT JOIN categories c WHERE p.category_id = ?
```

### Дерево категорий
```php
$categoryModel = new Category();
$tree = $categoryModel->getTreeStructure();
// Рекурсивное построение древа с parent_id
```

### Добавить в корзину
```php
$cartModel = new Cart();
$cartId = $cartModel->getOrCreateCart($userId);
$cartModel->addItem($cartId, $productId, $quantity);
// Если товар уже есть - обновить quantity
```

### Получить корзину полностью
```php
$cart = $cartModel->getUserCart($userId);
// { id, user_id, items: [...], total, item_count }
```

### Управление лайками
```php
$favoriteModel = new Favorite();
$isFavorite = $favoriteModel->isFavorite($userId, $productId);
$favoriteModel->addFavorite($userId, $productId);
$favoriteModel->removeFavorite($userId, $productId);
```

## 🔐 Безопасность в коде

### ✅ Защита от SQL инъекций
```php
// ПРАВИЛЬНО
$stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);

// НЕПРАВИЛЬНО (никогда так не делать!)
$query = "SELECT * FROM users WHERE email = '{$email}';";
```

### ✅ Protection CSRF
```php
// Генерация
$token = Security::generateToken(); // Сохраняется в $_SESSION

// Проверка в контроллере
if (!Security::verifyToken($_POST['csrf_token'])) {
    $this->json(['success' => false], 403);
}
```

### ✅ Хеширование пароля
```php
// При регистрации
$hash = Security::hashPassword($password);

// При проверке
if (Security::verifyPassword($inputPassword, $hash)) {
    // Успешно
}
```

### ✅ Output escaping
```php
<?php echo htmlspecialchars($user['name']); ?>
// Преобразует <, >, " в &lt; &gt; &quot;
```

## 🎨 Frontend (public/)

### HTML структура
```html
<header>
  <div class="header-top">
    <a class="logo">GIGA</a>
    <form class="search-box">...</form>
    <div class="user-menu">...</div>
  </div>
</header>

<div class="container-main">
  <aside class="sidebar"> <!-- Категории слева -->
  <main class="main-content"> <!-- Товары посередине -->
  <aside class="sidebar"> <!-- Реклама справа -->
</div>
```

### CSS переменные
```css
:root {
  --primary-color: #ff6b35;      /* Оранжевый */
  --secondary-color: #f7931e;    /* Желтый -->
  --dark-color: #1a1a1a;         /* Темный -->
  --light-color: #f5f5f5;        /* Светлый -->
  --danger-color: #f44336;       /* Красный -->
}
```

### JavaScript (app.js)
```javascript
// Добавить в корзину
CartManager.addToCart(productId);

// Лайкнуть товар
FavoriteManager.toggle(productId);

// Уведомления
CartManager.showNotification(message, 'success');
```

## 🚀 Развертывание

### Требования сервера
```
PHP 8.1+
MySQL 5.7+
Apache (с mod_rewrite)
```

### Настройка Apache
```apache
<VirtualHost *:80>
    ServerName gigashop.local
    DocumentRoot /var/www/html/giga-shop/public
    
    <Directory /var/www/html/giga-shop/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

### .env для продакшена
```
APP_ENV=production
APP_DEBUG=false
DB_HOST=localhost
DB_NAME=giga_prod
DB_USER=giga_user
DB_PASS=strong_password_here
SESSION_LIFETIME=604800
```

## 📊 Примеры запросов API

### Регистрация (POST /auth/register)
```json
{
  "name": "Иван",
  "email": "ivan@example.com",
  "password": "Secure@123",
  "password_confirm": "Secure@123",
  "csrf_token": "token_here"
}
```

### Добавить в корзину (POST /api/cart/add)
```json
{
  "product_id": 1,
  "quantity": 2
}
```

### Ответ корзины (GET /api/cart/get)
```json
{
  "success": true,
  "cart": {
    "id": 1,
    "user_id": 1,
    "items": [
      {
        "id": 1,
        "product_id": 1,
        "name": "Товар 1",
        "price": 999.00,
        "quantity": 2
      }
    ],
    "total": 1998.00,
    "item_count": 2
  }
}
```

## 🧪 Тестирование

```bash
# cURL примеры

# Вход
curl -X POST http://localhost/auth/login \
  -d "email=test@test.com&password=Test123&csrf_token=..."

# Добавить в корзину
curl -X POST http://localhost/api/cart/add \
  -H "Content-Type: application/json" \
  -d '{"product_id":1,"quantity":1}'

# Лайкнуть товар
curl -X POST http://localhost/api/favorite/toggle \
  -H "Content-Type: application/json" \
  -d '{"product_id":1}'
```

---

**Для полной документации смотри README.md**
