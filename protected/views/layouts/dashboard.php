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
                array('label'=>'Manage Category', 'url'=>array('/categories/admin')),
                array('label'=>'Add Category', 'url'=>array('/categories/create')),
                array('label'=>'Add Brands', 'url'=>array('/brands/create')),
                array('label'=>'Manage Brands', 'url'=>array('/brands/admin')),
                array('label'=>'Add Roles', 'url'=>array('/roles/create')),
                array('label'=>'Manage Roles', 'url'=>array('/roles/admin')),
                array('label'=>'Add Rights', 'url'=>array('/rights/create')),
                array('label'=>'Manage Rights', 'url'=>array('/rights/admin')),
                array('label'=>'Add Users', 'url'=>array('/users/create')),
                array('label'=>'Manage Users', 'url'=>array('/users/admin')),
                array('label'=>'Add Departments', 'url'=>array('/department/create')),
                array('label'=>'Manage Departments', 'url'=>array('/department/admin')),
                array('label'=>'Add Employees', 'url'=>array('/employee/create')),
                array('label'=>'Manage Employees', 'url'=>array('/employee/admin')),
                array('label'=>'Add Journal Categories', 'url'=>array('/postCategory/create')),
                array('label'=>'Manage Journal Categories', 'url'=>array('/postCategory/admin')),
                array('label'=>'Add Journal', 'url'=>array('/postJournal/create')),
                array('label'=>'Manage Journal', 'url'=>array('/postJournal/admin')),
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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>
</html>
