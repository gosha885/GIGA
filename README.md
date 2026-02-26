# GIGA Shop - Production E-Commerce Platform

Полнофункциональный e-commerce проект на **PHP 8.1+** с чистой архитектурой MVC, корзиной, лайками и админ-панелью.

## 📋 Структура проекта

```
GIGA/
├── config/              # Конфигурация БД и приложения
├── src/
│   ├── Controllers/     # Контроллеры (Business Logic)
│   ├── Models/          # Модели данных (ORM-style)
│   ├── Views/           # HTML шаблоны
│   ├── Helpers/         # Вспомогательные классы
│   └── Middleware/      # Middleware (расширяемо)
├── public/              # Web root (DocumentRoot)
│   ├── index.php        # Entry point & Router
│   ├── css/style.css    # Responsive design
│   ├── js/app.js        # AJAX handlers
│   └── images/          # Media & uploads
├── admin/               # Admin panel
├── sql/schema.sql       # MySQL инициализация
├── .env.example         # Пример конфигурации
└── install.sh           # Installation script
```

## 🗄️ Таблицы БД

| Таблица | Назначение | Ключи |
|---------|-----------|-------|
| `users` | Пользователи | id, email (UNIQUE) |
| `categories` | Категории (вложенные) | id, parent_id, slug |
| `products` | Товары | id, category_id, status |
| `carts` | Корзины (1 на user) | id, user_id (UNIQUE) |
| `cart_items` | Товары в корзине | cart_id, product_id (UNIQUE) |
| `favorites` | Лайки | user_id, product_id (UNIQUE) |
| `ads` | Объявления | id, position |
| `admins` | Администраторы | id, email (UNIQUE), role |

## 🔐 Безопасность

✅ **SQL Injection**: PDO prepared statements для всех запросов
✅ **CSRF**: Генерация и проверка токенов в формах
✅ **Password Hashing**: BCrypt (cost=12)
✅ **XSS**: htmlspecialchars() для вывода
✅ **Validation**: Email, password strength, data types
✅ **Sessions**: Привязка к user_id

## 🎯 Функционал

### Для пользователей
- ✅ Регистрация с валидацией
- ✅ Авторизация через сессии
- ✅ Каталог товаров с категориями
- ✅ Поиск по названию/описанию
- ✅ Корзина (AJAX, сохранение в БД)
- ✅ Лайки/Избранное
- ✅ Личный кабинет (профиль, корзина, лайки)
- ✅ Редактирование пароля

### Для админов
- ✅ Авторизация в админ-панель
- ✅ CRUD товаров (create, read, update, delete)
- ✅ Управление категориями (с вложенностью)
- ✅ Управление объявлениями (left/right position)
- ✅ Просмотр пользователей
- ✅ Просмотр корзин и лайков пользователя

## 🚀 API Endpoints

### Авторизация
```
GET  /auth/login              Форма входа
POST /auth/login              Обработка входа (JSON)
GET  /auth/register           Форма регистрации
POST /auth/register           Обработка регистрации (JSON)
GET  /auth/logout             Выход (сессия разрушается)
```

### Frontend (основное)
```
GET  /                        Главная (каталог)
GET  /category?slug=...       Товары категории
GET  /search?q=...            Поиск товаров
GET  /product?slug=...        Детали товара
```

### Аккаунт (требует auth)
```
GET  /account/dashboard       Личный кабинет
POST /account/update-profile  Обновить данные
POST /account/change-password Изменить пароль
```

### API AJAX (требует auth)
```
GET  /api/cart/get            Получить корзину
POST /api/cart/add            Добавить товар
POST /api/cart/remove         Удалить товар
POST /api/cart/update         Обновить количество
POST /api/cart/clear          Очистить

POST /api/favorite/toggle     Лайк/Дизлайк
GET  /api/favorite/get        Получить лайки
POST /api/favorite/remove     Удалить лайк
```

### Админ-панель
```
GET  /admin/login             Вход админа
POST /admin/login             Обработка входа
GET  /admin/logout            Выход

GET  /admin/dashboard         Статистика
GET  /admin/products          Список товаров
GET  /admin/products/create   Форма создания
POST /admin/products/store    Создать товар
GET  /admin/products/:id/edit Редактирование
POST /admin/products/update   Обновить товар
POST /admin/products/delete   Удалить товар

GET  /admin/categories        Управление категориями
POST /admin/categories/store  Создать категорию
POST /admin/categories/update Обновить категорию
POST /admin/categories/delete Удалить категорию

GET  /admin/users            Список пользователей
GET  /admin/users/view       Профиль пользователя

GET  /admin/ads              Управление объявлениями
POST /admin/ads/store        Создать объявление
POST /admin/ads/update       Обновить объявление
POST /admin/ads/delete       Удалить объявление
```

## 📦 Установка

### Требования
- PHP 8.1+
- MySQL 5.7+ или MariaDB 10.2+
- Apache с mod_rewrite
- (опционально) Composer

### Пошагово

```bash
# 1. Копируем .env
cp .env.example .env

# 2. Редактируем параметры БД
nano .env
# DB_HOST=localhost
# DB_NAME=giga_shop
# DB_USER=root
# DB_PASS=

# 3. Создаем БД и импортируем схему
mysql -u root -p < sql/schema.sql

# 4. Настраиваем Apache
# DocumentRoot должен указывать на /public
# AllowOverride All (для .htaccess)

# 5. Даем права
chmod 755 public/uploads
chmod 755 public/images

# 6. Заходим на http://localhost/
```

### Первый вход в админку

По умолчанию в БД есть админ:
- **Email**: admin@gigashop.local
- **Пароль**: demo@123 (в реальности измените!)

Сгенерируйте новый пароль:
```php
php -r "echo password_hash('YourPassword123', PASSWORD_BCRYPT);"
```

UPDATE admins SET password='...' WHERE id=1;

## 🎨 Frontend

Дизайн вдохновлен структурой redheadsh.com:

- 🎨 Темная шапка с логотипом, поиском, меню юзера
- 🎨 Левая сайдбар: категории (дерево), реклама
- 🎨 Центр: сетка товаров (responsive grid)
- 🎨 Правая сайдбар: реклама/популярное
- 🎨 Мобильная адаптация (1 колонка на мобилах)
- 🎨 Иконка корзины с счетчиком в шапке
- 🎨 Кнопка лайка (❤️) на каждой карточке

### CSS Features
- CSS переменные (colors, spacing, shadows)
- Flexbox + Grid
- Mobile-first подход
- Smooth transitions
- Hover эффекты

## 🔄 AJAX Функционал

```javascript
// Добавить в корзину
CartManager.addToCart(productId, quantity);

// Лайкнуть товар
FavoriteManager.toggle(productId);

// Удалить из корзины
CartManager.removeFromCart(cartItemId);

// Обновить количество
CartManager.updateQuantity(cartItemId, quantity);

// Уведомления
CartManager.showNotification(message, type);
```

## 🔧 Ключевые компоненты

### Database Connection (Singleton)
```php
use Helpers\Database;

$db = Database::getInstance()->getConnection();
$stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
```

### Security Helpers
```php
use Helpers\Security;

// Хеширование
$hash = Security::hashPassword($password);

// Проверка пароля
if (Security::verifyPassword($password, $hash)) { }

// Валидация
Security::validateEmail($email);
Security::validatePasswordStrength($password);

// CSRF
$token = Security::generateToken();
Security::verifyToken($_POST['csrf_token']);
```

### Base Model (ORM-like)
```php
class Product extends BaseModel {
    protected string $table = 'products';
    
    public function getByCategory($catId) {
        return $this->where('category_id', $catId);
    }
}

// Использование
$product = $productModel->find($id);
$products = $productModel->all(limit: 12);
$created = $productModel->create(['name' => 'Товар', ...]);
$productModel->update($id, ['price' => 999]);
$productModel->delete($id);
```

## 📊 Производительность

✅ Подготовленные SQL запросы (no string concatenation)
✅ Индексы на часто используемые поля
✅ JOIN вместо N+1 queries
✅ Кеширование сессий
✅ Минимизированный CSS (без фреймворков)
✅ Vanilla JS (без jQuery/React)

## 🧪 Тестирование (примеры)

```bash
# Регистрация
curl -X POST http://localhost/auth/register \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "name=Test&email=test@test.com&password=Test123&password_confirm=Test123&csrf_token=..."

# Добавить в корзину
curl -X POST http://localhost/api/cart/add \
  -H "Content-Type: application/json" \
  -d '{"product_id":1,"quantity":2}'

# Лайкнуть товар
curl -X POST http://localhost/api/favorite/toggle \
  -H "Content-Type: application/json" \
  -d '{"product_id":1}'
```

## 📄 Лицензия

MIT License - свободное использование и модификация

---

**Разработано как полнофункциональный production-ready e-commerce проект.**

Готово к развертыванию на live сервере! 🚀
