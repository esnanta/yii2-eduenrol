<?php

namespace tests\common\fixtures;

use yii\test\ActiveFixture;


class RbacAuthRuleFixture extends ActiveFixture
{
    public $tableName = '{{%rbac_auth_rule}}';
    public $dataFile = __DIR__ . '/data/rbac_auth_rule.php';
}
