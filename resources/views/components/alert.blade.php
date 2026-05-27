@if (session('success') || session('error') || session('warning') || session('info'))
    <div id="alert-message" class="position-fixed top-0 end-0 p-3" style="z-index: 1050;">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Succès !</strong> {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Erreur !</strong> {{ session('error') }}
            </div>
        @endif
        @if (session('warning'))
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <strong>Attention !</strong> {{ session('warning') }}
            </div>
        @endif
        @if (session('info'))
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <strong>Info :</strong> {{ session('info') }}
            </div>
        @endif
    </div>

    <script>
        // Faire disparaître la notification après 10 secondes
        setTimeout(() => {
            document.getElementById('alert-message')?.remove();
        }, 10000);
    </script>
@endif
