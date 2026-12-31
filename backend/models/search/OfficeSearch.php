<?php

namespace backend\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\project\Office;

/**
 * OfficeSearch represents the model behind the search form about `common\models\project\Office`.
 */
class OfficeSearch extends Office
{
    /**
     * @inheritdoc
     */
    public function rules(): array
    {
        return [
            ['unique_id', 'string'],
            ['token', 'string'],
            ['title', 'string'],
            ['phone_number', 'string'],
            ['fax_number', 'string'],
            ['email', 'string'],
            ['web', 'string'],
            ['address', 'string'],
            ['latitude', 'string'],
            ['longitude', 'string'],
            ['facebook', 'string'],
            ['google_plus', 'string'],
            ['instagram', 'string'],
            ['twitter', 'string'],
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
        $query = Office::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['defaultPageSize' => 20, 'pageSizeLimit' => [1, 100]],
            'sort' => [
                'attributes' => ['id', 'unique_id', 'token', 'title', 'phone_number', 'fax_number', 'email', 'web', 'address', 'latitude', 'longitude', 'facebook', 'google_plus', 'instagram', 'twitter', 'description'],
                'defaultOrder' => ['title' => SORT_ASC, 'id' => SORT_ASC],
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            $query->andWhere('0=1');
            return $dataProvider;
        }

        $query->andFilterWhere(['like', 'unique_id', $this->unique_id]);
        $query->andFilterWhere(['like', 'token', $this->token]);
        $query->andFilterWhere(['like', 'title', $this->title]);
        $query->andFilterWhere(['like', 'phone_number', $this->phone_number]);
        $query->andFilterWhere(['like', 'fax_number', $this->fax_number]);
        $query->andFilterWhere(['like', 'email', $this->email]);
        $query->andFilterWhere(['like', 'web', $this->web]);
        $query->andFilterWhere(['like', 'address', $this->address]);
        $query->andFilterWhere(['like', 'latitude', $this->latitude]);
        $query->andFilterWhere(['like', 'longitude', $this->longitude]);
        $query->andFilterWhere(['like', 'facebook', $this->facebook]);
        $query->andFilterWhere(['like', 'google_plus', $this->google_plus]);
        $query->andFilterWhere(['like', 'instagram', $this->instagram]);
        $query->andFilterWhere(['like', 'twitter', $this->twitter]);
        $query->andFilterWhere(['like', 'description', $this->description]);
        return $dataProvider;
    }
}
