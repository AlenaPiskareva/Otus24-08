<?php

use Bitrix\Crm\Service\Container;
use Bitrix\Main\Loader; //класс Loader для загрузки модуля crm 

require $_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php';

/**
 * @var \CMain $APPLICATION
 */

$APPLICATION->SetTitle('Пример чтения списка контактов с помощью Фабрики'); //Фабрика нужна чтобы работать с сущностями как с объектами, то есть с разными сущностями одинаково

Loader::includeModule('crm'); //подключение функций модуля crm, они будут доступны для использования


$order = [
    'ID' => 'DESC', # or ASC
];

$filter = [
    '<=DATE_CREATE' => (new DateTime())->format('1.m.Y'), // дата создания меньше или равно (раньше) 1 марта 2026 года
];

$group = [];

$nav = false;

$select = []; //выбор полей которые будут показаны в выводе

// DealTable, CompanyTable, LeadTable, QuoteTable

// Обращение не к конкретной таблице, как в crm-contact-read-example-d7 или crm-contact-read-example-old-core

//Получаем экземпляр Service\Container
$crmServiceContainer = Container::getInstance();

//Вызвать метод getFactory (получить фабрику для работы с любой сущностью срм)
$contactFactory = $crmServiceContainer->getFactory(\CCrmOwnerType::Contact); //CCrmOwnerType - класс, который хранит в себе const разных сущностей,
                                                                            //то есть получает \CCrmOwnerType::Contact цифру 3 

$contacts = $contactFactory->getItems([
    'filter' => $filter,
    'select' => $select,
    'order' => $order,
    'group' => $group,
    'limit' => null,
    'offset' => null,
]); //Коллекция объектов, можно перебрать foreach-ем. Можно получить не только поля, но и связи с Контактом (например, Компании)

foreach ($contacts as $contact) {
    $company = $contact->getCompany();
    $contactFio = $contact->getFullName();
    echo sprintf('Компанию %s представляет менеджер %s%s', $company?->getTitle() ?? '', $contactFio, '<br>');
}

require $_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php';
