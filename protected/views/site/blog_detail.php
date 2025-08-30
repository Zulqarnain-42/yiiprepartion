<?php
/* @var $this SiteController */
/* @var $model ContactForm */
/* @var $form CActiveForm */

$this->pageTitle=Yii::app()->name . ' - Blogs';
$this->breadcrumbs=array(
	'Blogs',
);
?>

<h1><?php echo CHtml::encode($blog->title); ?></h1>

<p><?php echo nl2br(CHtml::encode($blog->content)); ?></p>

<small>Posted on: <?php echo CHtml::encode(date('F j, Y', strtotime($blog->created_at))); ?></small>

<hr>

<h3>Comments</h3>

<ul id="comment-list">
    <?php if (!empty($comments)): ?>
        <?php foreach ($comments as $c): ?>
            <li>
                <strong><?php echo CHtml::encode($c->fullname); ?></strong> 
                (<?php echo CHtml::encode(date('F j, Y, g:i a', strtotime($c->created_at))); ?>):<br>
                <?php echo nl2br(CHtml::encode($c->message)); ?>
            </li>
        <?php endforeach; ?>
    <?php else: ?>
        <li>No comments yet. Be the first to comment!</li>
    <?php endif; ?>
</ul>


<hr>

<h3>Leave a Comment</h3>

<?php if (Yii::app()->user->hasFlash('commentSubmitted')): ?>
    <div class="success">
        <?php echo Yii::app()->user->getFlash('commentSubmitted'); ?>
    </div>
<?php endif; ?>

<div class="form">

<?php $form = $this->beginWidget('CActiveForm', array(
    'id'=>'comment-form',
    'enableClientValidation'=>true,
    'clientOptions'=>array(
        'validateOnSubmit'=>true,
    ),
)); ?>

    <div class="row">
        <?php echo $form->labelEx($comment,'fullname'); ?>
        <?php echo $form->textField($comment,'fullname'); ?>
        <?php echo $form->error($comment,'fullname'); ?>
    </div>

    <div class="row">
        <?php echo $form->labelEx($comment,'email'); ?>
        <?php echo $form->textField($comment,'email'); ?>
        <?php echo $form->error($comment,'email'); ?>
    </div>

    <div class="row">
        <?php echo $form->labelEx($comment,'message'); ?>
        <?php echo $form->textArea($comment,'message'); ?>
        <?php echo $form->error($comment,'message'); ?>
    </div>

    <div class="row buttons">
        <?php echo CHtml::submitButton('Submit Comment'); ?>
    </div>

<?php $this->endWidget(); ?>

<?php
Yii::app()->clientScript->registerScript('ajax-comment', "
    $('#comment-form').submit(function(e){
        e.preventDefault();
        
        $.ajax({
            type: 'POST',
            url: '" . CHtml::normalizeUrl(array('site/ajaxComment', 'id' => $blog->id)) . "',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response){
                if (response.success) {
                    // Create new comment element
                    const newComment = '<li><strong>' + response.data.fullname + '</strong> (' + response.data.created_at + '):<br>' + response.data.message + '</li>';

                    // Add new comment to the top of the list
                    $('#comment-list').prepend(newComment);

                    // Reset the form
                    $('#comment-form')[0].reset();
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function(xhr){
                alert('Something went wrong.');
            }
        });

        return false;
    });
");
?>



</div><!-- form -->