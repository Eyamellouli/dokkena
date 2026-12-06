@extends('layouts.admin')

@section('title', 'Comptes')

@section('content')
    @include('admin.partials.search', ['placeholder' => 'Rechercher un compte : nom ou e-mail…', 'results' => $users])
    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr><th>Nom</th><th>E-mail</th><th>Inscrit le</th><th style="width: 320px;">Rôle</th><th class="text-end">Action</th></tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td class="fw-medium">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td class="text-secondary">{{ $user->created_at->format('d/m/Y') }}</td>
                            <td>
                                @if ($user->is(auth()->user()))
                                    <span class="badge badge-soft badge-blue">{{ $user->getRoleNames()->first() }}</span>
                                    <span class="small text-secondary ms-1">votre compte</span>
                                @else
                                    <form method="POST" action="{{ route('admin.user.update', $user) }}" class="d-flex gap-2">
                                        @csrf
                                        @method('PUT')
                                        <select name="role" class="form-select form-select-sm" aria-label="Rôle de {{ $user->name }}">
                                            @foreach ($roles as $role)
                                                <option value="{{ $role->name }}" @selected($user->hasRole($role))>{{ $role->name }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-outline-primary">Enregistrer</button>
                                    </form>
                                @endif
                            </td>
                            <td class="text-end">
                                {{-- pas de bouton pour son propre compte ni pour un admin (le contrôleur le vérifie aussi) --}}
                                @unless ($user->is(auth()->user()) || $user->hasRole('admin'))
                                    @include('admin.partials.delete-button', [
                                        'action' => route('admin.user.destroy', $user),
                                        'confirm' => "Supprimer le compte de {$user->name} ?",
                                    ])
                                @endunless
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="card-footer bg-transparent">{{ $users->links() }}</div>
        @endif
    </div>
@endsection
