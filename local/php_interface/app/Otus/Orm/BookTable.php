<?php

namespace Otus\Orm;

use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\IntegerField; //целочисленный
use Bitrix\Main\ORM\Fields\StringField; //строковый
use Bitrix\Main\ORM\Fields\TextField; //текстовый
use Bitrix\Main\ORM\Fields\DateField; //простая дата
use Bitrix\Main\ORM\Fields\Relations\ManyToMany; //тип для связи многие ко многом
use Bitrix\Main\ORM\Fields\Validators\LengthValidator; //кастомный валидатор, чтобы 
use LengthException;

class BookTable extends DataManager
{
    public const BOOK_MINIMAL_DESCRIPTION_LENGTH = 30;

    public static function getTableName(): string
    {
        return 'aholin_book';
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

            (new IntegerField('YEAR', [
                'validation' => [__CLASS__, 'validateYear'],
            ])),//->addValidator(__CLASS__, 'validateYear'),

            (new IntegerField('PAGES')),

            (new TextField('DESCRIPTION', [
                'validation' => [__CLASS__, 'validateDescription'], //в этом же классе на методе validateDescription, см. ниже public static function validateDescription()
            ])),

            (new DateField('PUBLISH_DATE'))->configureDefaultValue((new \DateTime())->format('d.m.Y')),

            (new ManyToMany('AUTHORS', AuthorTable::class)) //поле типа ManyToMany, AUTHORS - его название как к нему можно обратиться в коде; ссылается на класс  AuthorTable::class
                ->configureTableName('aholin_book_author') //таблица, хранящая инф. о связи, aholin_book_author - название таблицы
                ->configureLocalPrimary('ID', 'BOOK_ID') // ключ, кот. хранит инф. об ID текущей таблицы
                ->configureRemotePrimary('ID', 'AUTHOR_ID'), //какой ключ в таблице хранит инф. о AUTHOR_ID
        ];
    }

    public static function validateDescription()
    {
        return [
            new LengthValidator(self::BOOK_MINIMAL_DESCRIPTION_LENGTH), //возьми значение константы BOOK_MINIMAL_DESCRIPTION_LENGTH из текущего класса
        ];
    }
    
    /* Можно написать проще

    public static function validateDescription()
    {
        return [
            new LengthValidator(30),
        ];
    }*/

    public static function validateYear() // свой валидатор
    {
        return [
            function ($value) {
                if ($value < 0) {
                    return 'Год не должен быть меньше 0';
                } elseif ($value > 3000) {
                    return 'Год не должен быть больше 3000';
                } else {
                    return true;
                }
            }
        ];
    }
}
