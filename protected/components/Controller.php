<?php
/**
 * Controller is the customized base controller class.
 * All controller classes for this application should extend from this base class.
 */
class Controller extends CController
{
	/**
	 * @var string the default layout for the controller view. Defaults to '//layouts/column1',
	 * meaning using a single column layout. See 'protected/views/layouts/column1.php'.
	 */
	public $layout='//layouts/column1';
	/**
	 * @var array context menu items. This property will be assigned to {@link CMenu::items}.
	 */
	public $menu=array();
	/**
	 * @var array the breadcrumbs of the current page. The value of this property will
	 * be assigned to {@link CBreadcrumbs::links}. Please refer to {@link CBreadcrumbs::links}
	 * for more details on how to specify this property.
	 */
	public $breadcrumbs=array();

	public function init()
    {
        $allowedLanguages = ['en', 'ar'];

        if (isset($_GET['lang']) && in_array($_GET['lang'], $allowedLanguages)) {
            Yii::app()->language = $_GET['lang'];
            Yii::app()->session['lang'] = $_GET['lang'];
        } elseif (isset(Yii::app()->session['lang'])) {
            Yii::app()->language = Yii::app()->session['lang'];
        } else {
            Yii::app()->language = 'en';  // default language
        }

        // Load RTL CSS for Arabic
        if (Yii::app()->language === 'ar') {
            Yii::app()->getClientScript()->registerCssFile(Yii::app()->baseUrl . '/css/rtl.css');
        }

        parent::init();
    }


	public function checkUserAccess()
	{
		$route = Yii::app()->controller->id . '/' . Yii::app()->controller->action->id;
		$userId = Yii::app()->user->id;
		$user = Users::model()->findByPk($userId);

		if (!$user) {
			throw new CHttpException(403, 'User not found.');
		}

		$exists = Yii::app()->db->createCommand()
		->select('COUNT(*)')
		->from('rights r')
		->join('role_rights rr', 'rr.right_id = r.id')
		->where('rr.role_id = :roleId AND r.slug = :slug', [
			':roleId' => $user->role_id,
			':slug' => $route,
		])
		->queryScalar();

		if ($exists > 0) {
			return true;
		}
		throw new CHttpException(403, 'You are not authorized to perform this action.');
	}

}