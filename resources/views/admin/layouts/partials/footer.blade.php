<footer class="footer">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <script>
                    document.write(new Date().getFullYear())
                </script> © {{ config('app.name') }}
            </div>
            <div class="col-sm-6">
                <div class="text-sm-end d-none d-sm-block">
                    <a href="{{ config('app.url') }}" target="_blank" class="text-decoration-underline">{{ config('app.name') }}</a> 
                    | Designed with <i class="bi bi-heart-fill text-danger"></i> by 
                    <a href="https://www.obmtechs.com/" target="_blank" class="text-decoration-underline">OBM Techs Team</a>
                </div>
            </div>
        </div>
    </div>
</footer>