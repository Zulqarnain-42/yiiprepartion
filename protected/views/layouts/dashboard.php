<?php /* @var $this Controller */ ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <title><?php echo CHtml::encode($this->pageTitle); ?></title>
    <link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->baseUrl; ?>/css/dashboard.css" />
    <!-- Add bootstrap or other CSS if you like -->
     	<!-- blueprint CSS framework -->
	<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/screen.css" media="screen, projection">
	<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/print.css" media="print">
	<!--[if lt IE 8]>
	<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/ie.css" media="screen, projection">
	<![endif]-->

	<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/main.css">
	<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/form.css">
</head>
<body>

<div class="dashboard-wrapper">

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>My Dashboard</h2>
        <?php
        $this->widget('zii.widgets.CMenu', array(
            'items'=>array(
                array('label'=>'Home', 'url'=>array('/site/index')),
                array('label'=>'All Products', 'url'=>array('/general/listdata')),
                array('label'=>'Add Product', 'url'=>array('/general/index')),
                array('label'=>'Categories', 'url'=>array('/categories/admin')),
                array('label'=>'Brands', 'url'=>array('/brands/admin')),
                array('label'=>'Rights', 'url'=>array('/rights/admin')),
                array('label'=>'Roles', 'url'=>array('/roles/admin')),
                array('label'=>'Users', 'url'=>array('/users/admin')),
                array('label'=>'Departments', 'url'=>array('/department/admin')),
                array('label'=>'Employees', 'url'=>array('/employee/admin')),
                array('label'=>'Journal Categories', 'url'=>array('/postCategory/admin')),
                array('label'=>'Journal', 'url'=>array('/postJournal/admin')),
                array('label'=>'Logout ('.Yii::app()->user->name.')', 'url'=>array('/site/logout')),
            ),
            'htmlOptions'=>array('class'=>'sidebar-menu'),
        ));
        ?>
    </div>

    <!-- Main content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <h1><?php echo CHtml::encode($this->pageTitle); ?></h1>
        </div>

        <!-- Page content -->
        <div class="content-area">
            <?php echo $content; ?>
        </div>
    </div>

</div>
</body>
</html>
