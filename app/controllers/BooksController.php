<?php

namespace app\controllers;

use Yii;
use app\models\Book;
use yii\rest\ActiveController;
use yii\data\ActiveDataProvider;
use app\components\JwtAuth;

class BooksController extends ActiveController
{
    public $modelClass = 'app\models\Book';

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        
        $behaviors['authenticator'] = [
            'class' => JwtAuth::class,
            'except' => ['index', 'view', 'options'],
        ];

        return $behaviors;
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        $actions = parent::actions();
        
        // Настраиваем пагинацию для списка книг
        $actions['index']['prepareDataProvider'] = function ($action) {
            return new ActiveDataProvider([
                'query' => Book::find(),
                'pagination' => [
                    'pageSize' => 10,
                ],
            ]);
        };

        return $actions;
    }

    /**
     * {@inheritdoc}
     */
    public function checkAccess($action, $model = null, $params = [])
    {
        // Проверяем права доступа для обновления и удаления
        if (in_array($action, ['update', 'delete'])) {
            if ($model && $model->created_by !== Yii::$app->user->id) {
                throw new \yii\web\ForbiddenHttpException('У вас нет прав для выполнения этого действия.');
            }
        }
    }
}

