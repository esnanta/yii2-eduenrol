<?php

namespace backend\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\project\ApplicantDocument;

/**
 * ApplicantDocumentSearch represents the model behind the search form about `common\models\project\ApplicantDocument`.
 */
class ApplicantDocumentSearch extends ApplicantDocument
{
    /**
     * @inheritdoc
     */
    public function rules(): array
    {
        return [
            ['office_id', 'integer'],
            ['applicant_id', 'integer'],
            ['admission_period_id', 'integer'],
            ['document_id', 'integer'],
            ['title', 'string'],
            ['quantity', 'integer'],
            ['file_name', 'string'],
            ['document_status', 'integer'],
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
        $query = ApplicantDocument::find()->with(['office', 'applicant', 'document', 'admissionPeriod']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['defaultPageSize' => 20, 'pageSizeLimit' => [1, 100]],
            'sort' => [
                'attributes' => ['id', 'office_id', 'applicant_id', 'admission_period_id', 'document_id', 'title', 'quantity', 'file_name', 'document_status', 'description'],
                'defaultOrder' => ['title' => SORT_ASC, 'id' => SORT_ASC],
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            $query->andWhere('0=1');
            return $dataProvider;
        }

        $query->andFilterWhere(['office_id' => $this->office_id]);
        $query->andFilterWhere(['applicant_id' => $this->applicant_id]);
        $query->andFilterWhere(['admission_period_id' => $this->admission_period_id]);
        $query->andFilterWhere(['document_id' => $this->document_id]);
        $query->andFilterWhere(['like', 'title', $this->title]);
        $query->andFilterWhere(['quantity' => $this->quantity]);
        $query->andFilterWhere(['like', 'file_name', $this->file_name]);
        $query->andFilterWhere(['document_status' => $this->document_status]);
        $query->andFilterWhere(['like', 'description', $this->description]);
        return $dataProvider;
    }
}
