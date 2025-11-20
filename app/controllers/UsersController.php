<?php

namespace app\controllers;

use Yii;
use app\models\User;
use yii\rest\ActiveController;
use yii\web\ServerHttpException;
use app\components\JwtAuth;
use Firebase\JWT\JWT;

class UsersController extends ActiveController
{
    public $modelClass = 'app\models\User';

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        
        // Удаляем аутентификацию для регистрации и логина
        $behaviors['authenticator'] = [
            'class' => JwtAuth::class,
            'except' => ['create', 'login', 'options'],
        ];

        return $behaviors;
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        $actions = parent::actions();
        unset($actions['create'], $actions['update'], $actions['delete'], $actions['index']);
        return $actions;
    }

    /**
     * Регистрация нового пользователя
     */
    public function actionCreate()
    {
        $model = new User();
        $model->scenario = 'register';

        $model->load(Yii::$app->request->post(), '');

        if ($model->validate() && $model->save()) {
            Yii::$app->response->statusCode = 201;
            return $model;
        }

        Yii::$app->response->statusCode = 422;
        return $model->errors;
    }

    /**
     * Авторизация пользователя
     */
    public function actionLogin()
    {
        $username = Yii::$app->request->post('username');
        $password = Yii::$app->request->post('password');

        if (empty($username) || empty($password)) {
            Yii::$app->response->statusCode = 422;
            return [
                'error' => 'Необходимо указать username и password'
            ];
        }

        $user = User::findByUsername($username);

        if (!$user || !$user->validatePassword($password)) {
            Yii::$app->response->statusCode = 401;
            return [
                'error' => 'Неверный логин или пароль'
            ];
        }

        $secretKey = Yii::$app->params['jwtSecretKey'];
        $issuedAt = time();
        $expire = $issuedAt + Yii::$app->params['jwtExpire'];
        
        $payload = [
            'iss' => Yii::$app->params['jwtIssuer'],
            'aud' => Yii::$app->params['jwtAudience'],
            'iat' => $issuedAt,
            'exp' => $expire,
            'uid' => $user->id,
        ];

        $token = JWT::encode($payload, $secretKey, 'HS256');

        return [
            'token' => $token,
            'user' => $user,
        ];
    }
}

