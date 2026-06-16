<div {{ $attributes->merge(['class' => 'mb-4']) }}>
    @if ($errors->any())
        <x-alert type="error">
            <ul class="space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-alert>
    @endif
</div>
