<?php

use Bitrix\Main\Loader;
use Bitrix\Highloadblock\HighloadblockTable;

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php';

/**
 * @global \CMain $APPLICATION
 */

$APPLICATION->SetTitle('Пример удаления из hlblock-а');
Loader::includeModule('highloadblock');

$pantoneColorsHlInfo = HighloadblockTable::getList([
    'filter' => [
        'NAME' => 'PantoneColors',
    ],
])->fetch();

$entity = HighloadblockTable::compileEntity($pantoneColorsHlInfo); //объект сущности
$hlBlockEntityClassName = $entity->getDataClass();

// ИЛИ \PantoneColorsTable::getList();
$addResult = $hlBlockEntityClassName::delete(1);

if ($addResult->isSuccess()) {
    echo 'Удален элемент';
}

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php';