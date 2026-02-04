<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

$APPLICATION->SetTitle('Вывод связанных полей');

use Bitrix\Main\Loader; //подключение класса Loader из пр-ва имен
use Bitrix\Main\Iblock; //подключение класса Iblock из пр-ва имен
Loader::includeModule('iblock'); //подключение модуля ИБ

$iblockId = 16; //ID ИБ
$iblockElementId = 29;

// Получить элементы списка
/*$arrFilter = ['IBLOCK_ID' => $iblockId, 'ACTIVE' => 'Y'];
$arrSelect = ['ID', 'NAME', 'PROPERTY_CITY']; //Обязательно PROPERTY_ перед названием свойства
$res = CIBlockElement::GetList([], $arrFilter, false, [], $arrSelect); //сохраняется объект
while($arFields = $res->fetch()){ //вызов метода fetch() у объекта $res
    dump($arFields);
}*/

// Создание новой записи в инфоблоке (списке) через CIBlockElement
/*$arrElemProps = [
    'CITY' => 'Moscow',
];
$arIblockFields = [
    'IBLOCK_ID' => $iblockId,
    'NAME' => 'Test NEW',
    'PROPERTY_VALUES' => $arrElemProps
];

$objIblockElement = new \CIBlockElement();
$objIblockElement->Add($arIblockFields);*/

//ORM с использованием Element{код инфоблока}Table
//Element{код инфоблока}Table - метод позволяет сохранить в переменную коллекцию
//объектов (элементов инфоблока)
//get list
$elements = \Bitrix\Iblock\Elements\ElementCarTable::getList( //Car - симв. код API инфоблока
    [
        'select' => ['NAME','CITY'], //имя свойства
    ]
)->fetchCollection();

foreach ($elements as $element){
    dump('NAME - '.$element->getName());
    dump('CITY - '.$element->getCity()->getValue());
}

// query - метод позволяет строить более гибкие и сложные запросы для выборки данных данных через ORM
// получение через метод query списка элементов
/*$elements = \Bitrix\Iblock\Elements\ElementCarTable::query() // car - cимвольный код API инфоблока
    ->addSelect('NAME')
    ->addSelect('CITY') // имя свойства 
    ->addSelect('ID')
    ->fetchCollection();

foreach ($elements as $key => $item) {
    dump($item->getName().' '.$item->getModel()->getValue()); // получение значения свойства City
    $value = $item->getModel()->getValue();
    
    if($value == 'Moscow'){
            $item->setModel('Moscow Never Sleep'); // изменение значения свойства City
            $item->save(); // сохранение данных
    }
}
*/
?>