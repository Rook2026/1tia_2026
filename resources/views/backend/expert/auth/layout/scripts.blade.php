<!-- jQuery -->
<script src="{{ asset('assets/back/js/jquery-3.7.1.min.js') }}"></script>

<!-- Bootstrap Core JS -->
<script src="{{ asset('assets/back/js/bootstrap.bundle.min.js') }}"></script>

<!-- Feather Icon JS -->
<script src="{{ asset('assets/back/js/feather.min.js') }}"></script>

<!-- Custom JS -->
<script src="{{ asset('assets/back/js/script.js') }}"></script>

<!-- jQuery (nécessaire pour Toastr et select2) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<!-- Inclure Select2 -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const inputs = document.querySelectorAll(".otp-input input");

        inputs.forEach((input, index) => {
            input.addEventListener("input", (e) => {
                if (e.target.value.length === 1 && index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
            });

            input.addEventListener("keydown", (e) => {
                if (e.key === "Backspace" && index > 0 && !e.target.value) {
                    inputs[index - 1].focus();
                }
            });
        });
    });
</script>


<script>
    $(document).ready(function() {
        toastr.options = {
            closeButton: true,
            progressBar: true,
            timeOut: 8000,
            extendedTimeOut: 2000,
            positionClass: "toast-top-right",
            showMethod: "fadeIn",
            hideMethod: "fadeOut"
        };

        @if(session()->has('success'))
            toastr.success("{{ session('success') }}");
        @endif

        @if(session()->has('error'))
            toastr.error("{{ session('error') }}");
        @endif

        @if(session()->has('warning'))
            toastr.warning("{{ session('warning') }}");
        @endif

        @if(session()->has('info'))
            toastr.info("{{ session('info') }}");
        @endif

        // Afficher les erreurs de validation (Laravel)
        @if($errors->any())
            @foreach($errors->all() as $error)
                toastr.error("{{ $error }}");
            @endforeach
        @endif
    });
</script>

<script>
    window.onload = function() {
        document.getElementById("country").onchange = function(evt) {
            var value = this.value;
            var tel = document.querySelector('option[value="' + value + '"]').getAttribute("data-tel");
            document.getElementById("phone").value = tel;
            console.log(tel);
        }
    }
</script>




<!-- Initialiser Select2 -->
<script>
    $(document).ready(function() {
        $('#country').select2({
            theme: "bootstrap-5",
            width: '100%'
        });
    });
</script>




