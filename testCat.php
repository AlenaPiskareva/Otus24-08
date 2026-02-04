<?php

use Bitrix24\Bitrix24;
use Bitrix24\Presets\Scope;
use Bitrix24\Presets\Common;
use Bitrix24\Exceptions\Bitrix24Exception;

try {
    // Создаём объект Bitrix24
    $b24 = new Bitrix24();

    // Устанавливаем входящий вебхук
    $b24->setWebhook('https://cz54708.tw1.ru/rest/1/t8kvjn4p0jciyi38/');

    // Пример: получаем список товаров
    $result = $b24->call('crm.product.list', [
        'filter' => ['>PRICE' => 1000],
        'select' => ['ID', 'NAME', 'PRICE']
    ]);

    echo '<pre>';
    print_r($result);
    echo '</pre>';

} catch (Bitrix24Exception $e) {
    echo 'Ошибка Bitrix24 SDK: ' . $e->getMessage();
} catch (Exception $e) {
    echo 'Ошибка PHP: ' . $e->getMessage();
}

?>