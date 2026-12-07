@extends(BaseHelper::getAdminMasterLayoutTemplate())

@section('content')
    <x-core::card>
        <x-core::card.header>
            <x-core::card.title>Homepage availability</x-core::card.title>
        </x-core::card.header>
        <x-core::card.body>
            <p>{{ $enabled ? 'The homepage is returning HTTP 503.' : 'The homepage is available.' }}</p>
            <form method="post" action="{{ route('admin.homepage-maintenance.update') }}">
                @csrf
                <button class="btn btn-primary" type="submit" name="enabled" value="{{ $enabled ? '0' : '1' }}">
                    {{ $enabled ? 'Restore homepage' : 'Show 503 on homepage' }}
                </button>
            </form>
        </x-core::card.body>
    </x-core::card>
@endsection
