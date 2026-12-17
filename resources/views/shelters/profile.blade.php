<x-layout title="Your shelter">
    <div class="container py-5" style="max-width: 48rem">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-3">
            <h1 class="tm-heading tm-title mb-0">Your shelter</h1>
            @if ($shelter->exists)<a href="{{ route('shelters.show', $shelter) }}" class="link-arrow">View public page <x-icon name="arrow-right" class="icon-sm" /></a>@endif
        </div>
        <p class="text-ink-soft mt-2 mb-0">This is your page in Shelters &amp; rescues. Animals you list appear on it automatically.</p>

        <form method="post" action="{{ route('shelter-profile.update') }}" class="card p-4 p-lg-5 mt-4">
            @csrf @method('put')
            <div class="row g-3">
                <x-field name="name" label="Organisation name" :value="$shelter->name" required class="col-12" />
                <fieldset class="col-12">
                    <legend class="form-label">We are a</legend>
                    <div class="row g-2">
                        @foreach (\App\Models\ShelterProfile::KINDS as $value => $label)
                            <div class="col-sm-6">
                                <label class="option-card">
                                    <input type="radio" name="kind" value="{{ $value }}" @checked(old('kind', $shelter->kind) === $value) class="form-check-input">
                                    <span class="fw-bold">{{ $label }}</span>
                                </label>
                            </div>
                        @endforeach
                    </div>
                    @error('kind')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </fieldset>
                <x-field name="city" label="Town" :value="$shelter->city" required class="col-sm-6" autocomplete="address-level2" />
                <x-field name="phone" type="tel" label="Phone" :value="$shelter->phone" class="col-sm-6" />
                <x-field name="address" label="Address" :value="$shelter->address" class="col-12" />
                <x-field name="opening_hours" label="Visiting hours" :value="$shelter->opening_hours" placeholder="Tue–Sun 11:00–18:00" class="col-sm-6" />
                <x-field name="website" type="url" label="Website" :value="$shelter->website" placeholder="https://" class="col-sm-6" />
                <x-field name="about" type="textarea" label="About you" :value="$shelter->about" rows="5" hint="Who you are, how adoption works with you, what adopters should know." class="col-12" />
            </div>
            <div class="d-flex flex-wrap gap-2 mt-4">
                <button class="btn btn-primary">Save shelter profile</button>
                <a href="{{ route('animals.create') }}" class="btn btn-outline-dark"><x-icon name="plus" class="icon-sm" />List an animal</a>
            </div>
        </form>
    </div>
</x-layout>
