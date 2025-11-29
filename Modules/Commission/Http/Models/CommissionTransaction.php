<?php

namespace Modules\Commission\Http\Models;

use App\Models\Model;
use Validator;

class CommissionTransaction extends Model
{
    protected $table = 'commission_transactions';
    protected $fillable = ['is_active', 'amount'];

    /**
     * commission store or update validation
     *
     * @param $data
     * @return mixed
     */
    protected static function storeOrUpdateValidation($data = [])
    {
        $validator = Validator::make($data, [
            'amount' => 'required|numeric',
            'is_commission_transaction_active' => 'sometimes|in:on',
        ]);
        return $validator;
    }

    /**
     * Store or Update
     * @param  array $data
     * @return boolean
     */
    public function storeOrUpdate($data = [])
    {
        if (parent::updateOrInsert(['id' => 1], $data)) {
            self::forgetCache();
            return true;
        }

        return false;
    }

}
