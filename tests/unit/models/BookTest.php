<?php

namespace tests\unit\models;

use app\models\Book;
use PHPUnit\Framework\TestCase;

class BookTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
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
        $book = new Book();
        
        // Тест: пустые обязательные поля - валидация должна провалиться
        $this->assertFalse($book->validate(['title', 'author']));
        
        // Тест: валидные данные
        $book->title = 'Test Book';
        $book->author = 'Test Author';
        
        // Валидация должна пройти
        $this->assertTrue($book->validate(['title', 'author']));
    }
    
    public function testRequiredFields()
    {
        $book = new Book();
        
        // Без title
        $book->author = 'Test Author';
        $this->assertFalse($book->validate(['title']));
        
        // Без author
        $book->title = 'Test Book';
        $book->author = '';
        $this->assertFalse($book->validate(['author']));
        
        // Оба поля заполнены
        $book->author = 'Test Author';
        $this->assertTrue($book->validate(['title', 'author']));
    }
    
    public function testDescriptionIsOptional()
    {
        $book = new Book();
        $book->title = 'Test Book';
        $book->author = 'Test Author';
        $book->description = null;
        
        // Описание необязательно, валидация должна пройти
        $this->assertTrue($book->validate(['title', 'author', 'description']));
    }
}

