@if(auth()->user()->role === 'admin')
    <script>window.location.href = '/admin/dashboard';</script>
@endif