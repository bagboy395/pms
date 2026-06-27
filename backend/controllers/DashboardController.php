<?php

namespace backend\controllers;

use common\models\Officers;
use common\models\Cases;
use common\models\Incidents;
use common\models\Criminals;
use common\models\ArrestRecords;
use common\models\Users;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use Yii;

class DashboardController extends \yii\web\Controller
{ 
    public function actionIndex()
    { 
        $startDate=Yii::$app->request->get('start_date');
        $endDate = Yii::$app->request->get('end_date');
        if($startDate && $endDate){
            $totalCases = Cases::find()->where(['between','date_opened',$startDate,$endDate])->count();
            $totalIncidents = Incidents::find()->where(['between','incident_date',$startDate,$endDate])->count();
            $totalArrests = ArrestRecords::find()->where(['between','arrest_date',$startDate,$endDate])->count();
        } else {
        $totalCases = Cases::find()->count();
        $totalIncidents = Incidents::find()->count();
        $totalArrests = ArrestRecords::find()->count();
        }
        $totalOfficers = Officers::find()->count();
        $totalCriminals = Criminals::find()->count();

        return $this->render('index',[
            'Officers'=>$totalOfficers,
            'Cases'=>$totalCases,
        'Incidents'=>$totalIncidents,
        'Criminals'=>$totalCriminals,
        'ArrestRecords'=>$totalArrests,
        ]);
    }

     public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ], //implementing access control only when logged in
                 'access' => [
                'class'=> AccessControl::className(),
                'rules'=> [
                   [ 'allow'=>true,
                    'roles'=>['@'], //prevent complainants (role_id=3) from accessing dashboard
                    'matchCallback'=> function($rule,$action) {
                        return Yii::$app->user->identity->role_id!=3;
                    }
                   ],
                ],
            ],
            ]
        );
    }

    public function actionExportCsv(){
       //intro -  telling browser this isnt a webpage but a csv file.
       header('Content-Type: text/csv; charset=utf-8');

       //download as a file named "station_report"
       header('Content-Disposition: attachment; filename=station_analytics.csv');

       //open a stream to write data directly to users browser
       $output = fopen('php://output','W');

       //first row of my csv export file
       fputcsv($output,['Category', 'Total Count', 'Status Note']);

       //fetch data count from DB and get user records
       $officerCount = \common\models\Users::find()->count();

       

       //Close the stream immediately
       fclose($output);
       exit;
    }
}
