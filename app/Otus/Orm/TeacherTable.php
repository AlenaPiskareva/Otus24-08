<?php

namespace Otus\Orm;

use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\IntegerField;
use Bitrix\Main\ORM\Fields\StringField;
use Bitrix\Main\ORM\Fields\Relations\ManyToMany;

class TeacherTable extends DataManager
{
    public static function getTableName(): string
    {
        return 'piskareva_teachers';
    }

    public static function getMap(): array
    {
        return [
            (new IntegerField('ID'))
                ->configurePrimary()
                ->configureAutocomplete(),


            (new StringField('FIRST_NAME'))
                ->configureRequired()
                ->configureSize(100),

            (new StringField('LAST_NAME'))
                ->configureRequired()
                ->configureSize(100),

            (new StringField('SECOND_NAME'))
                ->configureSize(100),

            (new IntegerField('EXPERIENCE')),

            new IntegerField('IBLOCK_ELEMENT_ID'),

            (new ManyToMany('COURSE', CourseTable::class))
                ->configureTableName('piskareva_course_teachers')
                ->configureLocalPrimary('ID', 'TEACHER_ID')
                ->configureRemotePrimary('ID', 'COURSE_ID'),
        ];
    }
}
