<?php

namespace backend\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\project\AdmissionPeriod;

/**
 * AdmissionPeriodSearch represents the model behind the search form about `common\models\project\AdmissionPeriod`.
 */
class AdmissionPeriodSearch extends AdmissionPeriod
{
    public mixed $date_start_from = null;
    public mixed $date_start_to = null;

    public mixed $date_end_from = null;
    public mixed $date_end_to = null;

    /**
     * @inheritdoc
     */
    public function rules(): array
    {
        return [
            ['title', 'string'],
            ...DateRange::rules('date_start'),
            ...DateRange::rules('date_end'),
            ['location', 'string'],
            ['content', 'string'],
            ['view_counter', 'integer'],
            ['description', 'string'],
            ['is_open_registration', 'integer'],
            ['is_using_comingsoon', 'integer'],
            ['is_active', 'integer'],
            ['days_for_comingsoon', 'integer'],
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
        $query = AdmissionPeriod::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['defaultPageSize' => 20, 'pageSizeLimit' => [1, 100]],
            'sort' => [
                'attributes' => ['id', 'title', 'date_start', 'date_end', 'location', 'content', 'view_counter', 'description', 'is_open_registration', 'is_using_comingsoon', 'is_active', 'days_for_comingsoon'],
                'defaultOrder' => ['title' => SORT_ASC, 'id' => SORT_ASC],
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            $query->andWhere('0=1');
            return $dataProvider;
        }

        $query->andFilterWhere(['like', 'title', $this->title]);
        DateRange::apply($query, 'date_start', $this->date_start_from, $this->date_start_to, true, 'Asia/Jakarta');
        DateRange::apply($query, 'date_end', $this->date_end_from, $this->date_end_to, true, 'Asia/Jakarta');
        $query->andFilterWhere(['like', 'location', $this->location]);
        $query->andFilterWhere(['like', 'content', $this->content]);
        $query->andFilterWhere(['view_counter' => $this->view_counter]);
        $query->andFilterWhere(['like', 'description', $this->description]);
        $query->andFilterWhere(['is_open_registration' => $this->is_open_registration]);
        $query->andFilterWhere(['is_using_comingsoon' => $this->is_using_comingsoon]);
        $query->andFilterWhere(['is_active' => $this->is_active]);
        $query->andFilterWhere(['days_for_comingsoon' => $this->days_for_comingsoon]);
        return $dataProvider;
    }
}
