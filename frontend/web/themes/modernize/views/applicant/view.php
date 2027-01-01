<?php

/** @var yii\web\View $this */

echo $this->render('../applicant/update', [
    'model' => $model,
    'title' => $title,
    'fields' => $fields,
    'editable' => $editable,
]);
