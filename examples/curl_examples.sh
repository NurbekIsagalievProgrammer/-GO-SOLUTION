#!/bin/bash

# Примеры запросов к Library API через cURL
# Замените YOUR_TOKEN_HERE на реальный токен после авторизации

BASE_URL="http://localhost:8000"

echo "=== 1. Регистрация нового пользователя ==="
curl -X POST ${BASE_URL}/users \
  -H "Content-Type: application/json" \
  -d '{"username":"testuser","email":"test@example.com","password":"password123"}'

echo -e "\n\n=== 2. Авторизация (получение JWT токена) ==="
TOKEN=$(curl -s -X POST ${BASE_URL}/auth/login \
  -H "Content-Type: application/json" \
  -d '{"username":"testuser","password":"password123"}' | grep -o '"token":"[^"]*' | cut -d'"' -f4)

echo "Токен получен: ${TOKEN:0:50}..."
echo "Сохраните этот токен для следующих запросов!"

echo -e "\n\n=== 3. Просмотр профиля ==="
curl -X GET ${BASE_URL}/users/1 \
  -H "Authorization: Bearer ${TOKEN}"

echo -e "\n\n=== 4. Получение списка всех книг ==="
curl -X GET "${BASE_URL}/books?page=1&per-page=10"

echo -e "\n\n=== 5. Получить информацию о книге ==="
curl -X GET ${BASE_URL}/books/1

echo -e "\n\n=== 6. Добавление книги ==="
curl -X POST ${BASE_URL}/books \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer ${TOKEN}" \
  -d '{"title":"Война и мир","author":"Лев Толстой","description":"Роман-эпопея о русском обществе эпохи войн против Наполеона"}'

echo -e "\n\n=== 7. Обновление данных книги ==="
curl -X PUT ${BASE_URL}/books/1 \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer ${TOKEN}" \
  -d '{"title":"Война и мир (обновлено)","author":"Лев Николаевич Толстой","description":"Обновленное описание"}'

echo -e "\n\n=== 8. Удаление книги ==="
curl -X DELETE ${BASE_URL}/books/1 \
  -H "Authorization: Bearer ${TOKEN}"

echo -e "\n\nГотово!"

