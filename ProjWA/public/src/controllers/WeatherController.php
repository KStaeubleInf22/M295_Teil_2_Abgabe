<?php 

require_once ("src/controllers/BaseController.php");
require_once ("src/models/WeatherModel.php");

class WeatherController extends BaseController{
    public function home(): void{

        $this->view('home', ['title' => 'Die K.A.S Wetter App', 'ReadME' => 'Diese Website ist meine selbsterstellte Website für das Modul 295. Mit dieser Website kann man das Wetter von diverses Orten auf der Welt angegeben bekommen. Es werden Viele daten über die Wettersituation des Ortes angegeben. Warnungen werden angezeigt, sowohl hat man auch die möglichkeit, einen Tag in die Zukunft zu schauen. Alles was man machen muss, um auf diese Informationen zu zu greifen, ist einen validen Ort unten im Eingabefeld einzutippen und abzuschicken. Dann wird man auf Die Wetteranzeige gebracht.']);
    }
    //Text fürs home
    

        public function showWeather(): void{
        $WeatherModel = new WeatherModel();
        $Weathery = preg_replace('/\s+/', '_',trim(strip_tags($_POST['weathplace'])));
        $data = $WeatherModel->getWeatherData("http://api.weatherapi.com/v1/forecast.json?key=b18be38e673140179cb71659251811&q=$Weathery&days=2&aqi=no&alerts=yes");
        $BoxData = isset($_POST['foresight']);
        //Hier wird die eingabe gereinigt und in die API reingepackt, Der Foresight bool wird auch untersucht
        //Wie es funktioniert, ist dass der Wert vorerst geprüft wird, bevor es in den Link gepackt wird. Wenn es eine valide JSON file gibt, welche mit dem link korrespondiert, Dann kann die benutzt werden
        //Mit hilfe von Pfäden, kann man dann, die gewünschten Daten benutzen und aufzeigen.
        $this->view('wetter', ['title' => "Suchergebnis für: $Weathery",'box' => $BoxData, 'wt' => $Weathery, 'weathplace' => $data]);
        //Die daten werden an "/Wetter" geschickt
 }
}

 


?>