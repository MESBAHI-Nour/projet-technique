<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calcul de somme</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white p-8 rounded-xl shadow-lg text-center">

        <h1 class="text-2xl font-bold mb-6">
            Calcul de somme
        </h1>

        <p class="text-lg mb-3">
            X = <strong>{{ $x }}</strong>
        </p>

        <p class="text-lg mb-3">
            Y = <strong>{{ $y }}</strong>
        </p>

        <div class="bg-blue-100 p-4 rounded-lg mt-4">
            <p class="text-xl font-bold text-blue-700">
                Résultat : {{ $somme }}
            </p>
        </div>

    </div>

</body>
</html>