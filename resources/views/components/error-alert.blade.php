@if ($errors->any())
    <x-sweet-alert type="error" title="Terjadi Kesalahan">
        @if ($errors->count() == 1)
            {{ $errors->first() }}
        @else
            <ul class="text-left">
                @foreach ($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        @endif
    </x-sweet-alert>
@endif
