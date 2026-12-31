<?php

namespace backend\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\project\Applicant;

/**
 * ApplicantSearch represents the model behind the search form about `common\models\project\Applicant`.
 */
class ApplicantSearch extends Applicant
{
    public mixed $date_birth_from = null;
    public mixed $date_birth_to = null;

    public mixed $date_final_from = null;
    public mixed $date_final_to = null;

    /**
     * @inheritdoc
     */
    public function rules(): array
    {
        return [
            ['office_id', 'integer'],
            ['admission_period_id', 'integer'],
            ['user_id', 'integer'],
            ['email', 'string'],
            ['record_number', 'string'],
            ['family_card_number', 'string'],
            ['identity_number', 'string'],
            ['birth_certificate_number', 'string'],
            ['title', 'string'],
            ['nick_name', 'string'],
            ['gender_status', 'in', 'range' => array_keys(Applicant::options('gender_status'))],
            ['birth_place', 'string'],
            ...DateRange::rules('date_birth'),
            ['religion_id', 'integer'],
            ['citizenship_status', 'in', 'range' => array_keys(Applicant::options('citizenship_status'))],
            ['address_street', 'string'],
            ['address_village', 'string'],
            ['address_sub_district', 'string'],
            ['address_city', 'string'],
            ['address_province', 'string'],
            ['phone_number', 'string'],
            ['hobby', 'string'],
            ['blood_type', 'in', 'range' => array_keys(Applicant::options('blood_type'))],
            ['height', 'integer'],
            ['weight', 'integer'],
            ['head_circle', 'integer'],
            ['number_of_sibling', 'integer'],
            ['number_of_dependent', 'integer'],
            ['number_of_step_sibling', 'integer'],
            ['birth_order', 'integer'],
            ['child_status', 'in', 'range' => array_keys(Applicant::options('child_status'))],
            ['native_language', 'string'],
            ['illness', 'string'],
            ['disability', 'string'],
            ['file_name', 'string'],
            ['final_status', 'in', 'range' => array_keys(Applicant::options('final_status'))],
            ...DateRange::rules('date_final'),
            ['approval_status', 'in', 'range' => array_keys(Applicant::options('approval_status'))],
            ['date_approval', 'integer'],
            ['approved_by', 'integer'],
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
        $query = Applicant::find()->with(['admissionPeriod', 'office']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['defaultPageSize' => 20, 'pageSizeLimit' => [1, 100]],
            'sort' => [
                'attributes' => ['id', 'office_id', 'admission_period_id', 'user_id', 'email', 'record_number', 'family_card_number', 'identity_number', 'birth_certificate_number', 'title', 'nick_name', 'gender_status', 'birth_place', 'date_birth', 'religion_id', 'citizenship_status', 'address_street', 'address_village', 'address_sub_district', 'address_city', 'address_province', 'phone_number', 'hobby', 'blood_type', 'height', 'weight', 'head_circle', 'number_of_sibling', 'number_of_dependent', 'number_of_step_sibling', 'birth_order', 'child_status', 'native_language', 'illness', 'disability', 'file_name', 'final_status', 'date_final', 'approval_status', 'date_approval', 'approved_by', 'description'],
                'defaultOrder' => ['title' => SORT_ASC, 'id' => SORT_ASC],
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            $query->andWhere('0=1');
            return $dataProvider;
        }

        $query->andFilterWhere(['office_id' => $this->office_id]);
        $query->andFilterWhere(['admission_period_id' => $this->admission_period_id]);
        $query->andFilterWhere(['user_id' => $this->user_id]);
        $query->andFilterWhere(['like', 'email', $this->email]);
        $query->andFilterWhere(['like', 'record_number', $this->record_number]);
        $query->andFilterWhere(['like', 'family_card_number', $this->family_card_number]);
        $query->andFilterWhere(['like', 'identity_number', $this->identity_number]);
        $query->andFilterWhere(['like', 'birth_certificate_number', $this->birth_certificate_number]);
        $query->andFilterWhere(['like', 'title', $this->title]);
        $query->andFilterWhere(['like', 'nick_name', $this->nick_name]);
        $query->andFilterWhere(['gender_status' => $this->gender_status]);
        $query->andFilterWhere(['like', 'birth_place', $this->birth_place]);
        DateRange::apply($query, 'date_birth', $this->date_birth_from, $this->date_birth_to, true);
        $query->andFilterWhere(['religion_id' => $this->religion_id]);
        $query->andFilterWhere(['citizenship_status' => $this->citizenship_status]);
        $query->andFilterWhere(['like', 'address_street', $this->address_street]);
        $query->andFilterWhere(['like', 'address_village', $this->address_village]);
        $query->andFilterWhere(['like', 'address_sub_district', $this->address_sub_district]);
        $query->andFilterWhere(['like', 'address_city', $this->address_city]);
        $query->andFilterWhere(['like', 'address_province', $this->address_province]);
        $query->andFilterWhere(['like', 'phone_number', $this->phone_number]);
        $query->andFilterWhere(['like', 'hobby', $this->hobby]);
        $query->andFilterWhere(['blood_type' => $this->blood_type]);
        $query->andFilterWhere(['height' => $this->height]);
        $query->andFilterWhere(['weight' => $this->weight]);
        $query->andFilterWhere(['head_circle' => $this->head_circle]);
        $query->andFilterWhere(['number_of_sibling' => $this->number_of_sibling]);
        $query->andFilterWhere(['number_of_dependent' => $this->number_of_dependent]);
        $query->andFilterWhere(['number_of_step_sibling' => $this->number_of_step_sibling]);
        $query->andFilterWhere(['birth_order' => $this->birth_order]);
        $query->andFilterWhere(['child_status' => $this->child_status]);
        $query->andFilterWhere(['like', 'native_language', $this->native_language]);
        $query->andFilterWhere(['like', 'illness', $this->illness]);
        $query->andFilterWhere(['like', 'disability', $this->disability]);
        $query->andFilterWhere(['like', 'file_name', $this->file_name]);
        $query->andFilterWhere(['final_status' => $this->final_status]);
        DateRange::apply($query, 'date_final', $this->date_final_from, $this->date_final_to, true, 'Asia/Jakarta');
        $query->andFilterWhere(['approval_status' => $this->approval_status]);
        $query->andFilterWhere(['date_approval' => $this->date_approval]);
        $query->andFilterWhere(['approved_by' => $this->approved_by]);
        $query->andFilterWhere(['like', 'description', $this->description]);
        return $dataProvider;
    }
}
