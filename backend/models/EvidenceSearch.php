<?php

namespace backend\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Evidence;

/**
 * EvidenceSearch represents the model behind the search form of `common\models\Evidence`.
 */
class EvidenceSearch extends Evidence
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'case_id'], 'integer'],
            [['type', 'description', 'storage_location', 'date_collected', 'collected_by', 'status'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     * @param string|null $formName Form name to be used into `->load()` method.
     *
     * @return ActiveDataProvider
     */
    public function search($params, $formName = null)
    {
        $query = Evidence::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params, $formName);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'case_id' => $this->case_id,
            'date_collected' => $this->date_collected,
        ]);

        $query->andFilterWhere(['like', 'type', $this->type])
            ->andFilterWhere(['like', 'description', $this->description])
            ->andFilterWhere(['like', 'storage_location', $this->storage_location])
            ->andFilterWhere(['like', 'collected_by', $this->collected_by])
            ->andFilterWhere(['like', 'status', $this->status]);

        return $dataProvider;
    }
}
