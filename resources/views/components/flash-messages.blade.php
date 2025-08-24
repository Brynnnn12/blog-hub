@if (session()->has('success'))
    <x-sweet-alert type="success" title="Berhasil!" message="{{ session('success') }}" :toast="true" timer="3000"
        position="top-end" />
@endif

@if (session()->has('error'))
    <x-sweet-alert type="error" title="Error!" message="{{ session('error') }}" :toast="true" timer="4000"
        position="top-end" />
@endif

@if (session()->has('warning'))
    <x-sweet-alert type="warning" title="Peringatan!" message="{{ session('warning') }}" :toast="true"
        timer="3500" position="top-end" />
@endif

@if (session()->has('info'))
    <x-sweet-alert type="info" title="Informasi" message="{{ session('info') }}" :toast="true" timer="3000"
        position="top-end" />
@endif

@if ($errors->any())
    <x-sweet-alert type="error" title="Terjadi Kesalahan!" message="{{ $errors->first() }}" :toast="true"
        timer="4000" position="top-end" />
@endif
