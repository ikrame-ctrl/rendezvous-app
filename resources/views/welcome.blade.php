<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marko Web - Accueil</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">
    
    <!-- Barre de navigation -->
    <nav class="bg-white shadow-md p-4 flex justify-between items-center">
        <!-- Logo -->
        <div class="flex items-center">
            <img src="{{ asset('images/logo.jpg') }}" alt="Logo Marko Web" class="h-20 mr-8">
        </div>
        <ul class="flex gap-6 text-lg">
            <li><a href="/" class="hover:text-blue-500">Accueil</a></li>
            <li><a href="/register" class="hover:text-blue-500">Prendre un rendez-vous</a></li>
            <li><a href="#services" class="hover:text-blue-500">Services</a></li>
            <li><a href="#contact" class="hover:text-blue-500">Contact</a></li>
            <li><a href="/login" class="hover:text-blue-500">Connexion</a></li>
        </ul>
    </nav>

    <!-- Section principale -->
    <section class="text-center py-20 bg-blue-100">
        <h1 class="text-4xl font-bold text-blue-800 mb-4">Bienvenue chez WebMarko</h1>
        <p class="text-xl max-w-2xl mx-auto mb-6">
            Nous sommes spécialisés dans la création de sites web modernes et performants pour entreprises et particuliers.
        </p>
        <a href="/register" class="bg-blue-600 text-white px-6 py-3 rounded-full hover:bg-blue-700 transition">
            Prendre un rendez-vous
        </a>
    </section>

    <!-- Section services -->
    <section id="services" class="bg-white py-16">
        <div class="max-w-6xl mx-auto text-center">
            <h2 class="text-3xl font-semibold text-gray-800 mb-6">Nos Services</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-blue-50 p-6 rounded-lg shadow-md">
                    <h3 class="text-xl font-bold text-blue-600 mb-4">Création de sites web</h3>
                    <p class="text-gray-600">Des sites modernes, rapides et adaptés à vos besoins.</p>
                </div>
                <div class="bg-blue-50 p-6 rounded-lg shadow-md">
                    <h3 class="text-xl font-bold text-blue-600 mb-4">Optimisation SEO</h3>
                    <p class="text-gray-600">Améliorez votre visibilité sur les moteurs de recherche.</p>
                </div>
                <div class="bg-blue-50 p-6 rounded-lg shadow-md">
                    <h3 class="text-xl font-bold text-blue-600 mb-4">Maintenance</h3>
                    <p class="text-gray-600">Assurez le bon fonctionnement de votre site en tout temps.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Section contact -->
    <section id="contact" class="bg-gray-100 py-16">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-3xl font-semibold text-gray-800 mb-6">Contactez-nous</h2>
            <p class="text-lg text-gray-600 mb-4">📧 Email : contact@markoweb.com</p>
            <p class="text-lg text-gray-600">📞 Téléphone : +212 6 61 51 11 83</p>
        </div>
    </section>

    <!-- Pied de page -->
    <footer class="bg-gray-800 text-white py-4 text-center">
        &copy; 2025 Marko Web. Tous droits réservés.
    </footer>
</body>
</html>