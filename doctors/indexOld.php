<?

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle('Врачи');

/*use Otus\Models\Lists\DoctorsPropertyValuesTable as DoctorsTable;
use Otus\Models\Lists\ProceduresPropertyValuesTable as ProceduresTable;*/

use Otus\Models\Lists\DoctorsPropertyValuesTable as DoctorsTable;

//массивы для сохранения полученных данных
$doctors = [];
$doctor = [];
$procedures = [];

$path = trim($_GET['path'],'/');
$action = '';
$doctorName = '';


$doctors = DoctorsTable::query()
->setSelect([
	'NAME',
	'PROCEDURE.ELEMENT.NAME',
    'LATINITSA',
])
->setFilter([
	'ACTIVE' => 'Y', // если указать id доктора, то будут только его процедуры 'ID' => $docId
])
->fetchCollection();


foreach ($doctors as $doctor) {
	foreach ($doctor->getProcedure()->getAll() as $proc){
			$procedures[] = [
				'name' => $proc->getElement()->getName()
	];
	}
}

dump($procedures);

?>

<section>

</section>


<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");
?>
