<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite(['ressource/css/app.css','ressource/js/app.js'])
</head>
<body class="bggray-100 min-hscreen flex items-center justify-center">
    <div class="bg-white p-8 rounded-x1 shadow-lg text-center">
        <h1 class="text-2x1 font-bold mb-6">Calcul de somme</h1>
        <p class="text-lg mb-3">X=<strong>{{$x}}</strong></p>
        <p class="text-lg mb-3">Y=<strong>{{$y}}</strong></p>
        <div class="bg-blue-100 p-4 rounded-lg mt-4">
            <p class="text-x1 font-bold text-blue-700">Resultats=<strong>{{$somme}}</strong></p>
        </div>
    </div>
</body>
</html>