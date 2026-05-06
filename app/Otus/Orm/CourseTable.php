<?php

namespace Otus\Orm;

use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\IntegerField; //целочисленный
use Bitrix\Main\ORM\Fields\StringField; //строковый
use Bitrix\Main\ORM\Fields\TextField; //текстовый
use Bitrix\Main\ORM\Fields\Relations\ManyToMany; //тип для связи многие ко многом
use Bitrix\Main\ORM\Fields\Validators\LengthValidator; //кастомный валидатор, чтобы 
use LengthException;

class CourseTable extends DataManager
{
    public const COURSE_MINIMAL_DESCRIPTION_LENGTH = 30; //для валидации описания курса

    public static function getTableName(): string
    {
        return 'piskareva_course'; 
    }

/*Для того, чтобы создать колонки их нужно писать в нужном порядке в массив в 
возвращаемую функцию getMap() 
Каждый столбец будет назван так, как передано в конструктор класса
Можно так: 
$idField = (new IntegerField('ID'))
                ->configurePrimary()
                ->configureAutocomplete();
return [
        $idField, 
        ]

*/

    public static function getMap(): array
    {
        return [
            (new IntegerField('ID'))
                ->configurePrimary() //функция
                ->configureAutocomplete(),

            (new StringField('TITLE'))
                ->configureRequired()
                ->configureSize(255),

            (new IntegerField('DURATION')),

            (new TextField('DESCRIPTION', [
                'validation' => [__CLASS__, 'validateDescription'], //в этом же классе на методе validateDescription, см. ниже public static function validateDescription()
            ])),

            (new ManyToMany('TEACHERS', TeacherTable::class)) //поле типа ManyToMany, TEACHERS - его название как к нему можно обратиться в коде; ссылается на класс  TeacherTable::class
                ->configureTableName('piskareva_course_teachers') //таблица, хранящая инф. о связи, piskareva_course_teachers - название таблицы
                ->configureLocalPrimary('ID', 'COURSE_ID') // ключ, кот. хранит инф. об ID текущей таблицы
                ->configureRemotePrimary('ID', 'TEACHER_ID'), //какой ключ в таблице хранит инф. о TEACHER_ID
        ];
    }

    public static function validateDescription()
    {
        return [
            new LengthValidator(self::COURSE_MINIMAL_DESCRIPTION_LENGTH), //возьми значение константы COURSE_MINIMAL_DESCRIPTION_LENGTH из текущего класса
        ];
    }
    
    /* Можно написать проще

    public static function validateDescription()
    {
        return [
            new LengthValidator(30),
        ];
    }*/

}
