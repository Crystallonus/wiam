<?php

namespace entity;

use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $user_id
 * @property int $amount
 * @property int $term
 * @property string $status
 */
class Request extends ActiveRecord
{
    const STATUS_NEW = 'new';
    const STATUS_APPROVED = 'approved';
    const STATUS_DECLINED = 'declined';

    public static function tableName()
    {
        return '{{%requests}}';
    }

    public function rules()
    {
        return [
            [['user_id', 'amount', 'term'], 'required'],
            [['user_id', 'amount', 'term'], 'integer'],
            [['amount'], 'compare', 'compareValue' => 0, 'operator' => '>', 'message' => 'Amount must be greater than 0'],
            [['term'], 'compare', 'compareValue' => 0, 'operator' => '>', 'message' => 'Term must be greater than 0'],
            ['status', 'string', 'max' => 16],
            ['status', 'default', 'value' => self::STATUS_NEW],
            ['status', 'in', 'range' => [self::STATUS_NEW, self::STATUS_APPROVED, self::STATUS_DECLINED]],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'amount' => 'Loan Amount',
            'term' => 'Loan Term (days)',
            'status' => 'Status',
        ];
    }

    public static function userHasApprovedRequest($userId): bool
    {
        return self::find()
            ->where(['user_id' => $userId, 'status' => self::STATUS_APPROVED])
            ->exists();
    }

    public static function getUserRequests($userId): array
    {
        return self::find()
            ->where(['user_id' => $userId])
            ->orderBy(['id' => SORT_DESC])
            ->all();
    }

    public static function getUserRequest($id, $userId): ?self
    {
        return self::find()
            ->where(['id' => $id, 'user_id' => $userId])
            ->one();
    }

    public function updateStatus($status): bool
    {
        $this->status = $status;
        return $this->save();
    }

    public function approve(): bool
    {
        return $this->updateStatus(self::STATUS_APPROVED);
    }

    public function reject(): bool
    {
        return $this->updateStatus(self::STATUS_DECLINED);
    }

    public function getStatusText(): string
    {
        $statuses = [
            self::STATUS_NEW => 'New',
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_DECLINED => 'Rejected',
        ];
        return $statuses[$this->status] ?? 'Unknown';
    }

    public static function createRequest($userId, $amount, $term): array
    {
        // Проверяем, есть ли одобренные заявки
        if (self::userHasApprovedRequest($userId)) {
            return [
                'result' => false,
            ];
        }

        $request = new self();
        $request->user_id = $userId;
        $request->amount = $amount;
        $request->term = $term;
        $request->status = self::STATUS_NEW;

        if ($request->save()) {
            return [
                'result' => true,
                'id' => $request->id,
            ];
        }

        return [
            'result' => false,
        ];
    }

    public static function getApprovedUserRequests($userId): array
    {
        return self::find()
            ->where(['user_id' => $userId, 'status' => self::STATUS_APPROVED])
            ->orderBy(['id' => SORT_DESC])
            ->all();
    }

    public static function getNewUserRequests($userId): array
    {
        return self::find()
            ->where(['user_id' => $userId, 'status' => self::STATUS_NEW])
            ->orderBy(['id' => SORT_DESC])
            ->all();
    }

    public function calculateMonthlyPayment(): float
    {
        if ($this->term <= 0) {
            return 0;
        }

        $months = ceil($this->term / 30);
        return $months > 0 ? round($this->amount / $months, 2) : 0;
    }

    public function isNew(): bool
    {
        return $this->status === self::STATUS_NEW;
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function isRejected(): bool
    {
        return $this->status === self::STATUS_DECLINED;
    }
}