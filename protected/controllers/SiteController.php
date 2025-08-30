<?php


class SiteController extends Controller
{
	/**
	 * Declares class-based actions.
	 */
	public function actions()
	{
		return array(
			// captcha action renders the CAPTCHA image displayed on the contact page
			'captcha'=>array(
				'class'=>'CCaptchaAction',
				'backColor'=>0xFFFFFF,
			),
			// page action renders "static" pages stored under 'protected/views/site/pages'
			// They can be accessed via: index.php?r=site/page&view=FileName
			'page'=>array(
				'class'=>'CViewAction',
			),
		);
	}

	/**
	 * This is the default 'index' action that is invoked
	 * when an action is not explicitly requested by users.
	 */
	public function actionIndex()
	{
		// renders the view file 'protected/views/site/index.php'
		// using the default layout 'protected/views/layouts/main.php'
		// echo 'PHP Version: ' . PHP_VERSION;
		$this->render('index');
	}

	/**
	 * This is the action to handle external exceptions.
	 */
	public function actionError()
	{
    	if($error = Yii::app()->errorHandler->error)
    	{
        	if(Yii::app()->request->isAjaxRequest)
            	echo $error['message'];
        	else
        	{
            	if ($error['code'] == 403) {
                	// Render your custom 403 view
                	$this->render('error403', $error);
            	} else {
                	// Default error page
                	$this->render('error', $error);
            	}
        	}
    	}
	}


	/**
	 * Displays the contact page
	 */
	public function actionContact()
	{
		$model=new ContactForm;
		if(isset($_POST['ContactForm']))
		{
			$model->attributes=$_POST['ContactForm'];
			if($model->validate())
			{
				$name='=?UTF-8?B?'.base64_encode($model->name).'?=';
				$subject='=?UTF-8?B?'.base64_encode($model->subject).'?=';
				$headers="From: $name <{$model->email}>\r\n".
					"Reply-To: {$model->email}\r\n".
					"MIME-Version: 1.0\r\n".
					"Content-Type: text/plain; charset=UTF-8";

				mail(Yii::app()->params['adminEmail'],$subject,$model->body,$headers);
				Yii::app()->user->setFlash('contact','Thank you for contacting us. We will respond to you as soon as possible.');
				$this->refresh();
			}
		}
		$this->render('contact',array('model'=>$model));
	}

	/**
	 * Displays the login page
	 */
	public function actionLogin()
	{
		$model=new LoginForm;

		// if it is ajax validation request
		if(isset($_POST['ajax']) && $_POST['ajax']==='login-form')
		{
			echo CActiveForm::validate($model);
			Yii::app()->end();
		}

		// collect user input data
		if(isset($_POST['LoginForm']))
		{
			$model->attributes=$_POST['LoginForm'];
			// validate user input and redirect to the previous page if valid
			if($model->validate() && $model->login())
				$this->redirect(Yii::app()->user->returnUrl);
		}
		// display the login form
		$this->render('login',array('model'=>$model));
	}

	public function actionBlogs() {
		$listblogs = PostJournal::model()->findAll();
        $this->render('blogs', array('listblogs' => $listblogs));
    }

	public function actionView($id){
		$blog = PostJournal::model()->findByPk($id);

    		if ($blog === null) {
        		throw new CHttpException(404, 'The requested blog post does not exist.');
    		}

    		// Create new comment instance for the form
    		$comment = new Comments();

    		// Fetch comments for this blog post
    		$comments = Comments::model()->findAllByAttributes(array('blog_id' => $id), array('order' => 'created_at DESC'));

    		$this->render('blog_detail', array(
        		'blog' => $blog,
        		'comment' => $comment,
        		'comments' => $comments,
    		));
	}

	
	public function actionRegister() {
    	$model = new Users;

    	if (isset($_POST['Users'])) {
        	$model->attributes = $_POST['Users'];

        	// Hash the raw password (assuming form input name is 'password')
        	$model->password_hash = password_hash($model->password, PASSWORD_BCRYPT);
			$model->role_id = Roles::model()->findByAttributes(['name' => 'User'])->id;

        	if ($model->validate() && $model->save()) {
				EmailHelper::sendEmail(
    				$model->email,
    				'Welcome to OurApp!',
    				'welcome',
    				['user' => $model]
				);

            	Yii::app()->user->setFlash('message', 'Registration successful. You can now log in.');
            	$this->redirect(array('login'));
        	} else {
            	Yii::app()->user->setFlash('error', 'Registration failed. Please try again.');
        	}
    	}

    	$this->render('register', array('model' => $model));
	}

	public function actionAjaxComment($id)
	{
		$comment = new Comments();
		$comment->blog_id = $id;
		$comment->attributes = $_POST['Comments'];

		if ($comment->validate() && $comment->save()) {
			echo CJSON::encode([
				'success' => true,
				'data' => [
					'fullname' => CHtml::encode($comment->fullname),
					'message' => nl2br(CHtml::encode($comment->message)),
					'created_at' => date('F j, Y, g:i a', strtotime($comment->created_at)),
				]
			]);
			Yii::app()->end();
		} else {
			echo CJSON::encode([
				'success' => false,
				'message' => 'Validation failed'
			]);
			Yii::app()->end();
		}
	}


	
	/**
	 * Logs out the current user and redirect to homepage.
	 */
	public function actionLogout()
	{
		Yii::app()->user->logout();
		$this->redirect(Yii::app()->homeUrl);
	}
}