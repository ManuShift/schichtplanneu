<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>


<header class="h-25 bg-blue-900">
    <h1 class="text-center p-9 text-white font-bold">Steve's Verein</h1>
</header>

<nav class="grid grid-cols-4 bg-blue-900 text-white text-center font-bold p-4">
    <div> <a href="/" class="hover:bg-blue-700 p-4">Startseite</a> </div>
    <div> <a href="/mitmachen" class="hover:bg-blue-700 p-4">Mitmachen</a> </div>
    <div> <a href="/veranstaltungen" class="hover:bg-blue-700 p-4">Veranstaltungen</a> </div>
    <div> <a href="/infos" class="hover:bg-blue-700 p-4">Infos</a> </div>
</nav>

<main>


    {{$slot}}

</main>

<footer class="grid grid-cols-3 p-8 text-white bg-blue-800">
    <div id="adresse">Vorstand Stefan Stumpf <br> Steveverein e.V <br> Stevestraße 21 <br> 2603 Stevelingen <br> Deutschland </div>

    <div id="kontakt"> Telefon 0123 12345678 <br> E-Mail steve-verein@kultur.de </div>

    <div>
        <p>Social Media</p>
        <a href="https://www.instagram.com/"> <img src="pics/instagram-logo.png" alt="Instagram Logo"></a>
        <a href="https://www.facebook.com/"> <img src="pics/facebook-logo.png" alt="facebook Logo"></a>
        <a href="https://www.tiktok.com/"> <img src="pics/tiktok-logo.png" alt="Tiktok Logo"></a>
    </div>

</footer>


</body>
</html>
