<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/src/views/styles.css">
    <title>Wetter</title>
</head>
<?php
$decider = 1;
if(empty($wt)){
    $decider = 0;
} elseif(isset($weathplace["location"]) == null){
    $decider = 0;
} elseif($box == true){
    $decider = 2;
}
//Dieser Code hier definiert "decider" welches benutzt wird, um den Hintergrund zu ändern
//Es hat 3 stuffen für Regular, Foresight und Error
?>
<body class="<?php echo ($decider == 1 ? 'regular' : ($decider == 2 ? 'fors' : 'fumble')); ?>">
    
    <?php
    echo '<div class="ok">' .$title. '</div>'; 
    //Titel aus dem WeatherController
    
    

    echo "<br>";

    if(isset($weathplace["location"]) != null){
        $weath = $weathplace["current"];
        $weathh = $weathplace["current"];
        //prüft ob der API link valid is und setzt die Pfäde auf "current"
        //Die pfände konnen geändert werden um zwischen foresight und current wechseln zu können
        if($box == true){
            //Prüft ob foresight an ist
            $tomorrow = date("Y-m-d", strtotime("+1 day"));
            //Holt den tag
            $rounded = round(time() / 3600) * 3600;
            $roundedTime = date('H:i', $rounded);
            //Holt die Zeit
            $targetTime = $tomorrow . ' ' . $roundedTime;
            
            foreach ($weathplace["forecast"]["forecastday"] as $daytest){
            if($daytest["date"] == $tomorrow){
            $weath = $daytest["day"];
            //Definiert den Tag aus der API
            foreach ($daytest["hour"] as $wrapup){
                if($wrapup["time"] == $targetTime){
                    $weathh = $wrapup;
                    break;
                    //Definiert die Stunde aus der API
                }
            }
            echo '<div class="ok">' .$targetTime. '</div>';
            //Datum und Zeit
            echo "<br>";
            
            break;


            }
        }

        
    }
        //Hier fängt es an mit Der abbildung. "Weathplace hat immer den pfad "current"
        echo '<div class="wok">Name des Ortes:</div> <div class="ok">' .$weathplace["location"]["name"]. '</div>';
        echo '<div class="wok">Region:</div>';
        if(empty($weathplace["location"]["region"]))
            {echo '<div class="ko">Region-Information nicht in der Datenbank</div>';}
        else{echo '<div class="ok">' .$weathplace["location"]["region"]. '</div>';} 
        //Hier prüft es ob Region valid ist
        echo 'Land: <div class="ok">' .$weathplace["location"]["country"]. '</div>';
        echo '<div class="wok">Aktuelles Wetter:</div> 
        <div class="ok">' .$weath["condition"]["text"]. '</div>';
        //Weath und Weathh müssen leider 2 variabeln sein, weil ihre pfade leicht unterschied haben
        echo '<div class="wok">Temperatur:</div>
        <div class="ok">' .$weathh["temp_c"]. '</div>';
        echo '<div class="wok">gefühlte Temperatur:</div>
        <div class="ok">' .$weathh["feelslike_c"]. '</div>';
        echo '<div class="wok">Windstärke:</div>
        <div class="ok">' .$weathh["wind_kph"]. '</div>';
        echo '<div class="wok">Luftfeuchtigkeit:</div>
        <div class="ok">' .$weathh["humidity"]. '</div>';
        echo '<img src="'. $weath["condition"]["icon"] . '">';
        //Bild wird geholt
        echo "<br>";
        if(empty($weathplace["alerts"]["alert"])){
        } else{
            foreach ($weathplace["alerts"]["alert"] as $RELEASEME){
                if ($RELEASEME["headline"] != null)
                    //Hier passiert eigentlich das selbe wie bei den "weath" Variabeln
                    echo '<img src="/src/views/Warning.png">';
                    echo '<div class="RED">' .$RELEASEME["headline"]. '</div>';
                    break;
            }

        }

    }   elseif(empty($wt)){
        echo "LEER.";
        //Nachricht, wenn eingabe leer ist
    }

    
     else{
        echo "Leider ist ihr eingetragener Name nicht Valid.";
        //Nachricht, wenn eingabe invalid ist
    }

    //Schlussendlich ist unten noch die form, damit man weiterhin Orte eingeben kann, aber man kann auch zurück auf "home" gehen.
    ?>
    <br>

    <form action="/wetter" method="post">
        <input type="text" name="weathplace" placeholder="Ortsname...">
        <br>
        <input type="checkbox" name="foresight"><div class="fss">Vorhersage</div>
        <button type="submit">Suchen</button>
    </form>
    <br>
    <a href="/">Zurück</a>
    
</body>
</html>