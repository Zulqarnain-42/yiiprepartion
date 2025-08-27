

<h1>View PostJournal #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		'user_id',
		'title',
		'content',
		'status',
		'created_at',
		'updated_at',
	),
)); ?>
