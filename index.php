<?php
require __DIR__ . '/../vendor/autoload.php';

use Carbon\Carbon;

echo Carbon::now()->setTimeZone('Europe/Paris')->toDateTimeString();


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API TMDB</title>
</head>
<body>
    <div id="star-wars-3"></div>

    <script>
        function fetchStarWars3() {
            return fetch("https://api.themoviedb.org/3/movie/1895?api_key=bb07fc57748ccb3bda0d738aa2e3bb4f&language=fr-FR").then(response => response.json())
        }

        async function displayStarWars3() {
            const data = await fetchStarWars3()
            document.getElementById('star-wars-3').innerHTML = `
            <h1>${data.title}</h1>
            <img src="https://image.tmdb.org/t/p/w500${data.poster_path}" alt="${data.title}" />
            `
        }

        displayStarWars3()
    </script>
</body>
</html>