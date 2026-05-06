<?php

$eventManager = \Bitrix\Main\EventManager::getInstance();

/**
 * Доступны OnBeforeAdd, OnAfterAdd, OnBeforeUpdate, OnAfterUpdate
 */

$eventManager->addEventHandler('', 'PantoneColorsOnBeforeAdd', [
    'HighloadEvents', // класс-нейм с обработчиками событий 
    'beforeAdd',
]);

class HighloadEvents
{
    public static function beforeAdd (\Bitrix\Main\Entity\Event $event): \Bitrix\Main\Entity\EventResult
    {
        $params = $event->getParameters(); // событие, которое будет выполняться по заполнению hlblock-а
        $params['fields']['UF_NAME'] = !isset($params['fields']['UF_COLOR_PANTONE_CODE']) 
            ? $params['fields']['UF_NAME'] :
            'ЦВЕТ ПАНТОНА: ' . $params['fields']['UF_NAME']; //если НЕ заполнен UF_COLOR_PANTONE_CODE, то оставляем как есть,
                                                            // иначе добавляем префикс "ЦВЕТ ПАНТОНА:"

        $result = new \Bitrix\Main\Entity\EventResult(\Bitrix\Main\Entity\EventResult::SUCCESS); //new создает объект класса, \Bitrix\Main\Entity\EventResult - имя класса 
        $result->modifyFields($params['fields']);
        $event->getEntity()->cleanCache(); // сбрасывать кэш после создания элемента
        return $result;
    }
}