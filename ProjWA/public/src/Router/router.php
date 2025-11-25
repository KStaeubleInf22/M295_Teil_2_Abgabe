<?php

class Router{

    //Der Router braucht etwas,
    //wo er festgelegte Routes speichern kann
    private $routes = [];

    //Wir legen eine Funktion add fest, damit wir Routes
    //hinzufügen können

    public function add($method, $path, $controllerAction){
        //Die Funktion macht nichts anderes als ein neues
        //Elemnt in das Array $routes zu speichern
        $this->routes[$method][$path] = $controllerAction;
    }
    //Ausserdem benötige ich um Routenparameter festlegen
    //zu können eine Funktion formatRoute
    private function formatRoute($route) {
    // wir lassen REGEX drüber laufen und
    // extrahieren die Routenparameter
    $route = preg_replace('/\{([^\/]+)\}/', '(?P<$1>[^/]+)', $route);
        return "#^$route$#";
        //z.B. /user/{id}/details --> {id} wird herausgefiltert
        // und in einen regulären Ausdruck umgewandelt
    }

    // Main-Funktion des Routers
    // Diese entscheidet, welche aufgerufen wird
    // und welcher Controller und welche Action ausgeführt wird
    public function dispatch() {
        // Wir holen die Methode mit welcher angefragt wird
        $method = $_SERVER['REQUEST_METHOD'];
        // Wir holen den Pfad der angefangen wird
        $path = $_SERVER['REQUEST_URI'];

        // Jetzt muss ich prüfen, welche Route ich
        // aufgerufen habe und ob so eine Route in meinem
        // Array $routes existiert
        // Zuerst greife ich auf die Methode zu die verwendet
        // wurde und schaue, pb diese Methode überhaupt
        // in einem Array $routes existiert
        // Wenn nein, verwende ich ein leeres Array, damit kein Fehkler
        // entsteht resp. die 404-Seite angezeigt werden kann

        foreach($this->routes[$method] ?? [] as $route => $controllerAction){
            // Jetzt benötigen wir die erste Anweisung, ob eine Route zutrifft
            // auf das was eingegeben wurde
            if(preg_match($this->formatRoute($route), $path, $matches)){
                // Wenn das passt, dann möchte ich das erste der drei Elemente aus dem Array haben
                array_shift($matches);
                // in $matches wird der Routenparameter gespeichert
                // z.B. bei /user/{id}/details --> id=5 --> $matches = [5]

                // list ist eine Methode. Ich kann variabeln speichern als wären es Arrays
                // Wir splitten den controleaction String auf dem @ Zeichen
                // Welche wir bei der add Funktion verwendet haben
                list($class, $action) = explode('@', $controllerAction);
                // Jetzt überprüfen wir, ob die Klasse und die Methode existieren
                if(class_exists($class) && method_exists($class, $action)){
                    return call_user_func_array([new $class, $action], array_slice($matches, 1));
                }
            }
        }
        http_response_code(404);
        echo "404 - Seite nicht gefunden";
    }
}
?>