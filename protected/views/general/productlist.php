<h2>Product List</h2>

<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'categories-grid',
	'dataProvider'=>$dataProvider,
	'columns'=>array(
		'id',
		'name',
		'description',
		'price',
		array(
			'class'=>'CButtonColumn',
		),
	),
)); ?>

