<?php
require $_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php';

$APPLICATION->SetTitle('Удаление сделки через фабрику и объект операции');

use Bitrix\Crm\Service\Container;
use Bitrix\Main\Loader;


if (!Loader::includeModule('crm')){
    return;
}

$dealId = 11;
$dealFactory =  Container::getInstance()->getFactory(\CCrmOwnerType::Deal); // получили Фабрику сделок
//$newDealItem хранит инф-ию о еще не созданной сделке
$newDealItem = $dealFactory->getItem($dealId);
//$newDealItem->delete(); быстрое удаление
$getDeleteOperation = $dealFactory->getDeleteOperation($newDealItem); //записывает список данных в $dealAddOperation
$deleteResult = $getDeleteOperation->launch(); // запуск процесса
dump($deleteResult);


require $_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php';