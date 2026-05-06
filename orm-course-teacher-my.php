<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

$APPLICATION->SetTitle('Вывод данных');

use Bitrix\Main\Loader;
use Bitrix\Main\Entity\ReferenceField;
use Bitrix\Main\DB\SqlExpression;
use Bitrix\Iblock\ElementPropertyTable;
use Bitrix\Iblock\PropertyTable;
use Otus\Orm\CourseTable;


Loader::includeModule('iblock');




//getList - без инфоблока
/*
$courses = CourseTable::getList([
    'select' => [
        'ID',
        'TITLE',
        'DESCRIPTION',

        'TEACHER_ID' => 'TEACHERS.ID',
        'TEACHER_FIRST_NAME' => 'TEACHERS.FIRST_NAME',
        'TEACHER_SECOND_NAME' => 'TEACHERS.SECOND_NAME',
        'TEACHER_LAST_NAME' => 'TEACHERS.LAST_NAME',
        'TEACHER_EXPERIENCE' => 'TEACHERS.EXPERIENCE',
        'IBLOCK_ELEMENT_ID' => 'TEACHERS.IBLOCK_ELEMENT_ID',
    ],
])->fetchAll();
?>*/


$iblockId = 23;

$property = PropertyTable::getList([
    'filter' => [
        '=IBLOCK_ID' => $iblockId,
        '=CODE' => 'SPECIALIZATION'
    ]
])->fetch();

$propertyId = (int)$property['ID'];

//ORM запрос
$query = CourseTable::query();

$query->setSelect([
    'ID',
    'TITLE',
    'DESCRIPTION',

    'TEACHER_ID' => 'TEACHERS.ID',
    'TEACHER_FIRST_NAME' => 'TEACHERS.FIRST_NAME',
    'TEACHER_SECOND_NAME' => 'TEACHERS.SECOND_NAME',
    'TEACHER_LAST_NAME' => 'TEACHERS.LAST_NAME',
    'TEACHER_EXPERIENCE' => 'TEACHERS.EXPERIENCE',

    'TEACHER_SPECIALIZATION' => 'SPECIALIZATION_PROP.VALUE',
]);


$query->registerRuntimeField(
    'SPECIALIZATION_PROP',
    new ReferenceField(
        'SPECIALIZATION_PROP',
        ElementPropertyTable::class,
        [
            '=this.TEACHERS.IBLOCK_ELEMENT_ID' => 'ref.IBLOCK_ELEMENT_ID',
            '=ref.IBLOCK_PROPERTY_ID' => new SqlExpression('?i', $propertyId),
        ],
        ['join_type' => 'left']
    )
);


$courses = $query->fetchAll();
?>

<h1>Список курсов</h1>



<?php foreach ($courses as $course):?>
    <div style='display: flex; flex-direction: column; margin-bottom:20px; padding:10px;'>
        <b>Курс: </b><?=$course['TITLE']?>
        <b>Описание курса: </b><?=$course['DESCRIPTION']?>
        <b>Преподаватель: </b>
        <?=$course['TEACHER_FIRST_NAME']?>
        <?=$course['TEACHER_SECOND_NAME']?>
        <?=$course['TEACHER_LAST_NAME']?>
        <b>Опыт преподавания в годах: </b><?=$course['TEACHER_EXPERIENCE']?>
        <b>Специализация преподавателя: </b><?=$course['TEACHER_SPECIALIZATION']?>
    </div>
<?endforeach?>

<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");