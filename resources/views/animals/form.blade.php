@php $editing = $animal->exists; @endphp
<x-layout :title="$editing ? 'Edit '.$animal->name : 'List a pet'">
    <div class="mx-auto max-w-3xl px-5 py-10">
        <h1 class="heading text-[clamp(2rem,4vw,2.75rem)]">{{ $editing ? 'Edit '.$animal->name : 'List a pet for adoption' }}</h1>
        <p class="mt-2 text-ink-soft">{{ $editing ? 'Changes show on the listing straight away.' : 'Adopters see the photo and the first line first. Be honest about needs: it finds the right home faster.' }}</p>

        <form method="post" action="{{ $editing ? route('animals.update', $animal) : route('animals.store') }}" enctype="multipart/form-data" class="mt-8 space-y-10">
            @csrf
            @if ($editing) @method('put') @endif

            <fieldset class="space-y-5">
                <legend class="heading section-rule w-full text-2xl">The animal</legend>
                <div class="grid gap-5 sm:grid-cols-2">
                    <x-field name="name" label="Name" :value="$animal->name" required maxlength="40" />
                    <div>
                        <label for="f-category_id" class="label">Section</label>
                        <select id="f-category_id" name="category_id" class="input" required>
                            <option value="">Choose…</option>
                            @foreach ($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $animal->category_id) == $c->id)>{{ $c->code }} · {{ $c->name }}</option>@endforeach
                        </select>
                        @error('category_id')<p class="error">{{ $message }}</p>@enderror
                    </div>
                    <x-field name="breed" label="Breed or type" :value="$animal->breed" hint="Leave blank if you're not sure." />
                    <x-field name="city" label="Town" :value="$animal->city ?? auth()->user()->city" required />
                </div>
                <div class="grid gap-5 sm:grid-cols-2">
                    <fieldset>
                        <legend class="label">Sex</legend>
                        <div class="flex gap-5">
                            @foreach (\App\Models\Animal::SEXES as $v => $t)
                                <label class="flex items-center gap-2"><input type="radio" name="sex" value="{{ $v }}" @checked(old('sex', $animal->sex) === $v) class="size-4"> {{ $t }}</label>
                            @endforeach
                        </div>
                    </fieldset>
                    <fieldset>
                        <legend class="label">Size when grown</legend>
                        <div class="flex gap-5">
                            @foreach (\App\Models\Animal::SIZES as $v => $t)
                                <label class="flex items-center gap-2"><input type="radio" name="size" value="{{ $v }}" @checked(old('size', $animal->size) === $v) class="size-4"> {{ $t }}</label>
                            @endforeach
                        </div>
                    </fieldset>
                </div>
                <fieldset>
                    <legend class="label">Age</legend>
                    <div class="flex max-w-sm gap-3">
                        <div class="flex-1"><label for="f-age_years" class="sr-only">Years</label>
                            <div class="flex items-center gap-2"><input id="f-age_years" name="age_years" type="number" min="0" max="40" value="{{ old('age_years', intdiv((int) $animal->age_months, 12)) }}" class="input"><span class="text-ink-soft">years</span></div></div>
                        <div class="flex-1"><label for="f-age_extra_months" class="sr-only">Months</label>
                            <div class="flex items-center gap-2"><input id="f-age_extra_months" name="age_extra_months" type="number" min="0" max="11" value="{{ old('age_extra_months', (int) $animal->age_months % 12) }}" class="input"><span class="text-ink-soft">months</span></div></div>
                    </div>
                    @error('age_years')<p class="error">{{ $message }}</p>@enderror
                </fieldset>
            </fieldset>

            <fieldset class="space-y-5">
                <legend class="heading section-rule w-full text-2xl">Health &amp; home</legend>
                <div class="grid gap-3 sm:grid-cols-2">
                    @foreach (['vaccinated' => 'Vaccinated', 'neutered' => 'Spayed or neutered', 'good_with_kids' => 'Good with children', 'good_with_pets' => 'Good with other pets'] as $k => $t)
                        <label class="flex items-center gap-3 rounded-md border border-ink/20 bg-white px-4 py-3 has-[:checked]:border-ink">
                            <input type="checkbox" name="{{ $k }}" value="1" @checked(old($k, $animal->$k)) class="size-4"> {{ $t }}
                        </label>
                    @endforeach
                </div>
                <x-field name="description" type="textarea" label="Personality, routine and needs" :value="$animal->description" rows="6" required
                         hint="What's a normal day like? Anything an adopter must know (medication, no cats, needs a garden)?" />
            </fieldset>

            <fieldset class="space-y-5">
                <legend class="heading section-rule w-full text-2xl">Photo &amp; fee</legend>
                <div>
                    <label for="f-photo" class="label">{{ $editing && $animal->photo_path ? 'Replace photo' : 'Photo' }}</label>
                    <input id="f-photo" name="photo" type="file" accept="image/*" class="block w-full text-sm file:mr-4 file:rounded-md file:border-0 file:bg-ink file:px-4 file:py-2.5 file:font-semibold file:text-white hover:file:bg-[#2a3d63]">
                    <p class="hint">A clear, well-lit photo in portrait works best. JPG or PNG, up to 5 MB.</p>
                    @error('photo')<p class="error">{{ $message }}</p>@enderror
                </div>
                <x-field name="fee" type="number" min="0" label="Adoption fee ({{ config('tailmates.currency') }})" :value="$animal->fee ?? 0" class="max-w-xs" hint="Enter 0 for no fee. Paid in person at handover." />
                @if ($editing)
                    <div class="max-w-xs">
                        <label for="f-status" class="label">Status</label>
                        <select id="f-status" name="status" class="input">
                            @foreach (\App\Models\Animal::STATUSES as $v => $t)<option value="{{ $v }}" @selected(old('status', $animal->status) === $v)>{{ $t }}</option>@endforeach
                        </select>
                        <p class="hint">Reserved and adopted animals stop taking new requests.</p>
                    </div>
                @endif
            </fieldset>

            <div class="flex items-center gap-3 border-t border-rule pt-6">
                <button class="btn-primary px-6 py-3 text-base">{{ $editing ? 'Save changes' : 'Publish listing' }}</button>
                <a href="{{ $editing ? route('animals.show', $animal) : route('animals.index') }}" class="btn border border-transparent hover:underline">Cancel</a>
            </div>
        </form>
    </div>
</x-layout>
