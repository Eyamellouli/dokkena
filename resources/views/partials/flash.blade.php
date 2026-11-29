{{-- Messages après une action (panier, avis…) --}}
@if (session('success') || session('error'))
    <div class="container pt-4">
        @if (session('success'))
            <x-alert class="flash"><i class="fa fa-check-circle me-2"></i>{{ session('success') }}</x-alert>
        @endif
        @if (session('error'))
            <x-alert type="danger" class="flash"><i class="fa fa-exclamation-circle me-2"></i>{{ session('error') }}</x-alert>
        @endif
    </div>
@endif
