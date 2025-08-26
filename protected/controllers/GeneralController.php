<?php


class GeneralController extends Controller
{
	public $layout = '//layouts/dashboard';

	public function actionIndex($id = null) 
	{
		if (Yii::app()->user->isGuest) {
			$this->redirect(array('/site/login'));
		}

		$model = ProductForm::loadOrCreate($id);
		if(isset($_POST['ProductForm'])) {
			$model->attributes = $_POST['ProductForm'];
			if($model->validate()) {
				if($model->save()) {
					Yii::app()->user->setFlash('message', 'Product Submitted Successfully');
					$this->refresh();
				} else {
					Yii::app()->user->setFlash('error', 'Failed to submit product');
				}

			}
		}
		$this->render('product',array('model'=>$model));
	}

	public function actionListdata() {

		$dataProvider=new CActiveDataProvider('ProductForm');
		$this->render('productlist',array(
			'dataProvider'=>$dataProvider,
		));
	}

	public function actionDashboard() {
		$this->render('dashboard');
	}

}