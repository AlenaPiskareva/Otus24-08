<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

$APPLICATION->SetTitle('Вывод данных');

use Bitrix\Main\Loader;
use Otus\Orm\CourseTable;
use Otus\Orm\TeacherTable;

Loader::includeModule('iblock');

// 1. Получаем данные из ORM
$result = CourseTable::getList([
    'select' => [
        'ID',
        'TITLE',
        'DESCRIPTION',

        'TEACHER_ID' => 'TEACHERS.ID',
        'TEACHER_FIRST_NAME' => 'TEACHERS.FIRST_NAME',
        'TEACHER_SECOND_NAME' => 'TEACHERS.SECOND_NAME',
        'TEACHER_LAST_NAME' => 'TEACHERS.LAST_NAME',
        'IBLOCK_ELEMENT_ID' => 'TEACHERS.IBLOCK_ELEMENT_ID',
    ],
]);

echo "<h1>Список курсов</h1>";

while ($row = $result->fetch()) {

    echo "<div style='margin-bottom:20px; padding:10px; border:1px solid #ccc'>";
    
    echo "<b>Курс:</b> {$row['TITLE']}<br>";
    echo "<b>Описание:</b> {$row['DESCRIPTION']}<br>";
    echo "<b>Преподаватель:</b> {$row['TEACHER_NAME']}<br>";

    // 2. Получаем инфоблок + свойства
    if ($row['IBLOCK_ELEMENT_ID']) {

        $res = CIBlockElement::GetList(
            [],
            ['ID' => $row['IBLOCK_ELEMENT_ID']],
            false,
            false,
            ['ID', 'NAME']
        );

        if ($ob = $res->GetNextElement()) {

            $fields = $ob->GetFields();
            $props = $ob->GetProperties();

            echo "<b>Элемент инфоблока:</b> " . $fields['NAME'] . "<br>";

            echo "<b>Свойства:</b><br>";

            foreach ($props as $prop) {
                echo $prop['NAME'] . ": " . $prop['VALUE'] . "<br>";
            }
        }
    }

    echo "</div>";
}