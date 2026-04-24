@extends('template')

@section('main')
    <main class="container my-5 text-center">
        <h2 class="mb-4">Gestion des Utilisateurs</h2>

        @if (isset($errors) && $errors->any())
            <div class="alert alert-danger text-start">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="d-flex justify-content-between mb-3">
            <h5 class="text-muted">Liste des membres TechFinder</h5>
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#createBtn">
                Ajouter un utilisateur
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Code</th>
                        <th>Nom & Prénom</th>
                        <th>Login</th>
                        <th>Rôle</th>
                        <th>État</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($utilisateurs_list as $user)
                        <tr>
                            <td><span class="badge bg-secondary">{{ $user->code_user }}</span></td>
                            <td>{{ $user->nom_user }} {{ $user->prenom_user }}</td>
                            <td>{{ $user->login_user }}</td>
                            <td>
                                <span class="badge {{ $user->role_user == 'admin' ? 'bg-danger' : ($user->role_user == 'technicien' ? 'bg-info' : 'bg-primary') }}">
                                    {{ ucfirst($user->role_user) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $user->etat_user == 'actif' ? 'bg-success' : 'bg-warning' }}">
                                    {{ $user->etat_user }}
                                </span>
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $user->code_user }}">
                                    Modifier
                                </button>

                                <form action="{{ route('web.utilisateurs.destroy', $user->code_user) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cet utilisateur ?')">
                                        Supprimer
                                    </button>
                                </form>

                                <div class="modal fade" id="editModal{{ $user->code_user }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content text-start">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Modifier : {{ $user->login_user }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form action="{{ route('web.utilisateurs.update', $user->code_user) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-body">
                                                    <div class="row">
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">Nom</label>
                                                            <input type="text" name="nom_user" class="form-control" value="{{ $user->nom_user }}" required>
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">Prénom</label>
                                                            <input type="text" name="prenom_user" class="form-control" value="{{ $user->prenom_user }}" required>
                                                        </div>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Login</label>
                                                        <input type="text" name="login_user" class="form-control" value="{{ $user->login_user }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Rôle</label>
                                                        <select name="role_user" class="form-select">
                                                            <option value="client" {{ $user->role_user == 'client' ? 'selected' : '' }}>Client</option>
                                                            <option value="technicien" {{ $user->role_user == 'technicien' ? 'selected' : '' }}>Technicien</option>
                                                            <option value="admin" {{ $user->role_user == 'admin' ? 'selected' : '' }}>Administrateur</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">État</label>
                                                        <select name="etat_user" class="form-select">
                                                            <option value="actif" {{ $user->etat_user == 'actif' ? 'selected' : '' }}>Actif</option>
                                                            <option value="inactif" {{ $user->etat_user == 'inactif' ? 'selected' : '' }}>Inactif</option>
                                                            <option value="bloquer" {{ $user->etat_user == 'bloquer' ? 'selected' : '' }}>Bloqué</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Nouveau mot de passe (laisser vide si inchangé)</label>
                                                        <input type="password" name="password_user" class="form-control" placeholder="******">
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $utilisateurs_list->links() }}
        </div>
    </main>

    <div class="modal fade" id="createBtn" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content text-start">
                <div class="modal-header">
                    <h5 class="modal-title">Ajouter un utilisateur</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('web.utilisateurs.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nom</label>
                                <input type="text" name="nom_user" class="form-control" value="{{ old('nom_user') }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Prénom</label>
                                <input type="text" name="prenom_user" class="form-control" value="{{ old('prenom_user') }}" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Login</label>
                            <input type="text" name="login_user" class="form-control" value="{{ old('login_user') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Mot de passe</label>
                            <input type="password" name="password_user" class="form-control" placeholder="Au moins 6 caractères">
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Téléphone</label>
                                <input type="text" name="tel_user" class="form-control" value="{{ old('tel_user') }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Sexe</label>
                                <select name="sexe_user" class="form-select">
                                    <option value="">Sélectionner</option>
                                    <option value="M" {{ old('sexe_user') == 'M' ? 'selected' : '' }}>Masculin</option>
                                    <option value="F" {{ old('sexe_user') == 'F' ? 'selected' : '' }}>Féminin</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Rôle</label>
                                <select name="role_user" class="form-select" required>
                                    <option value="client" {{ old('role_user') == 'client' ? 'selected' : '' }}>Client</option>
                                    <option value="technicien" {{ old('role_user') == 'technicien' ? 'selected' : '' }}>Technicien</option>
                                    <option value="admin" {{ old('role_user') == 'admin' ? 'selected' : '' }}>Administrateur</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">État</label>
                                <select name="etat_user" class="form-select">
                                    <option value="actif" {{ old('etat_user', 'actif') == 'actif' ? 'selected' : '' }}>Actif</option>
                                    <option value="inactif" {{ old('etat_user') == 'inactif' ? 'selected' : '' }}>Inactif</option>
                                    <option value="bloquer" {{ old('etat_user') == 'bloquer' ? 'selected' : '' }}>Bloqué</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-success">Ajouter</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 2000">
        @if(session('success'))
            <div class="toast show align-items-center text-white bg-success border-0" role="alert">
                <div class="d-flex">
                    <div class="toast-body">{{ session('success') }}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var toastElList = [].slice.call(document.querySelectorAll('.toast'))
            var toastList = toastElList.map(function (toastEl) {
                return new bootstrap.Toast(toastEl, { delay: 4000 }).show()
            });

            @if (isset($errors) && $errors->any())
                var createModal = document.getElementById('createBtn');
                if (createModal) {
                    new bootstrap.Modal(createModal).show();
                }
            @endif
        });
    </script>
@endsection
