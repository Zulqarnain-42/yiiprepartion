<?php
/* @var $this SiteController */
/* @var $model ContactForm */
/* @var $form CActiveForm */

$this->pageTitle=Yii::app()->name . ' - Blogs';
$this->breadcrumbs=array(
	'Blogs',
);
?>

<h1>Daily Blogs</h1>

<p>Welcome to the blogs section. Here you can find the latest articles and updates.</p>

<h1>Blogs</h1>

<ul>
    <?php foreach ($listblogs as $blog): ?>
        <li>
            <h2>
                <?php 
                    // Create a URL to the single blog view page with blog id as param
                    echo CHtml::link(
                        CHtml::encode($blog->title),
                        array('site/view', 'id' => $blog->id)
                    );
                ?>
            </h2>

            <input type="hidden" name="blog_id[]" value="<?php echo CHtml::encode($blog->id); ?>" />

            <p style="display: -webkit-box; -webkit-line-clamp: 4; -webkit-box-orient: vertical; overflow: hidden;">
                <?php echo CHtml::encode($blog->content); ?>
            </p>

            <small>Posted on: <?php echo CHtml::encode(date('F j, Y', strtotime($blog->created_at))); ?></small>
        </li>
    <?php endforeach; ?>
</ul>
