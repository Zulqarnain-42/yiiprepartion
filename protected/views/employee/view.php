

<h1>View Employee #<?php echo $model->EmployeeID; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'EmployeeID',
		'FirstName',
		'LastName',
		'Email',
		'Phone',
		'HireDate',
		'JobTitle',
		'Salary',
		'DepartmentID',
	),
)); ?>
