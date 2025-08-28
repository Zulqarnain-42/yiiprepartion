<?php

class PostJournalController extends Controller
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
			'accessControl', 
		);
	}

	public function accessRules()
	{
		return array(
			array(
				'allow',
				'users' => array('@'), // Authenticated users only
				'expression' => array($this, 'checkUserAccess'),
			),
			array(
				'deny',
				'users' => array('?'), // Deny guests, redirect to login
				'deniedCallback' => function() {
					Yii::app()->user->loginRequired();
				},
			),
			array(
				'deny',
				'users' => array('*'), // Deny everything else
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
		$model = new PostJournal;
		$postCategoryList = CHtml::listData(PostCategory::model()->findAll(), 'id', 'name');

		if (isset($_POST['PostJournal'])) {
			$model->attributes = $_POST['PostJournal'];
			$model->user_id = Yii::app()->user->id;

			// Handle file upload
			$model->imageFile = CUploadedFile::getInstance($model, 'imageFile');
			if ($model->imageFile !== null) {
				$filename = uniqid() . '.' . $model->imageFile->extensionName;
				$model->post_image = $filename; // store filename in DB
			}

			if ($model->save()) {
				if ($model->imageFile !== null) {
					$uploadPath = Yii::getPathOfAlias('webroot') . '/uploads/post-journals/';
					if (!is_dir($uploadPath)) {
						mkdir($uploadPath, 0777, true);
					}
					$model->imageFile->saveAs($uploadPath . $filename);
				}

				$this->redirect(array('view','id'=>$model->id));
			}
		}

		$this->render('create', array(
			'model' => $model,
			'postCategoryList' => $postCategoryList,
		));
	}


	/**
	 * Updates a particular model.
	 * If update is successful, the browser will be redirected to the 'view' page.
	 * @param integer $id the ID of the model to be updated
	 */
	public function actionUpdate($id)
	{
		$model = $this->loadModel($id);
		$postCategoryList = CHtml::listData(PostCategory::model()->findAll(), 'id', 'name');

		$oldImage = $model->post_image; // Store old image path before any update

		if (isset($_POST['PostJournal'])) {
			$model->attributes = $_POST['PostJournal'];
			$model->user_id = Yii::app()->user->id;

			// Handle image upload
			$uploadedFile = CUploadedFile::getInstance($model, 'post_image');

			if ($uploadedFile !== null) {
				// Generate unique filename
				$filename = uniqid() . '_' . $uploadedFile->name;
				$uploadPath = Yii::getPathOfAlias('webroot') . '/uploads/post-journals/';

				// Create folder if it doesn't exist
				if (!is_dir($uploadPath)) {
					mkdir($uploadPath, 0777, true);
				}

				// Set the new image path
				$model->post_image = 'uploads/post-journals/' . $filename;
			} else {
				// No new file uploaded; keep the old image
				$model->post_image = $oldImage;
			}

			if ($model->save()) {
				// If a new image was uploaded, save it and delete the old one
				if ($uploadedFile !== null) {
					// Save the new image
					$uploadedFile->saveAs($uploadPath . $filename);

					// Delete the old image if it exists and is different
					if (!empty($oldImage) && file_exists(Yii::getPathOfAlias('webroot') . '/' . $oldImage)) {
						@unlink(Yii::getPathOfAlias('webroot') . '/' . $oldImage);
					}
				}

				$this->redirect(array('view', 'id' => $model->id));
			}
		}

		$this->render('update', array(
			'model' => $model,
			'postCategoryList' => $postCategoryList,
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
		$dataProvider=new CActiveDataProvider('PostJournal');
		$this->render('index',array(
			'dataProvider'=>$dataProvider,
		));
	}

	/**
	 * Manages all models.
	 */
	public function actionAdmin()
	{
		$model=new PostJournal('search');
		$model->unsetAttributes();  // clear any default values
		if(isset($_GET['PostJournal']))
			$model->attributes=$_GET['PostJournal'];

		$this->render('admin',array(
			'model'=>$model,
		));
	}

	/**
	 * Returns the data model based on the primary key given in the GET variable.
	 * If the data model is not found, an HTTP exception will be raised.
	 * @param integer $id the ID of the model to be loaded
	 * @return PostJournal the loaded model
	 * @throws CHttpException
	 */
	public function loadModel($id)
	{
		$model=PostJournal::model()->findByPk($id);
		if($model===null)
			throw new CHttpException(404,'The requested page does not exist.');
		return $model;
	}

	/**
	 * Performs the AJAX validation.
	 * @param PostJournal $model the model to be validated
	 */
	protected function performAjaxValidation($model)
	{
		if(isset($_POST['ajax']) && $_POST['ajax']==='post-journal-form')
		{
			echo CActiveForm::validate($model);
			Yii::app()->end();
		}
	}
}
