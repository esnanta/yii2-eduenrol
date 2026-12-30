<?php

namespace tests\common\fixtures;

use yii\test\ActiveFixture;


class RbacAuthItemChildFixture extends ActiveFixture
{
    public $tableName = '{{%rbac_auth_item_child}}';
    public $dataFile = __DIR__ . '/data/rbac_auth_item_child.php';
    public $depends = [
        RbacAuthItemFixture::class,
    ];
}
