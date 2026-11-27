@php
    $toastr = session('toastr');
    $type = in_array($toastr['type'] ?? null, ['success', 'info', 'warning', 'error'], true)
        ? $toastr['type']
        : 'info';
    $color = match ($type) {
        'success' => 'green',
        'warning' => 'yellow',
        'error' => 'red',
        default => 'blue',
    };
@endphp

@if ($toastr)
    <link rel="stylesheet" href="{{ asset('backend/assets/modules/izitoast/css/iziToast.min.css') }}">
    <script src="{{ asset('backend/assets/modules/izitoast/js/iziToast.min.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            iziToast.show({
                title: @json($toastr['title'] ?? ''),
                message: @json($toastr['message'] ?? ''),
                position: 'topRight',
                color: @json($color),
                timeout: 4000,
            });
        });
    </script>
@endif
