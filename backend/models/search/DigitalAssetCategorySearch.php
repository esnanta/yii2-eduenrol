<?php

namespace backend\models\search;

use DateTimeImmutable;
use DateTimeZone;
use yii\base\Model;
use Yii;
use yii\data\ActiveDataProvider;
use common\models\project\DigitalAssetCategory;

/**
 * DigitalAssetCategorySearch represents the model behind the search form about `common\models\project\DigitalAssetCategory`.
 */
class DigitalAssetCategorySearch extends DigitalAssetCategory
{
    public $date_first;
    public $date_last;

    public function attributeLabels(): array
    {
        return parent::attributeLabels() + [
            'date_first' => Yii::t('backend', 'Created from'),
            'date_last' => Yii::t('backend', 'Created through'),
        ];
    }

    /**
     * @inheritdoc
     */
    public function rules(): array
    {
        return [
            [['date_first', 'date_last'], 'date', 'format' => 'php:Y-m-d'],
            ['date_last', 'compare', 'compareAttribute' => 'date_first', 'operator' => '>=',
                'when' => static fn (self $model): bool => !empty($model->date_first)],
            ['title', 'string'],
            ['sequence', 'integer'],
            ['description', 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function scenarios(): array
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search(array $params): ActiveDataProvider
    {
        $query = DigitalAssetCategory::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['defaultPageSize' => 20, 'pageSizeLimit' => [1, 100]],
            'sort' => [
                'attributes' => ['id', 'title', 'sequence', 'description'],
                'defaultOrder' => ['sequence' => SORT_ASC, 'id' => SORT_ASC],
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            $query->andWhere('0=1');
            return $dataProvider;
        }

        $query->andFilterWhere(['like', 'title', $this->title]);
        $query->andFilterWhere(['sequence' => $this->sequence]);
        $query->andFilterWhere(['like', 'description', $this->description]);
        $localTime = new DateTimeZone('Asia/Jakarta');
        $utc = new DateTimeZone('UTC');
        if (!empty($this->date_first)) {
            $start = new DateTimeImmutable($this->date_first, $localTime);
            $query->andWhere(['>=', 'created_at', $start->setTimezone($utc)->format('Y-m-d H:i:s')]);
        }
        if (!empty($this->date_last)) {
            $end = new DateTimeImmutable($this->date_last, $localTime)->modify('+1 day');
            $query->andWhere(['<', 'created_at', $end->setTimezone($utc)->format('Y-m-d H:i:s')]);
        }

        return $dataProvider;
    }
}
