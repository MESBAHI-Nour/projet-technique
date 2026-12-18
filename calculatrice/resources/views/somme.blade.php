<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculatrice</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white p-8 rounded-xl shadow-lg w-96">

        <h1 class="text-2xl font-bold text-center mb-6">Calcul de somme</h1>

        <form action="{{ route('somme.calculer') }}" method="POST">
            @csrf

            <label class="block mb-2 font-medium">Valeur de X</label>
            <input type="number" step="any" name="x" value="{{ old('x', $x ?? '') }}"
                class="w-full border rounded-lg p-2 mb-4" required>
            @error('x') <p class="text-red-500 text-sm mb-2">{{ $message }}</p> @enderror

            <label class="block mb-2 font-medium">Valeur de Y</label>
            <input type="number" step="any" name="y" value="{{ old('y', $y ?? '') }}"
                class="w-full border rounded-lg p-2 mb-4" required>
            @error('y') <p class="text-red-500 text-sm mb-2">{{ $message }}</p> @enderror

            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">
                Calculer
            </button>
        </form>

        @isset($somme)
            <div class="mt-6 p-4 bg-green-100 rounded-lg text-center">
                <p class="font-medium">Résultat :</p>
                <p class="text-2xl font-bold text-green-700">{{ $x }} + {{ $y }} = {{ $somme }}</p>
            </div>
        @endisset

    </div>

</body>
</html>