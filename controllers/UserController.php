<?php

declare(strict_types=1);

namespace app\controllers;


use app\models\LoginForm;
use app\models\RegisterForm;
use Yii;
use yii\base\Exception;
use yii\web\Controller;
use yii\web\Response;

class UserController extends Controller
{
    public $enableCsrfValidation = false;

    /**
     * @throws Exception
     */
    public function actionRegister()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $model = new RegisterForm();
        $model->attributes = Yii::$app->request->post();

        if ($user = $model->register()) {
            return [
                'status' => 'success',
                'message' => 'User registered successfully.',
                'data' => [
                    'id' => $user->id,
                    'username' => $user->username,
                    'access_token' => $user->access_token,
                ],
            ];
        }
        // Validation Error ရှိပါက Error Message များကို JSON အနေဖြင့် ပြန်ပေးခြင်း
        Yii::$app->response->statusCode = 422; // Unprocessable Entity
        return [
            'status' => 'error',
            'errors' => $model->getErrors(),
        ];

    }

    public function actionLogin()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $model = new LoginForm();
        $model->attributes = Yii::$app->request->post();
        $user = $model->login();
        if ($user != null) {
            return [
                'status' => 'success',
                'message' => 'User login successfully.',
                'data' => [
                    'id' => $user->id,
                    'username' => $user->username,
                    'access_token' => $user->access_token,
                ],
            ];
        }
        Yii::$app->response->statusCode = 422; // Unprocessable Entity
        return [
            'status' => 'error',
            'errors' => $model->getErrors(),
        ];
    }
}
