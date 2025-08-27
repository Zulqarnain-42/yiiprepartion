<?php

class RolesController extends Controller
{
	/**
	 * @var string the default layout for the views. Defaults to '//layouts/column2', meaning
	 * using two-column layout. See 'protected/views/layouts/column2.php'.
	 */
	public $layout = '//layouts/dashboard';

	/**
	 * @return array action filters
	 */
	public function filters()
	{
		return array(
			'accessControl', // perform access control for CRUD operations
			'postOnly + delete', // we only allow deletion via POST request
		);
	}

	/**
	 * Specifies the access control rules.
	 * This method is used by the 'accessControl' filter.
	 * @return array access control rules
	 */
	public function accessRules()
	{
		return array(
			array('allow',  // allow all users to perform 'index' and 'view' actions
				'actions'=>array('index','view'),
				'users'=>array('*'),
			),
			array('allow', // allow authenticated user to perform 'create' and 'update' actions
				'actions'=>array('create','update'),
				'users'=>array('@'),
			),
			array('allow', // allow admin user to perform 'admin' and 'delete' actions
				'actions'=>array('admin','delete'),
				'users'=>array('admin'),
			),
		);
	}

	/**
	 * Displays a particular model.
	 * @param integer $id the ID of the model to be displayed
	 */
	public function actionView($id)
	{
		$this->render('view',array(
			'model'=>$this->loadModel($id),
		));
	}

	/**
	 * Creates a new model.
	 * If creation is successful, the browser will be redirected to the 'view' page.
	 */
	public function actionCreate()
	{
		$model=new Roles;

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);
		$rights = Rights::model()->findAll();
		$rightsList = CHtml::listData($rights, 'id', 'name');

		$transaction = Yii::app()->db->beginTransaction();
		try {
			if(isset($_POST['Roles']))
			{

				$model->attributes=$_POST['Roles'];
				$selectedRights = isset($_POST['right_ids']) ? $_POST['right_ids'] : array();

				if($model->save())
					// Save selected rights in pivot table
					foreach ($selectedRights as $rightId) {
						Yii::app()->db->createCommand()->insert('role_rights', array(
							'role_id' => $model->id,
							'right_id' => $rightId,
						));
					}
					$transaction->commit();
					$this->redirect(array('view','id'=>$model->id));
			}
		} catch (Exception $e) {
			$transaction->rollback();
			throw $e;
		}

		$this->render('create',array(
			'model'=>$model,
			'rights'=>$rightsList,
		));
	}

	/**
	 * Updates a particular model.
	 * If update is successful, the browser will be redirected to the 'view' page.
	 * @param integer $id the ID of the model to be updated
	 */
	public function actionUpdate($id)
	{
		$model=$this->loadModel($id);

		$rights = Rights::model()->findAll();
    	$rightsList = CHtml::listData($rights, 'id', 'name');

		// Get existing rights from pivot table
    	$assignedRights = Yii::app()->db->createCommand()
        	->select('right_id')
        	->from('role_rights')
        	->where('role_id=:roleId', [':roleId' => $id])
        	->queryColumn();  // returns array of right_id

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if (isset($_POST['Roles'])) {
        	$model->attributes = $_POST['Roles'];
        	$selectedRights = isset($_POST['right_ids']) ? $_POST['right_ids'] : [];

        	$transaction = Yii::app()->db->beginTransaction();
        	try {
            	if ($model->save()) {
                	// Clear old rights
                	Yii::app()->db->createCommand()
                    	->delete('role_rights', 'role_id=:roleId', [':roleId' => $model->id]);

                	// Insert new rights
                	foreach ($selectedRights as $rightId) {
                    	Yii::app()->db->createCommand()->insert('role_rights', [
                        	'role_id' => $model->id,
                        	'right_id' => $rightId,
                    	]);
                	}

                	$transaction->commit();
                	$this->redirect(['view', 'id' => $model->id]);
            	}
        	} catch (Exception $e) {
            	$transaction->rollback();
            	throw $e;
        	}
    	}

		$this->render('update',array(
			'model'=>$model,
			'rights'=>$rightsList,
			'assignedRights' => $assignedRights,
		));
	}

	/**
	 * Deletes a particular model.
	 * If deletion is successful, the browser will be redirected to the 'admin' page.
	 * @param integer $id the ID of the model to be deleted
	 */
	public function actionDelete($id)
	{
		$this->loadModel($id)->delete();

		// if AJAX request (triggered by deletion via admin grid view), we should not redirect the browser
		if(!isset($_GET['ajax']))
			$this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
	}

	/**
	 * Lists all models.
	 */
	public function actionIndex()
	{
		$dataProvider=new CActiveDataProvider('Roles');
		$this->render('index',array(
			'dataProvider'=>$dataProvider,
		));
	}

	/**
	 * Manages all models.
	 */
	public function actionAdmin()
	{
		$model=new Roles('search');
		$model->unsetAttributes();  // clear any default values
		if(isset($_GET['Roles']))
			$model->attributes=$_GET['Roles'];

		$this->render('admin',array(
			'model'=>$model,
		));
	}

	/**
	 * Returns the data model based on the primary key given in the GET variable.
	 * If the data model is not found, an HTTP exception will be raised.
	 * @param integer $id the ID of the model to be loaded
	 * @return Roles the loaded model
	 * @throws CHttpException
	 */
	public function loadModel($id)
	{
		$model=Roles::model()->findByPk($id);
		if($model===null)
			throw new CHttpException(404,'The requested page does not exist.');
		return $model;
	}

	/**
	 * Performs the AJAX validation.
	 * @param Roles $model the model to be validated
	 */
	protected function performAjaxValidation($model)
	{
		if(isset($_POST['ajax']) && $_POST['ajax']==='roles-form')
		{
			echo CActiveForm::validate($model);
			Yii::app()->end();
		}
	}
}
