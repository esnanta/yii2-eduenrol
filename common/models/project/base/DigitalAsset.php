<?php

namespace common\models\project\base;

use common\base\BaseActiveRecord;
use common\models\project\query\DigitalAssetQuery;
use Yii;
use yii\db\ActiveQuery;

/**
 * Generated schema model for {{%digital_asset}}.
 * Do not edit; put custom logic in the extended model.
 *
 * @property int $id
 * @property int|null $is_visible
 * @property int|null $asset_type
 * @property int|null $asset_group
 * @property int|null $digital_asset_category_id
 * @property string|null $title
 * @property string|null $date_issued
 * @property string|null $asset_name
 * @property string|null $asset_url
 * @property int|null $size
 * @property string|null $mime_type
 * @property int|null $view_counter
 * @property int|null $download_counter
 * @property string|null $description
 * @property string $created_at
 * @property string|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int $is_deleted
 * @property string|null $deleted_at
 * @property int|null $deleted_by
 * @property int $verlock
 * @property string $uuid
 * @property \common\models\project\DigitalAssetCategory|null $digitalAssetCategory
 */
class DigitalAsset extends BaseActiveRecord
{
    public static function tableName(): string
    {
        return '{{%digital_asset}}';
    }

    public function rules(): array
    {
        return [
            [['is_visible', 'asset_type', 'asset_group', 'digital_asset_category_id', 'title', 'date_issued', 'asset_name', 'asset_url', 'size', 'mime_type', 'view_counter', 'download_counter', 'description'], 'default', 'value' => null],
            [['is_visible', 'asset_type', 'asset_group', 'digital_asset_category_id', 'size', 'view_counter', 'download_counter'], 'integer'],
            [['date_issued'], 'safe'],
            [['description'], 'string'],
            [['title'], 'string', 'max' => 200],
            [['asset_name', 'mime_type'], 'string', 'max' => 100],
            [['asset_url'], 'string', 'max' => 500],
            [['digital_asset_category_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\DigitalAssetCategory::class, 'targetAttribute' => ['digital_asset_category_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'is_visible' => Yii::t('common', 'Is Visible'),
            'asset_type' => Yii::t('common', 'Asset Type'),
            'asset_group' => Yii::t('common', 'Asset Group'),
            'digital_asset_category_id' => Yii::t('common', 'Digital Asset Category ID'),
            'title' => Yii::t('common', 'Title'),
            'date_issued' => Yii::t('common', 'Date Issued'),
            'asset_name' => Yii::t('common', 'Asset Name'),
            'asset_url' => Yii::t('common', 'Asset Url'),
            'size' => Yii::t('common', 'Size'),
            'mime_type' => Yii::t('common', 'Mime Type'),
            'view_counter' => Yii::t('common', 'View Counter'),
            'download_counter' => Yii::t('common', 'Download Counter'),
            'description' => Yii::t('common', 'Description'),
            'created_at' => Yii::t('common', 'Created At'),
            'updated_at' => Yii::t('common', 'Updated At'),
            'created_by' => Yii::t('common', 'Created By'),
            'updated_by' => Yii::t('common', 'Updated By'),
            'is_deleted' => Yii::t('common', 'Is Deleted'),
            'deleted_at' => Yii::t('common', 'Deleted At'),
            'deleted_by' => Yii::t('common', 'Deleted By'),
            'verlock' => Yii::t('common', 'Verlock'),
            'uuid' => Yii::t('common', 'Uuid'),
        ];
    }

    public static function find(): DigitalAssetQuery
    {
        return new DigitalAssetQuery(static::class);
    }

    public function getDigitalAssetCategory(): ActiveQuery
    {
        return $this->hasOne(\common\models\project\DigitalAssetCategory::class, ['id' => 'digital_asset_category_id']);
    }
}
