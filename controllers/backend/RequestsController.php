<?php

namespace app\controllers\backend;

use models\backend\request\CreateRequestModel;
use Yii;
use yii\base\InvalidConfigException;
use yii\filters\VerbFilter;
use yii\web\Controller;

final class RequestsController extends Controller
{
    public $enableCsrfValidation = false;

    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'create-request' => ['post']
                ]
            ]
        ];
    }

    /**
     * @throws InvalidConfigException
     */
    public function actionCreateRequest()
    {
        $model = new \models\backend\request\CreateRequestModel();

        $data = Yii::$app->request->getRawBody();
        $result = $model->process(json_decode($data, true));

        if ($result['result']) {
            Yii::$app->response->statusCode = 201;
            return $this->asJson([
                'result' => true,
                'id' => $result['id']
            ]);
        } else {
            Yii::$app->response->statusCode = 400;
            return $this->asJson([
                'result' => false
            ]);
        }
    }
}