<?php

namespace backend\controllers;

use common\models\Officers;
use common\models\Cases;
use common\models\Incidents;
use common\models\Criminals;
use common\models\ArrestRecords;

class ReportController extends \yii\web\Controller
{
    public function actionIndex()
    {
        //performing total amount count
        $totalOfficers = Officers::find()->count();
        $totalCases = Cases::find()->count();
        $totalIncidents = Incidents::find()->count();
        $totalCriminals = Criminals::find()->count();
        $totalArrests = ArrestRecords::find()->count();
        return $this->render('index',[ //adding to index page
            'Officers'=> $totalOfficers,
            'Cases' => $totalCases,
            'Incidents' => $totalIncidents,
            'Criminals' => $totalCriminals,
            'Arrests' => $totalArrests
         ]);
    }

}
