<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

$APPLICATION->SetTitle('Вывод данных');

use Bitrix\Main\Loader;
use Otus\Orm\CourseTable;

Loader::includeModule('iblock');

$iblockId = 23;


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


$elementIds = [];

foreach ($courses as $course) {
    if (!empty($course['IBLOCK_ELEMENT_ID'])) {
        $elementIds[] = $course['IBLOCK_ELEMENT_ID'];
    }
}

$elementIds = array_unique($elementIds);


$entity = \Bitrix\Iblock\Iblock::wakeUp($iblockId)->getEntityDataClass();

$elements = [];

if (!empty($elementIds)) {
    $elements = $entity::getList([
        'filter' => ['=ID' => $elementIds],
        'select' => [
            'ID',
            'NAME',
            'SPECIALIZATION', //
        ],
    ])->fetchAll();
}


$specializationMap = [];

foreach ($elements as $el) {
    $specializationMap[$el['ID']] = $el['SPECIALIZATION'];
}

?>

<h1>Список курсов</h1>

<?php foreach ($courses as $course): ?>
    <div style="margin-bottom:20px; padding:10px; border:1px solid #ccc;">

        <b>Курс:</b> <?=$course['TITLE']?><br>

        <b>Описание:</b> <?=$course['DESCRIPTION']?><br><br>

        <b>Преподаватель:</b>
        <?=$course['TEACHER_FIRST_NAME']?> 
        <?=$course['TEACHER_SECOND_NAME']?> 
        <?=$course['TEACHER_LAST_NAME']?><br>

        <b>Опыт преподавания:</b> <?=$course['TEACHER_EXPERIENCE']?> лет<br>

        <b>Специализация:</b>
        <?=$specializationMap[$course['IBLOCK_ELEMENT_ID']] ?? 'не указана'?><br>

    </div>
<?php endforeach; ?>

<?php require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php"); ?>