<?php
    require('Router.php');

    $router = new Router();

    session_start();

    $router->get("/", function () {
        require('index.html');
        exit;
    });

    $router->get("/home", function () {
        if  (!key_exists("Logged", $_SESSION) || $_SESSION["Logged"] == false){
            echo "<h1>Exiting ...</h1>";
        } else if ($_SESSION["Logged"] == true){
             require('home.html');
        } else {
            echo "<h1>Exiting ...</h1>" ;
        }
    });

    $router->post('/', function () {
        if ($_POST["name"] == "Ahmed" && $_POST["password"] == "123") {
            $_SESSION["Logged"] = true; 
        } else {
            $_SESSION["Logged"] = false;
        }
        header("Location: /home");
        exit;
    });

?>