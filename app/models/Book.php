<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\behaviors\BlameableBehavior;

/**
 * Book model
 *
 * @property integer $id
 * @property string $title
 * @property string $author
 * @property string $description
 * @property integer $created_at
 * @property integer $updated_at
 * @property integer $created_by
 */
class Book extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%books}}';
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            TimestampBehavior::class,
            [
                'class' => BlameableBehavior::class,
                'createdByAttribute' => 'created_by',
                'updatedByAttribute' => false,
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title', 'author'], 'required'],
            [['title', 'author'], 'string', 'max' => 255],
            ['description', 'string', 'max' => 1000],
            [['created_at', 'updated_at', 'created_by'], 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Название',
            'author' => 'Автор',
            'description' => 'Описание',
            'created_at' => 'Создана',
            'updated_at' => 'Обновлена',
            'created_by' => 'Создал',
        ];
    }

    /**
     * Relation to User
     */
    public function getCreator()
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }

    /**
     * Fields for API response
     */
    public function fields()
    {
        return [
            'id',
            'title',
            'author',
            'description',
            'created_at',
            'updated_at',
        ];
    }
}

