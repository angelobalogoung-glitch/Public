<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - GT-tankpè</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans antialiased">

    <!-- Navbar -->
    <nav class="bg-blue-900 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <i class="fa-solid fa-church text-2xl text-yellow-400"></i>
                <span class="text-xl font-bold tracking-wide">GT-tankpè <span class="text-xs bg-blue-700 px-2 py-1 rounded text-yellow-300">Admin</span></span>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.export.pdf', ['date' => $date ?? date('Y-m-d')]) }}" 
                   target="_blank" 
                   class="bg-yellow-600 hover:bg-yellow-700 text-white text-sm font-semibold px-3 py-2 rounded-lg transition flex items-center space-x-2">
                    <i class="fa-solid fa-file-pdf"></i> <span>PDF du Dimanche</span>
                </a>
                <form action="{{ route('admin.backup') }}" method="GET">
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-3 py-2 rounded-lg transition flex items-center space-x-2">
                        <i class="fa-solid fa-download"></i> <span>Sauvegarde</span>
                    </button>
                </form>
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

        @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 p-4 bg-red-100 border-l-4 border-red-500 text-red-700 rounded shadow-sm text-sm">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Cartes Statistiques Globales -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase">Total Global Collecté</p>
                    <h3 class="text-3xl font-extrabold text-blue-900 mt-1">{{ number_format($totalGlobalCollecte ?? 0, 0, ',', ' ') }} FCFA</h3>
                </div>
                <div class="bg-blue-50 p-4 rounded-full text-blue-600"><i class="fa-solid fa-wallet text-2xl"></i></div>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase">Objectif Annuel Global</p>
                    <h3 class="text-3xl font-extrabold text-gray-800 mt-1">{{ number_format($totalObjectifs ?? 0, 0, ',', ' ') }} FCFA</h3>
                </div>
                <div class="bg-yellow-50 p-4 rounded-full text-yellow-600"><i class="fa-solid fa-bullseye text-2xl"></i></div>
            </div>
        </div>

        <!-- Actions Rapides -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-10">
            
            <!-- Formulaire Ajouter un Membre -->
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center space-x-2">
                    <i class="fa-solid fa-user-plus text-blue-600"></i> <span>Enregistrer un nouveau membre</span>
                </h3>
                <form action="{{ route('admin.member.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nom et Prénom</label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="mt-1 w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="ex: Jean Dupont">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Identifiant (Pseudo)</label>
                            <input type="text" name="username" value="{{ old('username') }}" required class="mt-1 w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="ex: G-TJean">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Email de connexion</label>
                            <input type="email" name="email" value="{{ old('email') }}" required class="mt-1 w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="ex: jean@gmail.com">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Montant Hebdo Réf. (FCFA)</label>
                            <input type="number" name="montant_hebdo_ref" id="montant_hebdo_ref" value="{{ old('montant_hebdo_ref', 200) }}" min="50" step="50" required class="mt-1 w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Objectif Annuel (Auto)</label>
                            <input type="text" id="objectif_annuel_preview" readonly class="mt-1 w-full px-3 py-2 bg-gray-100 border rounded-lg text-gray-600 font-semibold" value="10 400 FCFA">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Mot de passe initial</label>
                        <input type="password" name="password" required class="mt-1 w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="ex: secret123">
                    </div>
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition">
                        Ajouter le membre
                    </button>
                </form>
            </div>

            <!-- Formulaire Enregistrer un Versement -->
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex flex-col justify-between">
                <div>
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center space-x-2">
                        <i class="fa-solid fa-hand-holding-dollar text-green-600"></i> <span>Enregistrer une cotisation (Dimanche)</span>
                    </h3>
                    <form action="{{ route('admin.contribution.store') }}" method="POST" id="contributionForm" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Sélectionner le Membre</label>
                            <select name="user_id" required class="mt-1 w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                                <option value="">-- Choisir un membre --</option>
                                @foreach($members->sortBy('name') as $m)
                                    <option value="{{ $m->id }}">{{ $m->name }} ({{ $m->username }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Montant donné (FCFA)</label>
                                <input type="number" name="amount" min="50" step="50" required class="mt-1 w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="ex: 200">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Date du Dimanche</label>
                                <input type="date" name="collection_date" value="{{ $date ?? date('Y-m-d') }}" required class="mt-1 w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Notes / Remarque (Optionnel)</label>
                            <input type="text" name="notes" class="mt-1 w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="ex: RAS">
                        </div>
                        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg transition">
                            Enregistrer le versement
                        </button>
                    </form>
                </div>

                <!-- Bouton Fin d'enregistrement -->
                <div class="mt-6 pt-4 border-t border-gray-100">
                    <button type="button" onclick="if(confirm('Voulez-vous clôturer la session de saisie ?')) { alert('Session de saisie clôturée avec succès !'); window.location.reload(); }" class="w-full bg-gray-800 hover:bg-gray-900 text-white font-semibold py-2 px-4 rounded-lg transition flex items-center justify-center space-x-2">
                        <i class="fa-solid fa-circle-check text-green-400"></i> <span>Fin d'enregistrement (Clôturer la session)</span>
                    </button>
                </div>
            </div>

        </div>

        <!-- SECTION : Filtrage et Décompte par Date (Dimanche) -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mb-8">
            <form action="{{ route('admin.dashboard') }}" method="GET" class="flex flex-col md:flex-row items-center justify-between gap-4">
                <h3 class="text-lg font-bold text-gray-800 flex items-center space-x-2">
                    <i class="fa-solid fa-calendar-day text-blue-600"></i>
                    <span>Décompte des versements du : {{ \Carbon\Carbon::parse($date ?? date('Y-m-d'))->format('d/m/Y') }}</span>
                </h3>
                <div class="flex items-center space-x-2">
                    <input type="date" name="date" value="{{ $date ?? date('Y-m-d') }}" class="px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-semibold transition">
                        Afficher ce dimanche
                    </button>
                </div>
            </form>
        </div>

        <!-- Tableau des Versements spécifiques de la date sélectionnée -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-10">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                <h3 class="font-bold text-gray-800">Détails des personnes ayant payé à cette date</h3>
                <span class="text-sm font-bold text-green-600">Total collecté ce jour : {{ number_format($totalJour ?? 0, 0, ',', ' ') }} FCFA</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-600 text-xs uppercase font-semibold">
                            <th class="px-6 py-3">Membre</th>
                            <th class="px-6 py-3">Montant Versé</th>
                            <th class="px-6 py-3">Notes / Remarque</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @forelse($contributionsDuJour ?? [] as $item)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-bold text-gray-800">
                                    {{ $item->user->name ?? 'Membre inconnu' }} 
                                    <span class="text-xs text-gray-500 font-normal">({{ $item->user->username ?? '' }})</span>
                                </td>
                                <td class="px-6 py-4 text-green-600 font-bold">{{ number_format($item->amount, 0, ',', ' ') }} FCFA</td>
                                <td class="px-6 py-4 text-gray-500 text-sm">{{ $item->notes ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-8 text-center text-gray-500">Aucun versement enregistré pour cette date précise.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Liste Globale des Membres -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex flex-col md:flex-row justify-between items-center gap-4">
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Suivi global des cotisations des membres</h3>
                    <span class="text-sm text-gray-500">{{ count($members) }} membres enregistrés (Triés de A à Z)</span>
                </div>
                <!-- Barre de recherche dynamique -->
                <div class="w-full md:w-72">
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                            <i class="fa-solid fa-search"></i>
                        </span>
                        <input type="text" id="searchMember" placeholder="Rechercher un membre..." class="w-full pl-10 pr-4 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse" id="membersTable">
                    <thead>
                        <tr class="bg-gray-50 text-gray-600 text-xs uppercase font-semibold">
                            <th class="px-6 py-3">Membre</th>
                            <th class="px-6 py-3">Réf. Hebdo</th>
                            <th class="px-6 py-3">Total Versé (Global)</th>
                            <th class="px-6 py-3">Objectif Annuel</th>
                            <th class="px-6 py-3">Progression</th>
                            <th class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm" id="membersBody">
                        @forelse($members->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE) as $member)
                            @php
                                $totalVersé = $member->contributions_sum_amount ?? 0;
                                $pourcentage = $member->objectif_annuel > 0 ? min(100, round(($totalVersé / $member->objectif_annuel) * 100)) : 0;
                            @endphp
                            <tr class="hover:bg-gray-50 transition member-row">
                                <td class="px-6 py-4 member-name">
                                    <div class="font-bold text-gray-800">{{ $member->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $member->email }} ({{ $member->username }})</div>
                                </td>
                                <td class="px-6 py-4 font-semibold text-blue-600">{{ number_format($member->montant_hebdo_ref, 0, ',', ' ') }} FCFA</td>
                                <td class="px-6 py-4 font-bold text-green-600">{{ number_format($totalVersé, 0, ',', ' ') }} FCFA</td>
                                <td class="px-6 py-4 text-gray-600">{{ number_format($member->objectif_annuel, 0, ',', ' ') }} FCFA</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-full bg-gray-200 rounded-full h-2.5 w-24">
                                            <div class="bg-blue-600 h-2.5 rounded-full" style="width: {{ $pourcentage }}%"></div>
                                        </div>
                                        <span class="text-xs font-semibold text-gray-600">{{ $pourcentage }}%</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right space-x-2 flex justify-end items-center">
                                    <!-- Bouton Modifier -->
                                    <a href="{{ route('admin.member.edit', $member->id) }}" class="bg-blue-100 hover:bg-blue-600 text-blue-600 hover:text-white p-2 rounded-lg transition text-xs font-semibold flex items-center space-x-1">
                                        <i class="fa-solid fa-pen-to-square"></i> <span>Modifier</span>
                                    </a>
                                    <!-- Bouton Supprimer -->
                                    <form action="{{ route('admin.member.destroy', $member->id) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer ce membre ?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-100 hover:bg-red-600 text-red-600 hover:text-white p-2 rounded-lg transition text-xs font-semibold flex items-center space-x-1">
                                            <i class="fa-solid fa-trash"></i> <span>Supprimer</span>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">Aucun membre enregistré pour le moment.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- Scripts de validation, calcul auto et recherche -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Validation des dimanches sans décalage de fuseau horaire
            function blockNonSundays(e) {
                if (e.target.value) {
                    const parts = e.target.value.split('-');
                    if (parts.length === 3) {
                        const year = parseInt(parts[0], 10);
                        const month = parseInt(parts[1], 10) - 1;
                        const dayNum = parseInt(parts[2], 10);
                        const selectedDate = new Date(year, month, dayNum);
                        
                        if (selectedDate.getDay() !== 0) {
                            alert("Veuillez sélectionner uniquement un dimanche.");
                            e.target.value = "";
                        }
                    }
                }
            }

            const filterDateInput = document.querySelector('input[name="date"]');
            const contribDateInput = document.querySelector('input[name="collection_date"]');
            
            if(filterDateInput) filterDateInput.addEventListener('change', blockNonSundays);
            if(contribDateInput) contribDateInput.addEventListener('change', blockNonSundays);

            // Calcul dynamique de l'objectif annuel dans le formulaire d'ajout
            const hebdoInput = document.getElementById('montant_hebdo_ref');
            const objectifPreview = document.getElementById('objectif_annuel_preview');

            if(hebdoInput && objectifPreview) {
                // Initialisation au chargement
                let initialVal = parseFloat(hebdoInput.value) || 0;
                objectifPreview.value = (initialVal * 52).toLocaleString('fr-FR') + ' FCFA';

                hebdoInput.addEventListener('input', function() {
                    let val = parseFloat(this.value) || 0;
                    let total = val * 52;
                    objectifPreview.value = total.toLocaleString('fr-FR') + ' FCFA';
                });
            }

            // Barre de recherche en temps réel sur les membres
            const searchInput = document.getElementById('searchMember');
            if(searchInput) {
                searchInput.addEventListener('keyup', function() {
                    let query = this.value.toLowerCase().trim();
                    let rows = document.querySelectorAll('.member-row');

                    rows.forEach(row => {
                        let text = row.innerText.toLowerCase();
                        if(text.includes(query)) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    });
                });
            }
        });
    </script>

</body>
</html>