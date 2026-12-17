<x-layout :title="__('Your clinic')">
    <div class="container py-5" style="max-width: 48rem">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-3">
            <h1 class="tm-heading tm-title mb-0">{{ __('Your clinic') }}</h1>
            @if ($vet->exists)<a href="{{ route('vets.show', $vet) }}" class="fw-semibold">{{ __('View public page') }}</a>@endif
        </div>
        <p class="text-ink-soft mt-2 mb-0">{{ __("Pet owners see this on the Vets page. Your clinic appears there once you've added at least one service.") }}</p>

        <form method="post" action="{{ route('vet-profile.update') }}" class="mt-5">
            @csrf @method('put')
            <h2 class="tm-heading tm-h3 section-rule mb-3">{{ __('Clinic details') }}</h2>
            <div class="row g-3">
                <x-field name="clinic_name" :label="__('Clinic name')" :value="$vet->clinic_name" required class="col-12" />
                <x-field name="city" :label="__('Town')" :value="$vet->city" required class="col-sm-6" />
                <x-field name="phone" type="tel" :label="__('Phone')" :value="$vet->phone" class="col-sm-6" />
                <x-field name="address" :label="__('Address')" :value="$vet->address" class="col-12" />
                <x-field name="opening_hours" :label="__('Opening hours')" :value="$vet->opening_hours" :placeholder="__('Mon–Fri 8:00–18:00')" class="col-sm-6" />
                <x-field name="species_treated" :label="__('Animals you treat')" :value="$vet->species_treated" :placeholder="__('Dogs, cats, rabbits')" class="col-sm-6" />
                <x-field name="bio" type="textarea" :label="__('About the clinic')" :value="$vet->bio" rows="4" class="col-12" />
            </div>
            <button class="btn btn-primary mt-4">{{ __('Save clinic details') }}</button>
        </form>

        @if ($vet->exists)
            <section class="mt-5 pt-3" aria-labelledby="svc-h">
                <h2 id="svc-h" class="tm-heading tm-h3 section-rule">{{ __('Services & prices') }}</h2>
                <div class="table-responsive mt-3">
                    <table class="table table-tm table-hover">
                        <thead><tr><th scope="col">{{ __('Service') }}</th><th scope="col" class="text-end">{{ __('Time') }}</th><th scope="col" class="text-end">{{ __('Price') }}</th><th><span class="visually-hidden">{{ __('Actions') }}</span></th></tr></thead>
                        <tbody>
                        @forelse ($vet->services as $s)
                            <tr>
                                <td><p class="fw-semibold mb-0">{{ $s->name }}</p><p class="small text-ink-soft mb-0">{{ $s->description }}</p></td>
                                <td class="text-end text-nowrap">{{ trans_choice(':count min', $s->duration_minutes) }}</td>
                                <td class="text-end fw-semibold">{{ $s->priceLabel() }}</td>
                                <td class="text-end">
                                    <form method="post" action="{{ route('vet-services.destroy', $s) }}" data-confirm="{{ __('Remove “:service”? Appointments already booked for it are removed too.', ['service' => $s->name]) }}">
                                        @csrf @method('delete')<button class="btn btn-link btn-sm text-danger p-0"><x-icon name="trash" class="icon-xs" />{{ __('Remove') }}</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-ink-soft">{{ __('No services yet. Add your first one below.') }}</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <form method="post" action="{{ route('vet-services.store') }}" class="card shadow-tm border-0 mt-4">
                    <div class="card-body p-4">
                        @csrf
                        <h3 class="tm-lede fs-5 mb-3">{{ __('Add a service') }}</h3>
                        <div class="row g-3">
                            <x-field name="name" :label="__('Service')" :placeholder="__('e.g. Vaccination')" required class="col-sm-6" />
                            <x-field name="price" type="number" min="0" :label="__('Price (:currency)', ['currency' => config('tailmates.currency')])" required class="col-6 col-sm-3" />
                            <x-field name="duration_minutes" type="number" min="5" step="5" :label="__('Minutes')" value="30" required class="col-6 col-sm-3" />
                            <x-field name="description" :label="__('Short description (optional)')" class="col-12" />
                        </div>
                        <button class="btn btn-primary mt-4"><x-icon name="plus" class="icon-sm" />{{ __('Add service') }}</button>
                    </div>
                </form>
            </section>
        @endif
    </div>
</x-layout>
