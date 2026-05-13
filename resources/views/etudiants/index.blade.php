<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Étudiants</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h1 class="m-0">Étudiants</h1>
            <div class="d-flex gap-2">
                <a href="{{ route('filieres.index') }}" class="btn btn-outline-primary">Filières</a>
                <a href="{{ route('etudiants.create') }}" class="btn btn-success">+ Ajouter</a>
            </div>
        </div>

        @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Photo</th>
                        <th>Nom</th>
                        <th>Prénoms</th>
                        <th>Email</th>
                        <th>Contact</th>
                        <th>Filière</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($etudiants as $etudiant)
                    <tr>
                        <td style="width:90px;">
                            @if(!empty($etudiant->photo))
                            <img src="{{ asset('storage/'.$etudiant->photo) }}" alt="Photo" style="width:70px;height:70px;object-fit:cover;border-radius:8px;">
                            @else
                            <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>{{ $etudiant->nom }}</td>
                        <td>{{ $etudiant->prenoms }}</td>
                        <td>{{ $etudiant->email }}</td>
                        <td>{{ $etudiant->contact ?? '—' }}</td>
                        <td>
                            {{ $etudiant->filiere->nom_filiere ?? '—' }}
                        </td>
                        <td style="white-space:nowrap;">
                            <a href="{{ route('etudiants.edit', $etudiant->id) }}" class="btn btn-sm btn-primary">Modifier</a>
                            <form action="{{ route('etudiants.destroy', $etudiant->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cet étudiant ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Aucun étudiant</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>