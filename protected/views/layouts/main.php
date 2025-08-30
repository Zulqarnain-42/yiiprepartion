<?php /* @var $this Controller */ ?>
<!DOCTYPE html>
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
	<meta name="language" content="en">

	<!-- blueprint CSS framework -->
	<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/screen.css" media="screen, projection">
	<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/print.css" media="print">
	<!--[if lt IE 8]>
	<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/ie.css" media="screen, projection">
	<![endif]-->

	<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/main.css">
	<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/form.css">

	<title><?php echo CHtml::encode($this->pageTitle); ?></title>
</head>

<body>

<div class="container" id="page">

	<div id="header">
		<div id="logo"><?php echo CHtml::encode(Yii::app()->name); ?></div>
	</div><!-- header -->

	<div id="mainmenu">
		<?php
			$route = Yii::app()->controller->route;  // current controller/action
			$params = $_GET;
			unset($params['lang']); // remove old lang param if any

			// Build URLs for language switcher preserving other GET params
			$params_en = array_merge(['lang' => 'en'], $params);
			$params_ar = array_merge(['lang' => 'ar'], $params);

			$this->widget('zii.widgets.CMenu', array(
    			'items' => array(
        			array('label' => Yii::t('app', 'Home'), 'url' => array('/site/index')),
        			array('label' => Yii::t('app', 'About'), 'url' => array('/site/page', 'view' => 'about')),
        			array('label' => Yii::t('app', 'Contact'), 'url' => array('/site/contact')),
        			array('label' => Yii::t('app', 'Blogs'), 'url' => array('/site/blogs')),
					
        			array('label' => Yii::t('app', 'Login'), 'url' => array('/site/login'), 'visible' => Yii::app()->user->isGuest),
        			array('label' => Yii::t('app', 'Register'), 'url' => array('/site/register'), 'visible' => Yii::app()->user->isGuest),
        			array('label' => Yii::t('app', 'Dashboard'), 'url' => array('/general/dashboard'), 'visible' => !Yii::app()->user->isGuest),
        			array('label' => Yii::t('app', 'Logout') . ' (' . Yii::app()->user->name . ')', 'url' => array('/site/logout'), 'visible' => !Yii::app()->user->isGuest),

        			// Language switcher menu items
        			array('label' => 'English', 'url' => array($route) + $params_en),
        			array('label' => 'العربية', 'url' => array($route) + $params_ar),
    			),
			));
		?>

		
	</div><!-- mainmenu -->
	

	<?php if(isset($this->breadcrumbs)):?>
		<?php $this->widget('zii.widgets.CBreadcrumbs', array(
			'links'=>$this->breadcrumbs,
		)); ?><!-- breadcrumbs -->
	<?php endif?>

	<?php echo $content; ?>

	<div class="clear"></div>

	<div id="footer">
		Copyright &copy; <?php echo date('Y'); ?> by My Company.<br/>
		All Rights Reserved.<br/>
		<?php echo Yii::powered(); ?>
	</div><!-- footer -->

</div><!-- page -->

</body>
</html>
