<?php

    /*
    NeuWiki - By xSurden 
    */

    // Suppressing the error
    ini_set('display_errors', 0);

    // Loading required definitions & load composer
    define("WEBROOT", __DIR__ . "/..");
    define("WEBSTART", microtime(true));
    require WEBROOT . "/vendor/autoload.php";

    
    // Check if maintenance is enabled..
    if (file_exists(WEBROOT . "/server/maintenance.php")) {
        die("Application in maintenance mode");
    }


    /*
    Start of the nice application
    */
    use App\Web\Router;
    new Router();

?>