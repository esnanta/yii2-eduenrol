<?php

namespace backend\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\project\DigitalAssetCategory;

/**
 * DigitalAssetCategorySearch represents the model behind the search form about `common\models\project\DigitalAssetCategory`.
 */
class DigitalAssetCategorySearch extends DigitalAssetCategory
{
    /**
     * @inheritdoc
     */
    public function rules(): array
    {
        return [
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
                'defaultOrder' => ['title' => SORT_ASC, 'id' => SORT_ASC],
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
        return $dataProvider;
    }
}
