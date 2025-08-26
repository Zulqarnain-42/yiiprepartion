<?php

class ProductForm extends CActiveRecord
{
    public $id;
	public $name;
	public $description;
	public $price;

    public function tableName()
    {
        return 'products'; // your DB table name
    }

	public function rules()
	{
		return array(
			array('name, description, price', 'required'),
			array('price', 'numerical', 'integerOnly'=>true),
		);
	}

    public static function model($className=__CLASS__)
    {
        return parent::model($className);
    }

    public function attributeLabels()
    {
        return array(
            'name'=>'Product Name',
            'description'=>'Product Description',
            'price'=>'Product Price',
        );
    }

    public static function loadOrCreate($id = null)
    {
        if ($id !== null) {
            $model = self::model()->findByPk($id);
            if ($model === null) {
                throw new CHttpException(404, 'Product not found.');
            }
            return $model;
        }
        return new self;
    }

}