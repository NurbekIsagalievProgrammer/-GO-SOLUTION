-- SQL дамп базы данных для Library API (MySQL)
-- Примечание: Проект использует миграции Yii2, поэтому этот файл предоставлен для справки
-- Для создания базы данных выполните: php yii migrate
-- 
-- Для импорта этого дампа выполните:
-- mysql -u root -p library < database.sql

-- Создание базы данных
CREATE DATABASE IF NOT EXISTS `library` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `library`;

-- Таблица пользователей
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `auth_key` VARCHAR(32) NOT NULL,
  `created_at` INT(11) NOT NULL,
  `updated_at` INT(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  KEY `idx-users-username` (`username`),
  KEY `idx-users-email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Таблица книг
CREATE TABLE IF NOT EXISTS `books` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `author` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `created_at` INT(11) NOT NULL,
  `updated_at` INT(11) NOT NULL,
  `created_by` INT(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx-books-created_by` (`created_by`),
  CONSTRAINT `fk-books-created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Пример данных (опционально, можно закомментировать)
-- Пароль для всех тестовых пользователей: password123
-- INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `auth_key`, `created_at`, `updated_at`) VALUES
-- (1, 'testuser', 'test@example.com', '$2y$13$example_hash_here', 'example_auth_key', UNIX_TIMESTAMP(), UNIX_TIMESTAMP());

-- INSERT INTO `books` (`id`, `title`, `author`, `description`, `created_at`, `updated_at`, `created_by`) VALUES
-- (1, 'Война и мир', 'Лев Толстой', 'Роман-эпопея о русском обществе эпохи войн против Наполеона', UNIX_TIMESTAMP(), UNIX_TIMESTAMP(), 1);

