{{-- Cadre commun aux pages de connexion, d'inscription et de mot de passe --}}
<section class="container-xxl py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-5">
                <div class="form-card auth-card">
                    <p class="eyebrow mb-2">Dokkena</p>
                    <h1 class="auth-title mb-2">{{ $title }}</h1>
                    @isset($subtitle)
                        <p class="text-muted-soft mb-4">{{ $subtitle }}</p>
                    @endisset
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>
</section>
