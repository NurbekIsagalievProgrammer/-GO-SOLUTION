# Быстрый старт

## Установка и запуск за 5 минут

### 1. Установка зависимостей
```bash
composer install
```

### 2. Настройка прав доступа
```bash
chmod -R 777 runtime web/assets
```

### 3. Создание базы данных
Создайте базу данных `library` в MySQL через phpMyAdmin или выполните:
```sql
CREATE DATABASE library CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 4. Выполнение миграций
```bash
php yii migrate
```

### 5. Запуск сервера
```bash
php -S localhost:8000 -t web
```

### 6. Тестирование API

#### Регистрация пользователя
```bash
curl -X POST http://localhost:8000/users \
  -H "Content-Type: application/json" \
  -d '{"username":"testuser","email":"test@example.com","password":"password123"}'
```

#### Авторизация
```bash
curl -X POST http://localhost:8000/auth/login \
  -H "Content-Type: application/json" \
  -d '{"username":"testuser","password":"password123"}'
```

Скопируйте полученный токен из ответа.

#### Получение списка книг
```bash
curl -X GET http://localhost:8000/books
```

#### Добавление книги
```bash
curl -X POST http://localhost:8000/books \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{"title":"Война и мир","author":"Лев Толстой","description":"Роман-эпопея"}'
```

## Docker запуск

```bash
docker-compose up -d
```

API будет доступно по адресу: http://localhost:8000

