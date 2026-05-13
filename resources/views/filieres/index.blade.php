<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Filières</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h1 class="m-0">Filières</h1>
            <a href="{{ route('etudiants.index') }}" class="btn btn-outline-primary">Étudiants</a>
        </div>

        <div class="mb-3">
            <a href="{{ route('filieres.create') }}" class="btn btn-success">+ Ajouter une filière</a>
        </div>

        @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nom</th>
                        <th>Description</th>
                        <th style="width:180px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($filieres as $filiere)
                    <tr>
                        <td>{{ $filiere->nom_filiere }}</td>
                        <td>{{ $filiere->description_filiere ?? '—' }}</td>
                        <td style="white-space:nowrap;">
                            <a href="{{ route('filieres.edit', $filiere->id) }}" class="btn btn-sm btn-primary">Modifier</a>
                            <form action="{{ route('filieres.destroy', $filiere->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette filière ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">Aucune filière</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>