<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Espace - GT-tankpè</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans antialiased">

    <!-- Navbar -->
    <nav class="bg-blue-900 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <i class="fa-solid fa-church text-2xl text-yellow-400"></i>
                <span class="text-xl font-bold tracking-wide">GT-tankpè <span class="text-xs bg-blue-700 px-2 py-1 rounded text-yellow-300">Membre</span></span>
            </div>
            <div class="flex items-center space-x-4">
                <div class="text-sm hidden sm:block">
                    Connecté : <span class="font-semibold text-yellow-300">{{ Auth::user()->name }}</span>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-sm font-semibold px-3 py-2 rounded-lg transition flex items-center space-x-2">
                        <i class="fa-solid fa-right-from-bracket"></i> <span>Déconnexion</span>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Contenu Principal -->
    <div class="max-w-7xl mx-auto px-4 py-8">

        <!-- En-tête de bienvenue -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-gray-800">Bienvenue, {{ $member->name }} !</h1>
                <p class="text-sm text-gray-500 mt-1">Consultez ici l'évolution de vos cotisations pour la tontine de l'église.</p>
            </div>
            <div class="bg-blue-50 px-4 py-2 rounded-lg border border-blue-100 text-blue-800 text-sm font-semibold">
                Identifiant : {{ $member->username }}
            </div>
        </div>

        <!-- Cartes Statistiques du Membre -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase">Mon Engagement Hebdo</p>
                    <h3 class="text-2xl font-extrabold text-blue-900 mt-1">{{ number_format($member->montant_hebdo_ref, 0, ',', ' ') }} FCFA</h3>
                </div>
                <div class="bg-blue-50 p-4 rounded-full text-blue-600"><i class="fa-solid fa-calendar-week text-xl"></i></div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase">Total Versé</p>
                    <h3 class="text-2xl font-extrabold text-green-600 mt-1">{{ number_format($totalVersé, 0, ',', ' ') }} FCFA</h3>
                </div>
                <div class="bg-green-50 p-4 rounded-full text-green-600"><i class="fa-solid fa-wallet text-xl"></i></div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase">Objectif Annuel</p>
                    <h3 class="text-2xl font-extrabold text-gray-800 mt-1">{{ number_format($member->objectif_annuel, 0, ',', ' ') }} FCFA</h3>
                </div>
                <div class="bg-yellow-50 p-4 rounded-full text-yellow-600"><i class="fa-solid fa-bullseye text-xl"></i></div>
            </div>
        </div>

        <!-- Barre de Progression Globale -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mb-8">
            <div class="flex justify-between items-center mb-2">
                <span class="text-sm font-bold text-gray-700">Progression de votre objectif annuel</span>
                <span class="text-sm font-extrabold text-blue-600">{{ $pourcentage }}%</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-4">
                <div class="bg-blue-600 h-4 rounded-full transition-all duration-500" style="width: {{ $pourcentage }}%"></div>
            </div>
            <p class="text-xs text-gray-500 mt-2">Votre objectif est calculé sur la base de 52 dimanches à raison de {{ number_format($member->montant_hebdo_ref, 0, ',', ' ') }} FCFA par semaine.</p>
        </div>

        <!-- Historique des Cotisations du Membre -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                <h3 class="text-lg font-bold text-gray-800">Historique de vos versements</h3>
                <span class="text-sm text-gray-500">{{ count($contributions) }} versements enregistrés</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-600 text-xs uppercase font-semibold">
                            <th class="px-6 py-3">Date du Dimanche</th>
                            <th class="px-6 py-3">Montant Versé</th>
                            <th class="px-6 py-3">Notes / Remarques</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @forelse($contributions as $item)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-medium text-gray-800">
                                    <i class="fa-regular fa-calendar text-blue-500 mr-2"></i> {{ \Carbon\Carbon::parse($item->collection_date)->format('d / m / Y') }}
                                </td>
                                <td class="px-6 py-4 font-bold text-green-600">
                                    + {{ number_format($item->amount, 0, ',', ' ') }} FCFA
                                </td>
                                <td class="px-6 py-4 text-gray-500">
                                    {{ $item->notes ?? 'Aucune remarque' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-8 text-center text-gray-500">
                                    Vous n'avez pas encore de versements enregistrés pour le moment.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</body>
</html>