<?php

namespace models\backend\processor;

use entity\Request;
use Yii;
use yii\base\Model;
use yii\db\Exception;

class ProcessRequestsModel extends Model
{
    public function processRequests($delay): bool
    {
        $transaction = Yii::$app->db->beginTransaction();

        try {
            Yii::$app->db->createCommand('LOCK TABLE {{%requests}} IN SHARE ROW EXCLUSIVE MODE')->execute();

            $requests = Request::find()
                ->where(['status' => Request::STATUS_NEW])
                ->orderBy(['id' => SORT_ASC])
                ->all();

            $transaction->commit();

            if (empty($requests)) {
                return true;
            }

            foreach ($requests as $request) {
                $this->processSingleRequest($request, $delay);
            }

            return true;

        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error("Processor error: " . $e->getMessage());
            return false;
        }
    }

    private function processSingleRequest(Request $request, $delay): void
    {
        sleep($delay);

        $hasApproved = Request::find()
            ->where(['user_id' => $request->user_id, 'status' => Request::STATUS_APPROVED])
            ->andWhere(['!=', 'id', $request->id])
            ->exists();

        if ($hasApproved) {
            $request->updateStatus(Request::STATUS_DECLINED);
            Yii::info("Request {$request->id} rejected - user already has approved request");
            return;
        }

        $random = mt_rand(1, 100);
        if ($random <= 10) {
            $request->updateStatus(Request::STATUS_APPROVED);
            Yii::info("Request {$request->id} approved (random: {$random})");
        } else {
            $request->updateStatus(Request::STATUS_DECLINED);
            Yii::info("Request {$request->id} rejected (random: {$random})");
        }
    }
}