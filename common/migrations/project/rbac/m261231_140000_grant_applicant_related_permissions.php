<?php

use common\models\User;
use common\rbac\Migration;

class m261231_140000_grant_applicant_related_permissions extends Migration
{
    private const array ACTIONS = ['index', 'view', 'create', 'update', 'delete'];

    public function up(): void
    {
        $administrator = $this->auth->getRole(User::ROLE_ADMINISTRATOR);
        if ($administrator === null) {
            throw new RuntimeException('The Starter Kit administrator role is required.');
        }

        Yii::$app->getDb()->transaction(function () use ($administrator): void {
            foreach ($this->permissionNames() as $name) {
                $permission = $this->auth->createPermission($name);
                if (!$this->auth->add($permission) || !$this->auth->addChild($administrator, $permission)) {
                    throw new RuntimeException("Unable to grant $name to administrator.");
                }
            }
        });
    }

    public function down(): void
    {
        Yii::$app->getDb()->transaction(function (): void {
            foreach ($this->permissionNames() as $name) {
                $permission = $this->auth->getPermission($name);
                if ($permission !== null && !$this->auth->remove($permission)) {
                    throw new RuntimeException("Unable to remove $name.");
                }
            }
        });
    }

    private function permissionNames(): iterable
    {
        foreach (self::ACTIONS as $action) {
            foreach (['applicantAlmamater', 'applicantFamily', 'applicantGrade', 'applicantDocument'] as $resource) {
                yield "$resource.$action";
            }
        }
    }
}
