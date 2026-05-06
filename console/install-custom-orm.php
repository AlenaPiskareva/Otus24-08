<?php

/**
 * Этот кусок кода можно использовать при выполнении скриптов из-под консоли
 */

//этот скрипт может быть выполнен только в консоли
if (php_sapi_name() != 'cli') 
{
    die();
}

define("NO_KEEP_STATISTIC", true); //портал НЕ собирает инф-ию о выполненном скрипте 
define("NOT_CHECK_PERMISSIONS",true); //не проверять права доступа на выполнение
define("BX_NO_ACCELERATOR_RESET", true); //
define("BX_CRONTAB", true); //чтобы была возможность выполнять скрипт как агент
define("STOP_STATISTICS", true); //портал НЕ собирает инф-ию о выполненном скрипте 
define("NO_AGENT_STATISTIC", "Y"); //статистика запуска агентов выключена
define("DisableEventsCheck", true); //если этот запуск триггерит события, то не будет запускаться
define("NO_AGENT_CHECK", true); // не проверять запуск  агентов 

$_SERVER['DOCUMENT_ROOT'] = realpath('/home/bitrix/www');   //этот скрипт запускается из командной строки, 
                                                            //он не знает ничего о корне - нужно самостоятельно заполнять DOCUMENT_ROOT
                                                            //в realpath указан корень сайта
require_once($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php'); //подлючение ядра Битрикса, подключает prolog_before, которое позволяет подкл. методы гл. ядра, но не дисплеит верствку/шапку 

use Bitrix\Main\Entity\Base; //базовая сущность главного модуля - получает инф-ию о сущности в виде спец. объекта
                            // на этом объекте сущ-ет метод createDbTable()
use Bitrix\Main\Application; //приложения гл. модуля - для получения соединения с БД
use Otus\Orm\TeachersTable; //кастомнные таблицы
use Otus\Orm\CoursesTable; //кастомные таблицы 

$entities = [ // массив сущностей, для которых будем генерировать таблицу на основе ORM-классов
    TeachersTable::class, 
    CoursesTable::class,
];

foreach ($entities as $entity) {
    // Попытка соединение с таблицей ORM сущности
    $entityTableConnection = Application::getConnection($entity::getConnectionName());
    if (!$entityTableConnection->isTableExists($entity::getTableName())) { //если таблица НЕ существует
        $entityInstance = Base::getInstance($entity); //создан класс для каждой сущности
        $entityInstance->createDbTable(); // создание таблиц
    }
}

/**
 *  Противполножность тому, что написано в 38-45
 */
$connection = Application::getConnection(); //получаем общее соединение с БД

$tableName = 'piskareva_courses_teachers'; //имя таблицы которую хотим создать - связующее между таблицей Автор и таблицей Книга

if (!$connection->isTableExists($tableName)) { //если не существует такой таблицы, то выполнится sql-запрос 
    $connection->queryExecute("
		CREATE TABLE {$tableName} ( 
			COURSE_ID int NOT NULL,
			TEACHER_ID int NOT NULL,
			PRIMARY KEY (COURSE_ID, TEACHER_ID)
		)
	"); //$tableName - название таблицы
        //BOOK_ID столбец и AUTHOR_ID столбец
}