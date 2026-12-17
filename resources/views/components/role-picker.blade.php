@props(['role' => 'member'])
{{-- "I'm joining as": one tile per account type in User::ROLES. --}}
<fieldset>
    <legend class="form-label">{{ __("I'm joining as") }}</legend>
    <div class="d-grid gap-2">
        @foreach (\App\Models\User::ROLES as $value => [$title, $desc])
            <label class="option-card">
                <input type="radio" name="role" value="{{ $value }}" @checked(old('role', $role) === $value) class="form-check-input" required>
                <span class="tile-icon flex-shrink-0 d-grid rounded-circle" style="width:2.5rem;height:2.5rem;place-items:center;background:var(--tm-lilac);color:var(--tm-purple)">
                    <x-icon :name="['member' => 'heart', 'shelter' => 'house-heart', 'vet' => 'stethoscope'][$value] ?? 'heart'" class="icon-md" />
                </span>
                <span>
                    <span class="d-block fw-bold">{{ __($title) }}</span>
                    <span class="d-block small text-ink-soft">{{ __($desc) }}</span>
                </span>
            </label>
        @endforeach
    </div>
    @error('role')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
</fieldset>
