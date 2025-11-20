<?php

namespace app\components;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Yii;
use yii\filters\auth\AuthMethod;

class JwtAuth extends AuthMethod
{
    public $header = 'Authorization';
    public $pattern = '/^Bearer\s+(.*?)$/';
    public $realm = 'api';

    /**
     * {@inheritdoc}
     */
    public function authenticate($user, $request, $response)
    {
        $authHeader = $request->getHeaders()->get($this->header);
        
        if ($authHeader !== null && preg_match($this->pattern, $authHeader, $matches)) {
            $token = $matches[1];
            
            try {
                $secretKey = Yii::$app->params['jwtSecretKey'] ?? 'your-secret-key-change-this-in-production';
                $decoded = JWT::decode($token, new Key($secretKey, 'HS256'));
                
                if (isset($decoded->uid)) {
                    $identity = $user->loginByAccessToken($token, get_class($this));
                    if ($identity !== null) {
                        return $identity;
                    }
                }
            } catch (\Exception $e) {
                Yii::error('JWT decode error: ' . $e->getMessage());
            }
        }

        return null;
    }

    /**
     * {@inheritdoc}
     */
    public function challenge($response)
    {
        $response->getHeaders()->set('WWW-Authenticate', "Bearer realm=\"{$this->realm}\"");
    }
}

