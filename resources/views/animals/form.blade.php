@php $editing = $animal->exists; @endphp
<x-layout :title="$editing ? __('Edit :name', ['name' => $animal->name]) : __('List a pet')">
    <div class="container py-5" style="max-width: 48rem">
        <h1 class="tm-heading tm-title mb-2">{{ $editing ? __('Edit :name', ['name' => $animal->name]) : __('List a pet for adoption') }}</h1>
        <p class="text-ink-soft mb-0">{{ $editing ? __('Changes show on the listing straight away.') : __('Adopters see the photo and the first line first. Be honest about needs: it finds the right home faster.') }}</p>

        <form method="post" action="{{ $editing ? route('animals.update', $animal) : route('animals.store') }}" enctype="multipart/form-data" class="mt-5 d-grid gap-5">
            @csrf
            @if ($editing) @method('put') @endif

            <fieldset>
                <legend class="tm-heading tm-h3 section-rule w-100 mb-3">{{ __('The animal') }}</legend>
                <div class="row g-3">
                    <x-field name="name" :label="__('Name')" :value="$animal->name" required maxlength="40" class="col-sm-6" />
                    <div class="col-sm-6">
                        <label for="f-category_id" class="form-label">{{ __('Section') }}</label>
                        <select id="f-category_id" name="category_id" @class(['form-select', 'is-invalid' => $errors->has('category_id')]) required>
                            <option value="">{{ __('Choose…') }}</option>
                            @foreach ($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $animal->category_id) == $c->id)>{{ $c->code }} · {{ __($c->name) }}</option>@endforeach
                        </select>
                        @error('category_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <x-field name="breed" :label="__('Breed or type')" :value="$animal->breed" :hint="__('Leave blank if you\'re not sure.')" class="col-sm-6" />
                    <x-field name="city" :label="__('Town')" :value="$animal->city ?? auth()->user()->city" required class="col-sm-6" />

                    <fieldset class="col-sm-6">
                        <legend class="form-label">{{ __('Sex') }}</legend>
                        @foreach (\App\Models\Animal::SEXES as $v => $t)
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="sex" id="sex-{{ $v }}" value="{{ $v }}" @checked(old('sex', $animal->sex) === $v)>
                                <label class="form-check-label" for="sex-{{ $v }}">{{ __($t) }}</label>
                            </div>
                        @endforeach
                    </fieldset>
                    <fieldset class="col-sm-6">
                        <legend class="form-label">{{ __('Size when grown') }}</legend>
                        @foreach (\App\Models\Animal::SIZES as $v => $t)
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="size" id="size-{{ $v }}" value="{{ $v }}" @checked(old('size', $animal->size) === $v)>
                                <label class="form-check-label" for="size-{{ $v }}">{{ __($t) }}</label>
                            </div>
                        @endforeach
                    </fieldset>

                    <fieldset class="col-12">
                        <legend class="form-label">{{ __('Age') }}</legend>
                        <div class="row g-2" style="max-width: 24rem">
                            <div class="col">
                                <label for="f-age_years" class="visually-hidden">{{ __('Years') }}</label>
                                <div class="input-group">
                                    <input id="f-age_years" name="age_years" type="number" min="0" max="40" value="{{ old('age_years', intdiv((int) $animal->age_months, 12)) }}" @class(['form-control', 'is-invalid' => $errors->has('age_years')])>
                                    <span class="input-group-text">{{ __('years') }}</span>
                                </div>
                            </div>
                            <div class="col">
                                <label for="f-age_extra_months" class="visually-hidden">{{ __('Months') }}</label>
                                <div class="input-group">
                                    <input id="f-age_extra_months" name="age_extra_months" type="number" min="0" max="11" value="{{ old('age_extra_months', (int) $animal->age_months % 12) }}" class="form-control">
                                    <span class="input-group-text">{{ __('months') }}</span>
                                </div>
                            </div>
                        </div>
                        @error('age_years')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </fieldset>
                </div>
            </fieldset>

            <fieldset>
                <legend class="tm-heading tm-h3 section-rule w-100 mb-3">{{ __('Health & home') }}</legend>
                <div class="row g-2 mb-4">
                    @foreach (['vaccinated' => __('Vaccinated'), 'neutered' => __('Spayed or neutered'), 'good_with_kids' => __('Good with children'), 'good_with_pets' => __('Good with other pets')] as $k => $t)
                        <div class="col-sm-6">
                            <label class="option-card">
                                <input type="checkbox" name="{{ $k }}" value="1" @checked(old($k, $animal->$k)) class="form-check-input"> {{ $t }}
                            </label>
                        </div>
                    @endforeach
                </div>
                <x-field name="description" type="textarea" :label="__('Personality, routine and needs')" :value="$animal->description" rows="6" required
                         :hint="__('What\'s a normal day like? Anything an adopter must know (medication, no cats, needs a garden)?')" />
            </fieldset>

            <fieldset>
                <legend class="tm-heading tm-h3 section-rule w-100 mb-3">{{ __('Photo') }}</legend>
                <div class="d-grid gap-4">
                    <div>
                        <label for="f-photo" class="form-label">{{ $editing && $animal->photo_path ? __('Replace photo') : __('Photo') }}</label>
                        <input id="f-photo" name="photo" type="file" accept="image/*" @class(['form-control', 'is-invalid' => $errors->has('photo')])>
                        <div class="form-text">{{ __('A clear, well-lit photo in portrait works best. JPG or PNG, up to 5 MB.') }}</div>
                        @error('photo')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    @if ($editing)
                        <div class="col-sm-6 col-md-5">
                            <label for="f-status" class="form-label">{{ __('Status') }}</label>
                            <select id="f-status" name="status" class="form-select">
                                @foreach (\App\Models\Animal::STATUSES as $v => $t)<option value="{{ $v }}" @selected(old('status', $animal->status) === $v)>{{ __($t) }}</option>@endforeach
                            </select>
                            <div class="form-text">{{ __('Reserved and adopted animals stop taking new requests.') }}</div>
                        </div>
                    @endif
                </div>
            </fieldset>

            <div class="d-flex align-items-center gap-2 border-top pt-4">
                <button class="btn btn-primary btn-lg">{{ $editing ? __('Save changes') : __('Publish listing') }}</button>
                <a href="{{ $editing ? route('animals.show', $animal) : route('animals.index') }}" class="btn btn-link">{{ __('Cancel') }}</a>
            </div>
        </form>
    </div>
</x-layout>
