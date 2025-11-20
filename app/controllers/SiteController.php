<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;

class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
        ];
    }

    /**
     * Главная страница API
     */
    public function actionIndex()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        return [
            'message' => 'Library API',
            'version' => '1.0',
            'endpoints' => [
                'POST /users' => 'Регистрация нового пользователя',
                'POST /auth/login' => 'Авторизация (получение JWT токена)',
                'GET /users/{id}' => 'Просмотр профиля',
                'GET /books' => 'Список всех книг (с пагинацией)',
                'POST /books' => 'Добавить книгу',
                'GET /books/{id}' => 'Получить информацию о книге',
                'PUT /books/{id}' => 'Обновить данные книги',
                'DELETE /books/{id}' => 'Удалить книгу',
            ],
        ];
    }
}

