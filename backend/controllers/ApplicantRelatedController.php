<?php

namespace backend\controllers;

use common\base\BaseActiveRecord;
use common\base\BaseController;
use common\models\project\Applicant;
use Yii;
use yii\web\BadRequestHttpException;
use yii\web\ConflictHttpException;
use yii\web\NotFoundHttpException;

abstract class ApplicantRelatedController extends BaseController
{
    public Applicant $parentApplicant;

    public function runAction($id, $params = [])
    {
        if ($this->isEditingAction($id) && Yii::$app->request->isPost) {
            return Applicant::getDb()->transaction(fn () => parent::runAction($id, $params));
        }

        return parent::runAction($id, $params);
    }

    private function isEditingAction(string $id): bool
    {
        return in_array($id, ['create', 'update', 'delete'], true);
    }

    public function beforeAction($action): bool
    {
        if (!parent::beforeAction($action)) {
            return false;
        }

        $operation = match ($action->id) {
            'file' => 'view',
            'review' => 'update',
            default => $action->id,
        };
        $this->checkAccess($this->permissionPrefix() . '.' . $operation);
        $this->checkAccess('applicant.view');
        $id = filter_var(Yii::$app->request->get('applicantId'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $parent = null;
        if ($id !== false) {
            $parent = $this->isEditingAction($action->id) && Yii::$app->request->isPost
                ? Applicant::findBySql(
                    'SELECT * FROM {{%applicant}} WHERE [[id]] = :id AND [[is_deleted]] = 0 FOR UPDATE',
                    [':id' => $id]
                )->one()
                : Applicant::findOne($id);
        }
        if ($parent === null) {
            throw new NotFoundHttpException();
        }

        $this->checkAccess('applicant.view', $parent);
        if ($this->isEditingAction($action->id) && !$parent->isEditable()) {
            throw new ConflictHttpException(Yii::t('backend', 'Only open applicants with pending approval can be edited.'));
        }
        $this->parentApplicant = $parent;
        return true;
    }

    abstract protected function permissionPrefix(): string;

    protected function loadChild(BaseActiveRecord $model): bool
    {
        $post = Yii::$app->request->post();
        $input = $post[$model->formName()] ?? [];
        if (!is_array($input)) {
            throw new BadRequestHttpException();
        }

        $context = [
            'applicant_id' => $this->parentApplicant->id,
            'office_id' => $this->parentApplicant->office_id,
            'admission_period_id' => $this->parentApplicant->admission_period_id,
        ];
        foreach ($context as $attribute => $expected) {
            if (array_key_exists($attribute, $input)
                && ((!is_scalar($input[$attribute]) && $input[$attribute] !== null)
                    || (string) $input[$attribute] !== (string) $expected)) {
                throw new BadRequestHttpException();
            }
            unset($post[$model->formName()][$attribute]);
            $model->setAttribute($attribute, $expected);
        }

        return $model->load($post);
    }
}
