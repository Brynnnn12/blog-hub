@props([
    'action',
    'title' => 'Apakah Anda yakin?',
    'message' => 'Data yang dihapus tidak dapat dikembalikan!',
    'confirmText' => 'Ya, Hapus!',
    'cancelText' => 'Batal',
    'method' => 'DELETE',
])

@php
    $formId = 'delete-form-' . uniqid();
    $functionName = 'confirmDelete' . uniqid();
@endphp

<form id="{{ $formId }}" action="{{ $action }}" method="POST" style="display: none;">
    @csrf
    @method($method)
</form>

<button type="button" onclick="{{ $functionName }}()"
    {{ $attributes->merge(['class' => 'inline-flex items-center px-4 py-2 bg-red-600 text-white text-sm font-semibold rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-all duration-200']) }}>
    {{ $slot }}
</button>

<script>
    function {{ $functionName }}() {
        // Check if SweetAlert is available
        if (typeof window.Swal !== 'undefined') {
            window.Swal.fire({
                icon: 'warning',
                title: '{{ $title }}',
                text: '{{ $message }}',
                showCancelButton: true,
                confirmButtonText: '{{ $confirmText }}',
                cancelButtonText: '{{ $cancelText }}',
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                reverseButtons: true,
                width: '400px',
                customClass: {
                    popup: 'rounded-lg shadow-lg',
                    title: 'text-lg font-semibold text-gray-900',
                    content: 'text-sm text-gray-600',
                    confirmButton: 'px-4 py-2 rounded-md font-medium text-sm',
                    cancelButton: 'px-4 py-2 rounded-md font-medium text-sm'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading
                    window.Swal.fire({
                        title: 'Menghapus...',
                        text: 'Mohon tunggu sebentar',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        showConfirmButton: false,
                        width: '350px',
                        customClass: {
                            popup: 'rounded-lg',
                            title: 'text-base font-medium',
                            content: 'text-sm'
                        },
                        didOpen: () => {
                            window.Swal.showLoading();
                        }
                    });

                    // Submit the form
                    const form = document.getElementById('{{ $formId }}');
                    if (form) {
                        form.submit();
                    } else {
                        console.error('Form not found:', '{{ $formId }}');
                    }
                }
            }).catch((error) => {
                console.error('SweetAlert error:', error);
                // Fallback to confirm
                if (confirm('{{ $message }}')) {
                    document.getElementById('{{ $formId }}').submit();
                }
            });
        } else {
            // Fallback if SweetAlert is not loaded
            console.warn('SweetAlert not loaded, using confirm dialog');
            if (confirm('{{ $message }}')) {
                const form = document.getElementById('{{ $formId }}');
                if (form) {
                    form.submit();
                }
            }
        }
    }
</script>
