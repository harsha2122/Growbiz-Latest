@php
    $store = Theme::get('footerStore');
    if (! $store || MarketplaceHelper::hideStorePhoneNumber()) {
        return;
    }

    $numbers = [];
    foreach ([$store->phone, $store->whatsapp_number] as $contact) {
        foreach (explode('/', (string) $contact) as $number) {
            $number = trim($number);
            $dial = preg_replace('/[\s().-]+/', '', $number);
            if (preg_match('/^\+?[0-9]{5,15}$/', $dial)) {
                $numbers[$dial] = $number;
            }
        }

        if ($numbers) {
            break;
        }
    }
@endphp

@if ($numbers)
    <div class="container d-flex flex-wrap justify-content-center gap-2 py-3">
        @foreach ($numbers as $dial => $number)
            <a href="tel:{{ $dial }}" class="btn btn-dark rounded-pill d-inline-flex align-items-center flex-wrap justify-content-center gap-2 px-4 py-2 fs-5">
                <x-core::icon name="ti ti-phone" />
                <span>{{ __('Call :store', ['store' => $store->name]) }}</span>
                <strong dir="ltr">{{ $number }}</strong>
            </a>
        @endforeach
    </div>
@endif
