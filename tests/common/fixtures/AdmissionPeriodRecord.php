<?php

declare(strict_types=1);

namespace tests\common\fixtures;

use common\base\BaseActiveRecord;

final class AdmissionPeriodRecord extends BaseActiveRecord
{
    public static function tableName(): string
    {
        return '{{%admission_period}}';
    }

    public function rules(): array
    {
        return [[['title', 'verlock'], 'safe']];
    }
}
