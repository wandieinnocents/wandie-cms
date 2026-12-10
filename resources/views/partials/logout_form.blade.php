{{-- Logout is a POST (CSRF-protected). Any link with data-logout submits this form. --}}
@once
<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
<script>
    document.addEventListener('click', function (event) {
        var link = event.target.closest('[data-logout]');
        if (link) {
            event.preventDefault();
            document.getElementById('logout-form').submit();
        }
    });
</script>
@endonce
