<?php

namespace backend\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\project\Staff;

/**
 * StaffSearch represents the model behind the search form about `common\models\project\Staff`.
 */
class StaffSearch extends Staff
{
    /**
     * @inheritdoc
     */
    public function rules(): array
    {
        return [
            ['office_id', 'integer'],
            ['user_id', 'integer'],
            ['employment_id', 'integer'],
            ['title', 'string'],
            ['initial', 'string'],
            ['identity_number', 'string'],
            ['phone_number', 'string'],
            ['gender_status', 'integer'],
            ['active_status', 'integer'],
            ['address', 'string'],
            ['asset_name', 'string'],
            ['email', 'string'],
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
        $query = Staff::find()->with(['office', 'employment']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['defaultPageSize' => 20, 'pageSizeLimit' => [1, 100]],
            'sort' => [
                'attributes' => ['id', 'office_id', 'user_id', 'employment_id', 'title', 'initial', 'identity_number', 'phone_number', 'gender_status', 'active_status', 'address', 'asset_name', 'email', 'description'],
                'defaultOrder' => ['title' => SORT_ASC, 'id' => SORT_ASC],
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            $query->andWhere('0=1');
            return $dataProvider;
        }

        $query->andFilterWhere(['office_id' => $this->office_id]);
        $query->andFilterWhere(['user_id' => $this->user_id]);
        $query->andFilterWhere(['employment_id' => $this->employment_id]);
        $query->andFilterWhere(['like', 'title', $this->title]);
        $query->andFilterWhere(['like', 'initial', $this->initial]);
        $query->andFilterWhere(['like', 'identity_number', $this->identity_number]);
        $query->andFilterWhere(['like', 'phone_number', $this->phone_number]);
        $query->andFilterWhere(['gender_status' => $this->gender_status]);
        $query->andFilterWhere(['active_status' => $this->active_status]);
        $query->andFilterWhere(['like', 'address', $this->address]);
        $query->andFilterWhere(['like', 'asset_name', $this->asset_name]);
        $query->andFilterWhere(['like', 'email', $this->email]);
        $query->andFilterWhere(['like', 'description', $this->description]);
        return $dataProvider;
    }
}
