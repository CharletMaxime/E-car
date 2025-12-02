<?php

    use Controller\Router\Router;

    error_reporting(E_ERROR | E_PARSE);
    ini_set('display_errors', '1');

// use class namespace
    require_once 'Psr4AutoloaderClass.php';
    require_once './vendor/autoload.php';

    // autoloader
    $loader = new Psr4AutoloaderClass();
    $loader -> register();
    $loader -> addNamespace('\Controller', 'controller');
    $loader -> addNamespace('\Controller\Router', 'Controller/Router');
    $loader -> addNamespace('\Model', 'Model');
    $loader -> addNamespace('\View', 'View');
    $loader -> addNamespace('\Components', 'View/Components');
    $loader -> addNamespace("\League\Plates", 'Vendor/Plates/src');
    $loader -> addNamespace('\Public\img', 'Public/img');
    $loader -> addNamespace('\Database', 'Framework/Database');
    $loader -> addNamespace('\Config', 'Config');
    $loader -> addNamespace('\Model\Interfaces\InterfacesDAO', 'Model/Interfaces/InterfacesDAO');
    $loader -> addNamespace('\Model\Interfaces\InterfacesDAO', 'Model/Interfaces/InterfacesDAO');
    $loader -> addNamespace('\Injector', 'Injector');
    $loader -> addNamespace('\Test', 'Test');
    $loader -> addNamespace('\Service', 'Service');
    session_start();
    $router = new Router("action");
    $router -> routing($_GET, $_POST);

