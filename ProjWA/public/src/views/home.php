<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/src/views/styles.css">
    <title>Website</title>
</head>
<body class="body">
    <?php
    echo '<div class="titles">' .$title. '</div>';
    echo "<br>";
    echo '<div class="rms">' .$ReadME. '</div>';  
    //Titel und ReadMe vom WeatherController
    echo "<br><br>";
    //Die Form die benutzt wird, um die Daten vom Home zu extrahieren, um sie dann im WeaterController zu verarbeiten.
    ?>
    <form action="/wetter" method="post">
        <input type="text" name="weathplace" placeholder="Ortsname...">
        <br>
        <input type="checkbox" name="foresight"> <div class="fs">Vorhersage</div>
        <button type="submit">Suchen</button>
    </form>
 
    
</body>
</html>