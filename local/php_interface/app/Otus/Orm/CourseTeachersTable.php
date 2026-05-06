<?php

namespace Otus\Orm;

use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\IntegerField;
use Bitrix\Main\ORM\Fields\Relations\Reference;

class CourseTeachersTable extends DataManager
{
    public static function getTableName()
    {
        return 'piskareva_course_teachers';
    }

    public static function getMap(): array
    {
        return [
       
            (new IntegerField('COURSE_ID'))
                ->configurePrimary(),
            new Reference(
                'COURSE',
                'Otus\Orm\CourseTable',
                ['=this.COURSE_ID' => 'ref.ID']
            ),

            (new IntegerField('TEACHER_ID'))
                ->configurePrimary(),
            new Reference(
                'TEACHER',
                'Otus\Orm\TeacherTable',
                ['=this.TEACHER_ID' => 'ref.ID']
            )
        ];
    }
}
