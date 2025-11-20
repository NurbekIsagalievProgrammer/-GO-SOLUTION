<?php

namespace tests\unit\models;

use app\models\User;
use PHPUnit\Framework\TestCase;

class UserTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // Настройка тестового окружения
        if (!defined('YII_ENV')) {
            define('YII_ENV', 'test');
        }
        if (!defined('YII_DEBUG')) {
            define('YII_DEBUG', true);
        }
        
        // Загружаем Yii только если еще не загружен
        if (!class_exists('Yii', false)) {
            require __DIR__ . '/../../vendor/autoload.php';
            require __DIR__ . '/../../vendor/yiisoft/yii2/Yii.php';
            $config = require __DIR__ . '/../../config/test.php';
            new \yii\console\Application($config);
        }
    }

    public function testValidation()
    {
        $user = new User();
        $user->scenario = 'register';
        
        // Тест: пустые поля - валидация должна провалиться
        $this->assertFalse($user->validate());
        
        // Тест: валидные данные с уникальными значениями
        $uniqueId = time() . rand(1000, 9999);
        $user->username = 'testuser' . $uniqueId;
        $user->email = 'test' . $uniqueId . '@example.com';
        $user->password = 'password123';
        
        // Валидация должна пройти
        $this->assertTrue($user->validate(['username', 'email', 'password']));
    }
    
    public function testEmailValidation()
    {
        $user = new User();
        $user->scenario = 'register';
        $uniqueId = time() . rand(1000, 9999);
        $user->username = 'testuser' . $uniqueId;
        $user->password = 'password123';
        
        // Невалидный email
        $user->email = 'invalid-email';
        $this->assertFalse($user->validate(['email']));
        
        // Валидный email
        $user->email = 'test' . $uniqueId . '@example.com';
        $this->assertTrue($user->validate(['email']));
    }
    
    public function testPasswordLength()
    {
        $user = new User();
        $user->scenario = 'register';
        $uniqueId = time() . rand(1000, 9999);
        $user->username = 'testuser' . $uniqueId;
        $user->email = 'test' . $uniqueId . '@example.com';
        
        // Пароль слишком короткий (меньше 6 символов)
        $user->password = '12345';
        $this->assertFalse($user->validate(['password']));
        
        // Валидный пароль (6+ символов)
        $user->password = 'password123';
        $this->assertTrue($user->validate(['password']));
    }
    
    public function testUsernameLength()
    {
        $user = new User();
        $user->scenario = 'register';
        $uniqueId = time() . rand(1000, 9999);
        $user->email = 'test' . $uniqueId . '@example.com';
        $user->password = 'password123';
        
        // Слишком короткий username (меньше 3 символов)
        $user->username = 'ab';
        $this->assertFalse($user->validate(['username']));
        
        // Валидный username
        $user->username = 'testuser' . $uniqueId;
        $this->assertTrue($user->validate(['username']));
    }
}

