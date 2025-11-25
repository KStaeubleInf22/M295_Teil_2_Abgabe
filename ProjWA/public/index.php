<?php
// Einbinden der Router_Klasse
require_once ("src/Router/router.php");
require_once ("src/controllers/WeatherController.php");
// Erstellen einer neuen Router-Instanz
$router = new Router();
// Wir fügen eine neue Route hinzu
$router->add( 'GET', '/', 'WeatherController@home');
$router->add( 'POST', '/wetter', 'WeatherController@showWeather');
$router->dispatch();