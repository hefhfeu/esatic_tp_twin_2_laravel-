<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une Filière</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-4">
        <h1>Ajouter une Filière</h1>

        @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('filieres.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nom de la filière</label>
                <input type="text" name="nom_filiere" class="form-control" value="{{ old('nom_filiere') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description_filiere" class="form-control" rows="3">{{ old('description_filiere') }}</textarea>
            </div>

            <button type="submit" class="btn btn-success">Enregistrer</button>
            <a href="{{ route('filieres.index') }}" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
</body>

</html>