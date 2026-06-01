<?php

declare(strict_types=1);

namespace app\controllers;


use app\models\Post;
use Yii;
use yii\base\Exception;
use yii\filters\auth\HttpBearerAuth;
use yii\web\Controller;
use yii\web\Response;

class PostController extends Controller
{
    public $enableCsrfValidation = false;

    /**
     * @throws Exception
     */

    public function behaviors(): array
    {
        $behaviors = parent::behaviors();

        // posts/create ကို ခေါ်လျှင် သေချာပေါက် Bearer Token ပါမှ ခွင့်ပြုမည်
        $behaviors['authenticator'] = [
            'class' => HttpBearerAuth::class,
            'only' => ['create'],
        ];

        return $behaviors;
    }

    public function actionCreate(): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $model = new Post();
        $model->attributes = Yii::$app->request->post();
        $model->user_id = Yii::$app->user->id;
        $model->created_at = time();
        $model->updated_at = time();

        if ($model->save()) {
            Yii::$app->response->statusCode = 201; // 201 Created
            return [
                'status' => 'success',
                'message' => 'Post created successfully.',
                'data' => [
                    'id' => $model->id,
                    'category_id' => $model->category_id,
                    'user_id' => $model->user_id,
                    'title' => $model->title,
                    'content' => $model->content,
                    'status' => $model->status, // Default 'pending' အလိုအလျောက် ဝင်ပါမည်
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
}
