<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

$APPLICATION->SetTitle('Вывод связанных полей');
$APPLICATION->SetAdditionalCSS('/doctors/style.css');


use Otus\Models\Lists\DoctorsPropertyValuesTable as DoctorsTable;
//use Otus\Models\Lists\ProceduresPropertyValuesTable as ProceduresTable;

//массивы для Врачей и Процедур
$doctors = [];
$procedures = [];


$selectDoctor= $_GET['doctor']; 

// получаем список записей из инфоблока Врачи в виде массива
$doctors = DoctorsTable::getList([       
		'select'=>[
          'NAME'=>'ELEMENT.NAME',
          'LAT'=>'LATINITSA',
      ]
  ])->fetchAll();


  // получаем список записей из инфоблока Процедуры в виде массива
$procedures = DoctorsTable::getList([       
		'select'=>[
          'PROCEDURE_NAME'=>'PROCEDURE_ELEMENT_NAME',
      ],
        'filter'=>[
            '=LATINITSA'=>$selectDoctor,
        ],
  ])->fetchAll();

?> 

<?php if (empty($selectDoctor)): ?>
    <h2>Выберите врача</h2>
    <?foreach ($doctors as $doctorItem):?>
        <a class="doctor" href="?doctor=<?=$doctorItem['LAT']?>"><?=$doctorItem['NAME']?></a>
    <?endforeach;?>

<?php elseif (!(empty($selectDoctor))): ?>
    <h2>Процедуры</h2>

    <?php if ($procedures): ?>
        <ul>
            <?php foreach ($procedures as $procedure): ?>s
                <?foreach ($procedure['PROCEDURE_NAME'] as $procedureName): ?>
                    <li><?=$procedureName?></li>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>У этого врача нет процедур</p>
    <?php endif; ?>

<?php endif; ?>