<?php

namespace app\controllers\backend;

use models\backend\processor\ProcessRequestsModel;
use Yii;
use yii\web\Controller;

class ProcessorController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => \yii\filters\VerbFilter::class,
                'actions' => [
                    'index' => ['get'],
                ],
            ],
        ];
    }

    public function actionIndex(): \yii\web\Response
    {
        $delay = (int) Yii::$app->request->get('delay', 5);

        if ($delay < 0 || $delay > 60) {
            Yii::$app->response->statusCode = 400;
            return $this->asJson([
                'result' => false,
            ]);
        }

        $processor = new ProcessRequestsModel();
        $result = $processor->processRequests($delay);

        if ($result) {
            return $this->asJson([
                'result' => true
            ]);
        } else {
            Yii::$app->response->statusCode = 500;
            return $this->asJson([
                'result' => false,
            ]);
        }
    }
}