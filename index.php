<?php

    session_start();
    date_default_timezone_set('America/Sao_Paulo');

    require('vendor/autoload.php');
    
    define('INCLUDE_PATH_STATIC','http://localhost/desenvolvimento-web-20-/projeto-rede-social-20-/DankiCode/Views/pages/');
    define('INCLUDE_PATH','http://localhost/desenvolvimento-web-20-/projeto-rede-social-20-/');
    
    $app = new DankiCode\Application();
    $app->run();

?>