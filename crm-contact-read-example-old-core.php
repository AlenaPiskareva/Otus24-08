<?php

use Bitrix\Main\Loader; //класс Loader для загрузки модуля crm 

require $_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php';

/**
 * @var \CMain $APPLICATION
 */

$APPLICATION->SetTitle('Пример чтения списка контактов Старое ядро');

Loader::includeModule('crm'); //подключение функций модуля crm, они будут доступны для использования


$order = [
    'ID' => 'DESC', # or ASC
];

$filter = [
    '>=DATE_CREATE' => (new DateTime())->format('1.m.Y'), // дата создания меньше или равно (раньше) 1 марта 2026 года
];

$group = false;

$nav = false;

$select = [
    'ID',
    'NAME',
    'LAST_NAME',
    'SECOND_NAME',
    'UF_CRM_CONTACT_TELEGRAM',
]; //выбор полей которые будут показаны в выводе

// CCrmDeal,CCrmLead,CCrmCompany,CCrmQuote

$rawContacts = \CCrmContact::GetListEx($order, $filter, $group, $nav, $select); //функция для чтения информации из списка контактов
                                                                                //Ex для чтения дополнительных полей UF_CRM_CONTACT_TELEGRAM 
$contacts = [];
while ($contact = $rawContacts->Fetch()) {
    $contacts[] = $contact;
}

dump($contacts);

require $_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php';
