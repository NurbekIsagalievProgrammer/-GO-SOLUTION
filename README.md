# Library REST API

RESTful API для управления библиотекой книг на Yii2 с JWT авторизацией.

## Требования

- PHP >= 7.4
- Composer
- MySQL (с расширением pdo_mysql)

## Установка

1. Клонируйте репозиторий или распакуйте архив

2. Установите зависимости через Composer:
```bash
composer install
```

3. Настройте права доступа:
```bash
chmod -R 777 runtime
chmod -R 777 web/assets
```

4. Выполните миграции для создания таблиц:
```bash
php yii migrate
```

## Конфигурация

### База данных

Проект настроен на использование MySQL. Параметры подключения в `config/db.php`:

```php
return [
    'class' => 'yii\db\Connection',
    'dsn' => 'mysql:host=localhost;dbname=library',
    'username' => 'root',
    'password' => 'Nurbek@123!',
    'charset' => 'utf8',
];
```

**Важно:** Перед выполнением миграций убедитесь, что база данных `library` создана в MySQL. Вы можете создать её через phpMyAdmin или выполнить:

```sql
CREATE DATABASE library CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### JWT Secret Key

В продакшене обязательно измените секретный ключ в `config/web.php`:

```php
'jwt' => [
    'class' => 'sizeg\jwt\Jwt',
    'key' => 'your-very-secure-secret-key-here',
    // ...
],
```

## Запуск

### Встроенный сервер PHP

```bash
php -S localhost:8000 -t web
```

API будет доступно по адресу: `http://localhost:8000`

### Apache/Nginx

Настройте веб-сервер так, чтобы корневая директория указывала на папку `web/`.

## API Endpoints

### Пользователи

#### Регистрация нового пользователя
```
POST /users
Content-Type: application/json

{
    "username": "testuser",
    "email": "test@example.com",
    "password": "password123"
}
```

#### Авторизация (получение JWT токена)
```
POST /auth/login
Content-Type: application/json

{
    "username": "testuser",
    "password": "password123"
}

Response:
{
    "token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
    "user": {
        "id": 1,
        "username": "testuser",
        "email": "test@example.com"
    }
}
```

#### Просмотр профиля
```
GET /users/{id}
Authorization: Bearer {token}
```

### Книги

#### Список всех книг (с пагинацией)
```
GET /books?page=1&per-page=10
```

#### Получить информацию о книге
```
GET /books/{id}
```

#### Добавить книгу (требуется авторизация)
```
POST /books
Authorization: Bearer {token}
Content-Type: application/json

{
    "title": "Название книги",
    "author": "Автор книги",
    "description": "Описание книги"
}
```

#### Обновить данные книги (требуется авторизация, только создатель)
```
PUT /books/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
    "title": "Новое название",
    "author": "Новый автор",
    "description": "Новое описание"
}
```

#### Удалить книгу (требуется авторизация, только создатель)
```
DELETE /books/{id}
Authorization: Bearer {token}
```

## Примеры запросов (cURL)

#### 1. Регистрация нового пользователя
```bash
curl -X POST http://localhost:8000/users \
  -H "Content-Type: application/json" \
  -d '{"username":"testuser","email":"test@example.com","password":"password123"}'
```

**Ответ (успех):**
```json
{
  "id": 1,
  "username": "testuser",
  "email": "test@example.com",
  "created_at": 1704067200,
  "updated_at": 1704067200
}
```

#### 2. Авторизация (получение JWT токена)
```bash
curl -X POST http://localhost:8000/auth/login \
  -H "Content-Type: application/json" \
  -d '{"username":"testuser","password":"password123"}'
```

**Ответ (успех):**
```json
{
  "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
  "user": {
    "id": 1,
    "username": "testuser",
    "email": "test@example.com"
  }
}
```

**Важно:** Сохраните полученный токен для следующих запросов!

#### 3. Просмотр профиля (требуется авторизация)
```bash
curl -X GET http://localhost:8000/users/1 \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

#### 4. Получение списка всех книг (с пагинацией)
```bash
curl -X GET "http://localhost:8000/books?page=1&per-page=10"
```

#### 5. Получить информацию о книге
```bash
curl -X GET http://localhost:8000/books/1
```

#### 6. Добавление книги (требуется авторизация)
```bash
curl -X POST http://localhost:8000/books \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{"title":"Война и мир","author":"Лев Толстой","description":"Роман-эпопея о русском обществе эпохи войн против Наполеона"}'
```

#### 7. Обновление данных книги (требуется авторизация, только создатель)
```bash
curl -X PUT http://localhost:8000/books/1 \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{"title":"Война и мир (обновлено)","author":"Лев Николаевич Толстой","description":"Обновленное описание"}'
```

#### 8. Удаление книги (требуется авторизация, только создатель)
```bash
curl -X DELETE http://localhost:8000/books/1 \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

## Тестирование

### Запуск Unit-тестов

```bash
vendor/bin/phpunit
```

Или с подробным выводом:
```bash
vendor/bin/phpunit --verbose
```

## Docker

Для быстрого запуска можно использовать Docker.

### Запуск через Docker Compose

```bash
docker-compose up -d
```

Это автоматически:
- Создаст контейнер MySQL с базой данных `library`
- Соберет и запустит веб-сервер с PHP 8.4
- Установит зависимости через Composer
- Выполнит миграции базы данных

API будет доступно по адресу: `http://localhost:8000`

### Остановка контейнеров

```bash
docker-compose down
```

### Просмотр логов

```bash
docker-compose logs -f web
docker-compose logs -f db
```

### Импорт SQL дампа (опционально)

Если нужно импортировать готовый дамп базы данных:

```bash
docker-compose exec db mysql -u root -pNurbek@123! library < database.sql
```

## Структура проекта

```
.
├── app/
│   ├── controllers/     # Контроллеры API
│   └── models/          # Модели данных
├── config/              # Конфигурационные файлы
├── migrations/          # Миграции базы данных
├── runtime/             # Временные файлы
├── web/                 # Веб-корень
└── vendor/              # Зависимости Composer
```

## Лицензия

MIT

