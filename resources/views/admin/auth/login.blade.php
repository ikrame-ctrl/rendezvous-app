<!-- filepath: resources/views/admin/auth/login.blade.php -->
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Administrateur de connexion</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss/dist/tailwind.min.css">
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded shadow-md w-full max-w-md">
         <div class="flex justify-center mb-6">
            <img src="{{ asset('images/logo.jpg') }}" alt="Logo Société" class="h-16 w-auto">
        </div>

        <h2 class="text-2xl font-bold mb-6 text-center">Administrateur de connexion</h2>
        @if($errors->any())
            <div class="mb-4 text-red-600 text-center">
                {{ $errors->first() }}
            </div>
        @endif
        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf
            <input type="email" name="email" placeholder="E-mail" class="border rounded px-3 py-2 mb-4 w-full" required>
            <input type="password" name="password" placeholder="Mot de passe" class="border rounded px-3 py-2 mb-4 w-full" required>
            <button type="submit" class="w-full bg-indigo-600 text-white px-4 py-2 rounded">Se connecter</button>
        </form>
    </div>
</body>
</html>