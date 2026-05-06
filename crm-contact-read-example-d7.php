<?php

use Bitrix\Crm\ContactTable;
use Bitrix\Main\Loader; //класс Loader для загрузки модуля crm 

require $_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php';

/**
 * @var \CMain $APPLICATION
 */

$APPLICATION->SetTitle('Пример чтения списка контактов D7');

Loader::includeModule('crm'); //подключение функций модуля crm, они будут доступны для использования


$order = [
    'ID' => 'DESC', # or ASC
];

$filter = [
    '>=DATE_CREATE' => (new DateTime())->format('1.m.Y'), // дата создания меньше или равно (раньше) 1 марта 2026 года
];

$group = [];

$nav = false;

$select = [
    'ID',
    'NAME',
    'LAST_NAME',
    'SECOND_NAME',
    'UF_CRM_CONTACT_TELEGRAM',
]; //выбор полей которые будут показаны в выводе

// CCrmDeal,CCrmLead,CCrmCompany,CCrmQuote

$rawContacts = ContactTable::getList([
    'filter' => $filter,
    'select' => $select,
    'order' => $order,
    'group' => $group,
    'limit' => null,
    'offset' => null,
]);

$contacts = [];
while ($contact = $rawContacts->fetch()) {
    $contacts[] = $contact;
}

dump($contacts);

require $_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php';
