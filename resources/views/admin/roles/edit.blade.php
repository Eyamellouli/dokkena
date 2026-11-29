@extends('layouts.admin')

@section('title', 'Droits du rôle « ' . $role->name . ' »')

@section('content')
    <div class="card" style="max-width: 640px;">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.role.update', $role) }}">
                @csrf
                @method('PUT')

                <p class="text-secondary">Cochez les permissions de ce rôle. Les cases décochées sont retirées.</p>

                @foreach ($permissions as $permission)
                    <div class="form-check mb-2">
                        <input type="checkbox" class="form-check-input" name="permissions[]" id="perm-{{ $permission->id }}"
                               value="{{ $permission->name }}" @checked($role->hasPermissionTo($permission))>
                        <label class="form-check-label" for="perm-{{ $permission->id }}"><code>{{ $permission->name }}</code></label>
                    </div>
                @endforeach
                @error('permissions.*')
                    <div class="text-danger small mb-2">{{ $message }}</div>
                @enderror

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                    <a href="{{ route('admin.role.index') }}" class="btn btn-light">Annuler</a>
                </div>
            </form>
        </div>
    </div>
@endsection
