<?php
/* @var $this PostJournalController */
/* @var $model PostJournal */
/* @var $form CActiveForm */
?>

<div class="form">

<?php $form=$this->beginWidget('CActiveForm', array(
	'id'=>'post-journal-form',
	// Please note: When you enable ajax validation, make sure the corresponding
	// controller action is handling ajax validation correctly.
	// There is a call to performAjaxValidation() commented in generated controller code.
	// See class documentation of CActiveForm for details on this.
	'enableAjaxValidation'=>false,
	'htmlOptions' => array('enctype' => 'multipart/form-data'), // important!
)); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>

	<div class="row">
		<?php echo $form->labelEx($model,'title'); ?>
		<?php echo $form->textField($model,'title',array('size'=>60,'maxlength'=>255)); ?>
		<?php echo $form->error($model,'title'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'content'); ?>
		<?php echo $form->textArea($model,'content',array('rows'=>6, 'cols'=>50)); ?>
		<?php echo $form->error($model,'content'); ?>
	</div>

	<div class="row">
    	<?php echo $form->labelEx($model,'imageFile'); ?>
    	<?php echo $form->fileField($model, 'imageFile'); ?>
    	<?php echo $form->error($model,'imageFile'); ?>
	</div>

	<div class="row">
    	<?php echo $form->labelEx($model, 'postcategory_id'); ?>
    	<?php echo $form->dropDownList($model, 'postcategory_id', $postCategoryList, array('prompt' => 'Select Category')); ?>
    	<?php echo $form->error($model, 'postcategory_id'); ?>
	</div>

	<div class="row">
    	<?php echo $form->labelEx($model,'status'); ?>
    	<?php echo $form->dropDownList($model, 'status', PostJournal::getStatusOptions(), array('prompt' => '-- Select Status --')); ?>
    	<?php echo $form->error($model,'status'); ?>
	</div>

	<div class="row buttons">
		<?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save'); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->