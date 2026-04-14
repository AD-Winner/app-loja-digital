    {{--
    @session('success')
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong> Success!</strong> {{ @value }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"></button>
    @endsession --}}
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Success!</strong> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
