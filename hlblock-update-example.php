<?php

use Bitrix\Main\Loader;
use Bitrix\Highloadblock\HighloadblockTable;

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php';

/**
 * @global \CMain $APPLICATION
 */

$APPLICATION->SetTitle('Пример обновления hlblock');
Loader::includeModule('highloadblock');

$pantoneColorsHlInfo = HighloadblockTable::getList([
    'filter' => [
        'NAME' => 'PantoneColors',
    ],
])->fetch();

$entity = HighloadblockTable::compileEntity($pantoneColorsHlInfo); //объект сущности
$hlBlockEntityClassName = $entity->getDataClass();

// ИЛИ \PantoneColorsTable::getList();
$addResult = $hlBlockEntityClassName::update( 6, [
    'UF_COLOR_PANTONE_CODE' => '11С',
    'UF_NAME' => 'Cool Gray',
    'COLOR_HEX_CODE' => '505457',
    'UF_XML_ID' => 'some_code',
]);

if ($addResult->isSuccess()) {
    echo 'Обновлен элемент с ID = ' . $addResult->getId();
}

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php';