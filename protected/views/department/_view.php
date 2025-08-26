<?php
/* @var $this DepartmentController */
/* @var $data Department */
?>

<div class="view">

	<b><?php echo CHtml::encode($data->getAttributeLabel('DepartmentID')); ?>:</b>
	<?php echo CHtml::link(CHtml::encode($data->DepartmentID), array('view', 'id'=>$data->DepartmentID)); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('DepartmentName')); ?>:</b>
	<?php echo CHtml::encode($data->DepartmentName); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('ManagerID')); ?>:</b>
	<?php echo CHtml::encode($data->ManagerID); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('Location')); ?>:</b>
	<?php echo CHtml::encode($data->Location); ?>
	<br />


</div>