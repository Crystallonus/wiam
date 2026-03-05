<?php

namespace models\backend\request;

use entity\Request;
use yii\base\Model;

class CreateRequestModel extends Model
{
    public int $user_id;
    public int $amount;
    public int $term;

    public function rules()
    {
        return [
            [['user_id', 'amount', 'term'], 'required'],
            [['user_id', 'amount', 'term'], 'integer'],
            [['amount'], 'compare', 'compareValue' => 0, 'operator' => '>', 'message' => 'Amount must be greater than 0'],
            [['term'], 'compare', 'compareValue' => 0, 'operator' => '>', 'message' => 'Term must be greater than 0'],
            ['user_id', 'validateUserApprovedRequests'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'user_id' => 'User ID',
            'amount' => 'Amount',
            'term' => 'Term (days)',
        ];
    }

    public function validateUserApprovedRequests($attribute, $params): void
    {
        if (Request::userHasApprovedRequest($this->user_id)) {
            $this->addError($attribute, 'User already has an approved request');
        }
    }

    public function process(array $data): array
    {
        if (!$this->load($data, '') || !$this->validate()) {
            return [
                'result' => false,
            ];
        }

        return Request::createRequest($this->user_id, $this->amount, $this->term);
    }
}