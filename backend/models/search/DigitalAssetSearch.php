<?php

namespace backend\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\project\DigitalAsset;

/**
 * DigitalAssetSearch represents the model behind the search form about `common\models\project\DigitalAsset`.
 */
class DigitalAssetSearch extends DigitalAsset
{
    public mixed $date_issued_from = null;
    public mixed $date_issued_to = null;

    /**
     * @inheritdoc
     */
    public function rules(): array
    {
        return [
            ['is_visible', 'integer'],
            ['asset_type', 'integer'],
            ['asset_group', 'integer'],
            ['digital_asset_category_id', 'integer'],
            ['title', 'string'],
            ...DateRange::rules('date_issued'),
            ['asset_name', 'string'],
            ['asset_url', 'string'],
            ['size', 'integer'],
            ['mime_type', 'string'],
            ['view_counter', 'integer'],
            ['download_counter', 'integer'],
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
        $query = DigitalAsset::find()->with(['digitalAssetCategory']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['defaultPageSize' => 20, 'pageSizeLimit' => [1, 100]],
            'sort' => [
                'attributes' => ['id', 'is_visible', 'asset_type', 'asset_group', 'digital_asset_category_id', 'title', 'date_issued', 'asset_name', 'asset_url', 'size', 'mime_type', 'view_counter', 'download_counter', 'description'],
                'defaultOrder' => ['title' => SORT_ASC, 'id' => SORT_ASC],
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            $query->andWhere('0=1');
            return $dataProvider;
        }

        $query->andFilterWhere(['is_visible' => $this->is_visible]);
        $query->andFilterWhere(['asset_type' => $this->asset_type]);
        $query->andFilterWhere(['asset_group' => $this->asset_group]);
        $query->andFilterWhere(['digital_asset_category_id' => $this->digital_asset_category_id]);
        $query->andFilterWhere(['like', 'title', $this->title]);
        DateRange::apply($query, 'date_issued', $this->date_issued_from, $this->date_issued_to, false, 'Asia/Jakarta');
        $query->andFilterWhere(['like', 'asset_name', $this->asset_name]);
        $query->andFilterWhere(['like', 'asset_url', $this->asset_url]);
        $query->andFilterWhere(['size' => $this->size]);
        $query->andFilterWhere(['like', 'mime_type', $this->mime_type]);
        $query->andFilterWhere(['view_counter' => $this->view_counter]);
        $query->andFilterWhere(['download_counter' => $this->download_counter]);
        $query->andFilterWhere(['like', 'description', $this->description]);
        return $dataProvider;
    }
}
