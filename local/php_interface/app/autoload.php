<?php

spl_autoload_register(function ($className) {
    if(!str_contains($className, 'Otus')){
        return;
    }

    $classPath = str_replace('\\', '/', $className);
    $file = __DIR__."/$classPath.php";
    //pr( $file);
    if (file_exists($file)) {
        include_once $file;
    }
});
