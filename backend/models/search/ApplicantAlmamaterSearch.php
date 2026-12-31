<?php

namespace backend\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\project\ApplicantAlmamater;

/**
 * ApplicantAlmamaterSearch represents the model behind the search form about `common\models\project\ApplicantAlmamater`.
 */
class ApplicantAlmamaterSearch extends ApplicantAlmamater
{
    public mixed $date_graduation_from = null;
    public mixed $date_graduation_to = null;

    /**
     * @inheritdoc
     */
    public function rules(): array
    {
        return [
            ['office_id', 'integer'],
            ['applicant_id', 'integer'],
            ['admission_period_id', 'integer'],
            ['title', 'string'],
            ['national_school_principal_number', 'string'],
            ['national_registration_number', 'string'],
            ['school_registration_number', 'string'],
            ['educational_stage_id', 'integer'],
            ['school_status', 'integer'],
            ['phone_number', 'string'],
            ...DateRange::rules('date_graduation'),
            ['study_time_length', 'integer'],
            ['tuition_payer', 'integer'],
            ['certificate_serial_number', 'string'],
            ['examination_serial_number', 'string'],
            ['examination_card_number', 'string'],
            ['address_street', 'string'],
            ['address_village', 'string'],
            ['address_sub_district', 'string'],
            ['address_city', 'string'],
            ['address_province', 'string'],
            ['residence_id', 'integer'],
            ['distance', 'integer'],
            ['transportation_id', 'integer'],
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
        $query = ApplicantAlmamater::find()->with(['office', 'applicant', 'admissionPeriod']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['defaultPageSize' => 20, 'pageSizeLimit' => [1, 100]],
            'sort' => [
                'attributes' => ['id', 'office_id', 'applicant_id', 'admission_period_id', 'title', 'national_school_principal_number', 'national_registration_number', 'school_registration_number', 'educational_stage_id', 'school_status', 'phone_number', 'date_graduation', 'study_time_length', 'tuition_payer', 'certificate_serial_number', 'examination_serial_number', 'examination_card_number', 'address_street', 'address_village', 'address_sub_district', 'address_city', 'address_province', 'residence_id', 'distance', 'transportation_id', 'description'],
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
        $query->andFilterWhere(['like', 'title', $this->title]);
        $query->andFilterWhere(['like', 'national_school_principal_number', $this->national_school_principal_number]);
        $query->andFilterWhere(['like', 'national_registration_number', $this->national_registration_number]);
        $query->andFilterWhere(['like', 'school_registration_number', $this->school_registration_number]);
        $query->andFilterWhere(['educational_stage_id' => $this->educational_stage_id]);
        $query->andFilterWhere(['school_status' => $this->school_status]);
        $query->andFilterWhere(['like', 'phone_number', $this->phone_number]);
        DateRange::apply($query, 'date_graduation', $this->date_graduation_from, $this->date_graduation_to, true, 'Asia/Jakarta');
        $query->andFilterWhere(['study_time_length' => $this->study_time_length]);
        $query->andFilterWhere(['tuition_payer' => $this->tuition_payer]);
        $query->andFilterWhere(['like', 'certificate_serial_number', $this->certificate_serial_number]);
        $query->andFilterWhere(['like', 'examination_serial_number', $this->examination_serial_number]);
        $query->andFilterWhere(['like', 'examination_card_number', $this->examination_card_number]);
        $query->andFilterWhere(['like', 'address_street', $this->address_street]);
        $query->andFilterWhere(['like', 'address_village', $this->address_village]);
        $query->andFilterWhere(['like', 'address_sub_district', $this->address_sub_district]);
        $query->andFilterWhere(['like', 'address_city', $this->address_city]);
        $query->andFilterWhere(['like', 'address_province', $this->address_province]);
        $query->andFilterWhere(['residence_id' => $this->residence_id]);
        $query->andFilterWhere(['distance' => $this->distance]);
        $query->andFilterWhere(['transportation_id' => $this->transportation_id]);
        $query->andFilterWhere(['like', 'description', $this->description]);
        return $dataProvider;
    }
}
