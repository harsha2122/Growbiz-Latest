@php
    $store = Theme::get('footerStore');
    if (! $store || Theme::get('storePhoneRendered') || MarketplaceHelper::hideStorePhoneNumber()) {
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
    @php Theme::set('storePhoneRendered', true); @endphp
    <div @class(['tp-footer-contact', 'container py-3' => ! ($inline ?? false)])>
        @foreach ($numbers as $dial => $number)
            <div class="tp-footer-contact-item d-flex align-items-start">
                <div class="tp-footer-contact-icon">
                    <span><x-core::icon name="ti ti-phone" /></span>
                </div>
                <div class="tp-footer-contact-content">
                    <p><a href="tel:{{ $dial }}" dir="ltr">{{ $number }}</a></p>
                </div>
            </div>
        @endforeach
    </div>
@endif
