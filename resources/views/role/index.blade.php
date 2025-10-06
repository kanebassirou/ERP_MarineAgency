@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4>Gestion des rôles</h4>
                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createRoleModal">
                            <i class="bi bi-plus-circle"></i> Nouveau rôle
                        </button>
                    </div>

                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif

                        <table class="table table-striped table-bordered table-hover align-middle">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Nom du rôle</th>
                                <th>Portail</th>
                                <th>Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($roles as $role)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $role->name }}</td>
                                    <td>{{ $role->guard_name }}</td>
                                    <td>
                                        <!-- Modifier -->
                                        <button class="btn btn-sm btn-primary"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editRoleModal{{ $role->id }}">
                                            Modifier
                                        </button>

                                        <!-- Gérer permissions -->
                                        <button class="btn btn-sm btn-warning text-white"
                                                data-bs-toggle="modal"
                                                data-bs-target="#permissionModal{{ $role->id }}">
                                            Permissions
                                        </button>

                                        <!-- Supprimer -->
                                        <form action="{{ route('role.destroy', $role->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Voulez-vous vraiment supprimer ce rôle ?')">
                                                Supprimer
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                                <!-- Modal Édition -->
                                <div class="modal fade" id="editRoleModal{{ $role->id }}" tabindex="-1" aria-labelledby="editRoleModalLabel{{ $role->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <form action="{{ route('role.update', $role->id) }}" method="POST">
                                                @csrf
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="editRoleModalLabel{{ $role->id }}">Modifier le rôle</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label for="name{{ $role->id }}" class="form-label">Nom du rôle</label>
                                                        <input type="text" name="name" id="name{{ $role->id }}" value="{{ $role->name }}" class="form-control" required>
                                                    </div>
{{--                                                    <div class="mb-3">--}}
{{--                                                        <label for="guard_name{{ $role->id }}" class="form-label">Portail</label>--}}
{{--                                                        <input type="text" name="guard_name" id="guard_name{{ $role->id }}" value="{{ $role->guard_name }}" class="form-control" required>--}}
{{--                                                    </div>--}}
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                                    <button type="submit" class="btn btn-primary">Mettre à jour</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <!-- Modal Permissions -->
                                <div class="modal fade" id="permissionModal{{ $role->id }}" tabindex="-1" aria-labelledby="permissionModalLabel{{ $role->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-lg">
                                        <div class="modal-content">
                                            <form action="{{ route('role.assignPermissions', $role->id) }}" method="POST">
                                                @csrf
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="permissionModalLabel{{ $role->id }}">
                                                        Gérer les permissions pour <strong>{{ $role->name }}</strong>
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row">
                                                        @foreach($permissions as $permission)
                                                            <div class="col-md-4">
                                                                <div class="form-check mb-2">
                                                                    <input class="form-check-input"
                                                                           type="checkbox"
                                                                           name="permissions[]"
                                                                           value="{{ $permission->name }}"
                                                                           id="perm{{ $role->id }}_{{ $permission->id }}"
                                                                        {{ $role->permissions->contains($permission->id) ? 'checked' : '' }}>
                                                                    <label class="form-check-label" for="perm{{ $role->id }}_{{ $permission->id }}">
                                                                        {{ ucfirst($permission->name) }}
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                                    <button type="submit" class="btn btn-success">Enregistrer</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">Aucun rôle trouvé.</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Création -->
    <div class="modal fade" id="createRoleModal" tabindex="-1" aria-labelledby="createRoleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('role.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="createRoleModalLabel">Créer un nouveau rôle</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nom du rôle</label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="Ex: Administrateur" required>
                        </div>
{{--                        <div class="mb-3">--}}
{{--                            <label for="guard_name" class="form-label">Portail</label>--}}
{{--                            <input type="text" name="guard_name" id="guard_name" class="form-control" value="web" required>--}}
{{--                        </div>--}}
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Créer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
