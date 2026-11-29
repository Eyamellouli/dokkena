@extends('layouts.admin')

@section('title', 'Rôles et droits')

@section('actions')
    <a href="{{ route('admin.user.index') }}" class="btn btn-outline-primary"><i class="bi bi-people"></i> Rôles des comptes</a>
@endsection

@section('content')
    <p class="text-secondary">
        Les droits sont donnés aux rôles, jamais directement aux personnes. Le rôle <strong>admin</strong> a tous les droits
        (règle <code>Gate::before</code>) et ne se modifie pas.
    </p>

    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle mb-0 text-center">
                <thead>
                    <tr>
                        <th class="text-start">Permission</th>
                        @foreach ($roles as $role)
                            <th>{{ $role->name }}<div class="fw-normal text-lowercase">{{ $role->users_count }} compte(s)</div></th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($permissions as $permission)
                        <tr>
                            <td class="text-start"><code>{{ $permission->name }}</code></td>
                            @foreach ($roles as $role)
                                <td>
                                    @if ($role->name === 'admin' || $role->hasPermissionTo($permission))
                                        <i class="bi bi-check-circle-fill text-primary" aria-label="oui"></i>
                                    @else
                                        <span class="text-secondary">—</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                    <tr>
                        <td></td>
                        @foreach ($roles as $role)
                            <td>
                                @if ($role->name !== 'admin')
                                    <a href="{{ route('admin.role.edit', $role) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Modifier</a>
                                @else
                                    <span class="small text-secondary">tous les droits</span>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
