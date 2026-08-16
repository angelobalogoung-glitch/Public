<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier le Membre - GT-tankpè</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans antialiased flex items-center justify-center min-h-screen py-8">
    <div class="bg-white p-8 rounded-xl shadow-md w-full max-w-lg border border-gray-100">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-blue-900 flex items-center">
                <i class="fa-solid fa-user-pen mr-2"></i> Modifier le Membre
            </h2>
            <a href="{{ route('admin.dashboard') }}" class="text-sm text-gray-500 hover:text-gray-700 flex items-center space-x-1">
                <i class="fa-solid fa-arrow-left"></i> <span>Retour</span>
            </a>
        </div>

        @if($errors->any())
            <div class="mb-6 p-4 bg-red-100 border-l-4 border-red-500 text-red-700 rounded shadow-sm text-sm">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.member.update', $member->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Nom et Prénom</label>
                <input type="text" name="name" value="{{ old('name', $member->name) }}" required class="mt-1 w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Identifiant (Pseudo)</label>
                    <input type="text" name="username" value="{{ old('username', $member->username) }}" required class="mt-1 w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Email de connexion</label>
                    <input type="email" name="email" value="{{ old('email', $member->email) }}" required class="mt-1 w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Montant Hebdo Réf. (FCFA)</label>
                    <input type="number" name="montant_hebdo_ref" id="montant_hebdo_ref" value="{{ old('montant_hebdo_ref', $member->montant_hebdo_ref) }}" min="50" step="50" required class="mt-1 w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Objectif Annuel (Auto)</label>
                    @php
                        $initialHebdo = old('montant_hebdo_ref', $member->montant_hebdo_ref ?? 0);
                        $initialObj = $initialHebdo * 52;
                    @endphp
                    <input type="text" id="objectif_annuel_preview" readonly class="mt-1 w-full px-3 py-2 bg-gray-100 border rounded-lg text-gray-600 font-semibold" value="{{ number_format($initialObj, 0, ',', ' ') }} FCFA">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Nouveau Mot de passe (Optionnel)</label>
                <input type="password" name="password" class="mt-1 w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="Laisser vide si inchangé">
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition mt-2">
                Mettre à jour les informations
            </button>
        </form>
    </div>

    <!-- Script de calcul dynamique de l'objectif annuel -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const hebdoInput = document.getElementById('montant_hebdo_ref');
            const objectifPreview = document.getElementById('objectif_annuel_preview');

            if(hebdoInput && objectifPreview) {
                hebdoInput.addEventListener('input', function() {
                    let val = parseFloat(this.value) || 0;
                    let total = val * 52;
                    objectifPreview.value = total.toLocaleString('fr-FR') + ' FCFA';
                });
            }
        });
    </script>
</body>
</html>