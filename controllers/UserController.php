<?php

declare(strict_types=1);

namespace app\controllers;


use app\models\LoginForm;
use app\models\RegisterForm;
use Yii;
use yii\base\Exception;
use yii\filters\auth\HttpBearerAuth;
use yii\web\Controller;
use yii\web\Response;

class UserController extends Controller
{
    public $enableCsrfValidation = false;

    public function behaviors(): array
    {
        // 💡 actionLogout ကိုပါ Token စစ်မည့် စာရင်းထဲ ထည့်သွင်းလိုက်ပါ
        $behaviors['authenticator'] = [
            'class' => HttpBearerAuth::class,
            'only' => ['logout'], // register နဲ့ login ကိုတော့ မစစ်ဘဲ logout ကိုပဲ စစ်မည်
        ];

        return $behaviors;
    }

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

    public function actionLogout()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $user = Yii::$app->user->identity;
        if ($user) {
            $user->access_token = null;
            $user->save(false);
            Yii::$app->response->statusCode = 200;
            return [
                'status' => 'success',
                'message' => 'Logged out successfully. Token has been revoked.',
            ];
        }
        Yii::$app->response->statusCode = 400;
        return [
            'status' => 'error',
            'message' => 'Failed to log out.',
        ];
    }
}
