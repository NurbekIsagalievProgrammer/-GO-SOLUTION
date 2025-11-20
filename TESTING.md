# Инструкция по тестированию

## Unit-тесты (PHPUnit)

### Установка зависимостей для тестирования

```bash
composer install
```

### Запуск всех тестов

```bash
vendor/bin/phpunit
```

### Запуск конкретного теста

```bash
vendor/bin/phpunit tests/unit/models/UserTest.php
vendor/bin/phpunit tests/unit/models/BookTest.php
```

### Запуск с подробным выводом

```bash
vendor/bin/phpunit --verbose
```

### Запуск с покрытием кода

```bash
vendor/bin/phpunit --coverage-html coverage
```

Результаты покрытия будут в директории `coverage/`.

## Что тестируется

### UserTest
- Валидация полей пользователя
- Валидация email
- Валидация длины пароля

### BookTest
- Валидация обязательных полей
- Проверка требований к полям title и author

## Примечания

Тесты используют основную базу данных `library` (настроена в `config/test_db.php`).
Убедитесь, что база данных `library` создана и миграции выполнены перед запуском тестов.

Если хотите использовать отдельную тестовую базу данных, создайте её:
```sql
CREATE DATABASE library_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

И обновите `config/test_db.php`:
```php
'dsn' => 'mysql:host=localhost;dbname=library_test',
```

