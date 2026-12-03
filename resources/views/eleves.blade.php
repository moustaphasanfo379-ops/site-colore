<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion des élèves</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; max-width: 1000px; }
        h1, h2 { margin: 24px 0 10px; }
        section { border: 1px solid #000; padding: 16px; margin-bottom: 20px; }
        label { display: block; margin-top: 10px; }
        input, select { padding: 6px; width: 100%; max-width: 320px; box-sizing: border-box; }
        button { padding: 8px 16px; margin-top: 14px; cursor: pointer; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #000; padding: 6px 8px; text-align: left; font-size: 14px; }
                .erreur { border: 1px solid #000; padding: 10px; margin: 10px 0; }
        .stats span { display: inline-block; border: 1px solid #000; padding: 8px 16px; margin-right: 8px; }
    </style>
</head>
<body>

@php
    $total = \App\Models\Eleve::count();
    $garcons = \App\Models\Eleve::where('sexe', 'M')->count();
    $filles = \App\Models\Eleve::where('sexe', 'F')->count();

@endphp

<h1>Gestion des élèves</h1>

<div class="stats">
    <span>Total : {{ $total }}</span>
    <span>Garçons : {{ $garcons }}</span>
    <span>Filles : {{ $filles }}</span>
</div>

@if(session('success'))
    <div class="erreur">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div class="erreur">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<section>
    <h2>Nouvel élève</h2>
    <form action="{{ route('eleves.store') }}" method="POST">
        @csrf
        <label>Matricule *
            <input type="text" name="matricule" value="{{ old('matricule') }}" required>
        </label>
        <label>Nom *
            <input type="text" name="nom" value="{{ old('nom') }}" required>
        </label>
        <label>Prénom *
            <input type="text" name="prenom" value="{{ old('prenom') }}" required>
        </label>
        <label>Date de naissance *
            <input type="date" name="date_naissance" value="{{ old('date_naissance') }}" required>
        </label>
        <label>Sexe *
            <select name="sexe" required>
                <option value="" disabled selected></option>
                <option value="M" @selected(old('sexe') == 'M')>Masculin</option>
                <option value="F" @selected(old('sexe') == 'F')>Féminin</option>
            </select>
        </label>
        <label>Classe * (ex : 6ème A)
            <input type="text" name="classe" value="{{ old('classe') }}" required>
        </label>
        <label>Email
            <input type="email" name="email" value="{{ old('email') }}">
        </label>
        <label>Téléphone
            <input type="text" name="telephone" value="{{ old('telephone') }}">
        </label>
        <label>Adresse
            <input type="text" name="adresse" value="{{ old('adresse') }}">
        </label>
        <button type="submit">Enregistrer l'élève</button>
        <button type="reset">Effacer</button>
    </form>
</section>

<section>
    <h2>Liste des élèves ({{ $eleves->total() }})</h2>
    <input type="text" id="recherche" placeholder="Rechercher...">
    <table id="tableEleves">
        <thead>
            <tr>
                <th>Matricule</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Naissance</th>
                <th>Sexe</th>
                <th>Classe</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Adresse</th>
            </tr>
        </thead>
        <tbody>
            @forelse($eleves as $eleve)
                <tr>
                    <td>{{ $eleve->matricule }}</td>
                    <td>{{ $eleve->nom }}</td>
                    <td>{{ $eleve->prenom }}</td>
                    <td>{{ \Carbon\Carbon::parse($eleve->date_naissance)->format('d/m/Y') }}</td>
                    <td>{{ $eleve->sexe == 'M' ? 'Garçon' : 'Fille' }}</td>
                    <td>{{ $eleve->classe }}</td>
                    <td>{{ $eleve->email ?: '—' }}</td>
                    <td>{{ $eleve->telephone ?: '—' }}</td>
                    <td>{{ $eleve->adresse ?: '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="9">Aucun élève enregistré.</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $eleves->links() }}
</section>

<script>
    // Recherche
    document.getElementById('recherche').addEventListener('input', function () {
        var mot = this.value.toLowerCase();
        document.querySelectorAll('#tableEleves tbody tr').forEach(function (l) {
            l.style.display = l.innerText.toLowerCase().includes(mot) ? '' : 'none';
        });
    });

</script>
</body>
</html>