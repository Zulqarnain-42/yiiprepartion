<?php
/* @var $this EmployeeController */
/* @var $data Employee */
?>

<div class="view">

	<b><?php echo CHtml::encode($data->getAttributeLabel('EmployeeID')); ?>:</b>
	<?php echo CHtml::link(CHtml::encode($data->EmployeeID), array('view', 'id'=>$data->EmployeeID)); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('FirstName')); ?>:</b>
	<?php echo CHtml::encode($data->FirstName); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('LastName')); ?>:</b>
	<?php echo CHtml::encode($data->LastName); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('Email')); ?>:</b>
	<?php echo CHtml::encode($data->Email); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('Phone')); ?>:</b>
	<?php echo CHtml::encode($data->Phone); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('HireDate')); ?>:</b>
	<?php echo CHtml::encode($data->HireDate); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('JobTitle')); ?>:</b>
	<?php echo CHtml::encode($data->JobTitle); ?>
	<br />

	<?php /*
	<b><?php echo CHtml::encode($data->getAttributeLabel('Salary')); ?>:</b>
	<?php echo CHtml::encode($data->Salary); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('DepartmentID')); ?>:</b>
	<?php echo CHtml::encode($data->DepartmentID); ?>
	<br />

	*/ ?>

</div>