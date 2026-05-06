<?php
require $_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php';

$APPLICATION->SetTitle('Изменение сделки через фабрику и объект операции');

use Bitrix\Crm\Service\Container;
use Bitrix\Main\Loader;


if (!Loader::includeModule('crm')){
    return;
}

$dealId = 11;
$dealFactory =  Container::getInstance()->getFactory(\CCrmOwnerType::Deal); // получили Фабрику сделок
//$newDealItem хранит инф-ию о еще не созданной сделке
$newDealItems = $dealFactory->getItems([
    'filter' => [
        '=ID' => $dealId,
    ],
    'select' => [
        'ID', 'TITLE', 
    ],
]);
//Если select ограничен набором полей, то не надо переживать, что остальные поля при сохранении удалятся
foreach ($newDealItems as $dealItem){
    $dealItem->set('TITLE', sprintf('OTUS - %s', $dealItem->getTitle()));
    $dealItem->save();
}


/*
$dealUpdateOperation = $dealFactory->getUpdateOperation($newDealItem); //записывает список данных в $dealAddOperation
$addResult = $dealUpdateOperation->launch(); // запуск процесса
echo sprintf('Изменена сделка под названием "%s" с ID = %d', $newDealItem->getTitle(), $newDealItem->getId());
*/

require $_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php';