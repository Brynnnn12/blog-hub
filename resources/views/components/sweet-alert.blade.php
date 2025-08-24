@props([
    'type' => 'success',
    'title' => '',
    'message' => '',
    'confirmText' => 'OK',
    'cancelText' => 'Batal',
    'showCancel' => false,
    'timer' => null,
    'position' => 'center',
    'toast' => false,
    'confirmCallback' => null,
    'cancelCallback' => null,
])

<script>
    document.addEventListener('DOMContentLoaded', function() {
        @if ($toast)
            Swal.fire({
                position: '{{ $position }}',
                icon: '{{ $type }}',
                title: '{{ $title }}',
                text: '{{ $message }}',
                toast: true,
                showConfirmButton: false,
                timer: {{ $timer ?? 3000 }},
                timerProgressBar: true,
                width: '350px',
                customClass: {
                    popup: 'swal2-toast-small',
                    title: 'text-sm font-semibold',
                    content: 'text-xs'
                },
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });
        @else
            Swal.fire({
                icon: '{{ $type }}',
                title: '{{ $title }}',
                text: '{{ $message }}',
                confirmButtonText: '{{ $confirmText }}',
                @if ($showCancel)
                    showCancelButton: true,
                    cancelButtonText: '{{ $cancelText }}',
                @endif
                @if ($timer)
                    timer: {{ $timer }},
                @endif
                width: '400px',
                confirmButtonColor: '#3b82f6',
                cancelButtonColor: '#ef4444',
                customClass: {
                    popup: 'rounded-lg shadow-lg',
                    title: 'text-lg font-semibold',
                    content: 'text-sm text-gray-600',
                    confirmButton: 'px-4 py-2 rounded-md font-medium text-sm',
                    cancelButton: 'px-4 py-2 rounded-md font-medium text-sm'
                }
            }).then((result) => {
                @if ($confirmCallback)
                    if (result.isConfirmed) {
                        {{ $confirmCallback }}
                    }
                @endif
                @if ($cancelCallback)
                    if (result.isDismissed) {
                        {{ $cancelCallback }}
                    }
                @endif
            });
        @endif
    });
</script>
