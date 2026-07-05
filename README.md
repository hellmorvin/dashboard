# Smart Dashboard

PHP Dashboard с авторизацией, управлением пользователями и статистикой.

## Требования

- PHP 7.0+ (или PHP 7.4+)
- MySQL / MariaDB
- OpenServer (или любой другой локальный сервер)
- Расширение PHP: `pdo_mysql`, `openssl`

## Установка для OpenServer

### 1. Настройка OpenServer

1. Создайте виртуальный хост, например `dashboard.local`
2. Поместите файлы проекта в корень сайта
3. Убедитесь, что `.htaccess` находится в корне проекта

### 2. Настройка базы данных

1. Откройте phpMyAdmin в OpenServer
2. Создайте базу данных `dashboard`
3. Импортируйте файл `database/setup.sql`

ИЛИ через консоль:
```bash
mysql -u root -p dashboard < database/setup.sql
```

### 3. Настройка подключения к БД

Откройте `config/database.php` и проверьте параметры:
```php
'host'     => '127.0.0.1',
'database' => 'dashboard',
'username' => 'root',
'password' => '',  // ваш пароль от MySQL
```

### 4. Настройка URL

Откройте `config/app.php` и укажите ваш URL:
```php
'url' => 'http://dashboard.local',
```

## Вход в систему

По умолчанию создан администратор:
- **Email:** admin@dashboard.local
- **Пароль:** admin123

## Структура

```
├── index.php          # Главный файл (маршрутизатор)
├── .htaccess          # Правила переписывания URL
├── config/            # Конфигурация
│   ├── app.php
│   └── database.php
├── app/
│   ├── Core/          # Ядро (Router, DB, Session, etc.)
│   ├── Controllers/   # Контроллеры
│   └── Models/        # Модели
├── views/             # Представления (HTML)
│   ├── layouts/
│   ├── auth/
│   ├── dashboard/
│   ├── users/
│   └── settings/
└── assets/            # Статика (CSS, JS, img)
```

## Маршруты

| Метод   | URL                          | Описание              |
|---------|------------------------------|-----------------------|
| GET     | /                            | Редирект на логин    |
| GET     | /auth/login                  | Форма входа           |
| POST    | /auth/login                  | Аутентификация        |
| GET     | /auth/register               | Форма регистрации     |
| POST    | /auth/register               | Создание аккаунта     |
| GET     | /auth/logout                 | Выход                 |
| GET     | /dashboard                   | Главная панель        |
| GET     | /dashboard/api/stats         | API статистики (JSON) |
| GET     | /users                       | Список пользователей  |
| POST    | /users/{id}/role             | Смена роли (JSON)     |
| POST    | /users/{id}/toggle-status    | Блокировка (JSON)     |
| POST    | /users/{id}/delete           | Удаление (JSON)       |
| GET     | /settings/profile            | Настройки профиля     |
| POST    | /settings/profile            | Обновление профиля    |
| POST    | /settings/password         | Смена пароля          |

## Безопасность

- CSRF-защита для всех форм
- Хэширование паролей (bcrypt)
- Prepared statements (PDO)
- Rate limiting для входа
- Валидация email и пароля
- HTTP security headers
