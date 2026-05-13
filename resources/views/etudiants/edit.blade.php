<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un Étudiant</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h1 class="m-0">Modifier un Étudiant</h1>
            <a href="{{ route('etudiants.index') }}" class="btn btn-outline-secondary">Retour</a>
        </div>

        @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('etudiants.update', $etudiant->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nom</label>
                    <input type="text" name="nom" class="form-control" value="{{ old('nom', $etudiant->nom) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Prénoms</label>
                    <input type="text" name="prenoms" class="form-control" value="{{ old('prenoms', $etudiant->prenoms) }}" required>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Sexe</label>
                    <select name="sexe" class="form-select">
                        <option value="" @selected(old('sexe', $etudiant->sexe) === null || old('sexe', $etudiant->sexe) === '')>—</option>
                        <option value="M" @selected(old('sexe', $etudiant->sexe) === 'M')>M</option>
                        <option value="F" @selected(old('sexe', $etudiant->sexe) === 'F')>F</option>
                    </select>
                </div>

                <div class="col-md-8 mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $etudiant->email) }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Contact</label>
                    <input type="text" name="contact" class="form-control" value="{{ old('contact', $etudiant->contact) }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Quartier</label>
                    <input type="text" name="quartier" class="form-control" value="{{ old('quartier', $etudiant->quartier) }}">
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label">Présentation</label>
                    <textarea name="presentation" class="form-control" rows="4">{{ old('presentation', $etudiant->presentation) }}</textarea>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Filière</label>
                    <select name="filiere_id" class="form-select">
                        <option value="" @selected(old('filiere_id', $etudiant->filiere_id) === null)>— Aucune —</option>
                        @foreach($filieres as $filiere)
                        <option value="{{ $filiere->id }}" @selected((string)old('filiere_id', $etudiant->filiere_id) === (string)$filiere->id)>
                            {{ $filiere->nom_filiere }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Photo actuelle</label>
                    <div class="mb-2">
                        @if(!empty($etudiant->photo))
                        <img src="{{ asset('storage/'.$etudiant->photo) }}" alt="Photo" style="width:120px;height:120px;object-fit:cover;border-radius:8px;">
                        @else
                        <span class="text-muted">Aucune</span>
                        @endif
                    </div>
                    <label class="form-label">Nouvelle photo (optionnel)</label>
                    <input type="file" name="photo" class="form-control" accept="image/*">
                </div>
            </div>

            <button type="submit" class="btn btn-success">Mettre à jour</button>
        </form>
    </div>
</body>

</html>