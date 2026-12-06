<form method="POST" action="{{ $action }}" class="d-inline">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-sm btn-outline-danger"
            onclick="return confirm(@js($confirm ?? 'Confirmer la suppression ?'))">
        <i class="bi bi-trash"></i> Supprimer
    </button>
</form>
