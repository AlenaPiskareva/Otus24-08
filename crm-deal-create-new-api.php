<?php
require $_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php';

$APPLICATION->SetTitle('Создание сделки через фабрику и объект операции');

use Bitrix\Crm\Service\Container;
use Bitrix\Main\Loader;


if (!Loader::includeModule('crm')){
    return;
}

$dealFactory =  Container::getInstance()->getFactory(\CCrmOwnerType::Deal); // получили Фабрику сделок
//$newDealItem хранит инф-ию о еще не созданной сделке
$newDealItem = $dealFactory->createItem([
    'TITLE' => 'Тестовая сделка через Фабрику', // тут заполненные поля сделки
]); //пустая "коробка" и поместить в переменную $newDealItem
//$newDealItem->set('TITLE', 'Тестовая сделка через Фабрику');
#$newDealItem->save(); сохранение без проверки в БД, то есть проигнорируются обязательные поля; не проверит права доступа и не запустит обработчик событий

$dealAddOperation = $dealFactory->getAddOperation($newDealItem); //записывает список данных в $dealAddOperation
$addResult = $dealAddOperation->launch();
echo sprintf('Создана сделка под названием "%s" с ID = %d', $newDealItem->getTitle(), $newDealItem->getId());


require $_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php';