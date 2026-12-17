@props(['animal', 'newest' => false, 'headingLevel' => 3])
{{-- One show entry: photo, entry number, name, record line, town and fee. The newest entry on a page leads in full purple. --}}
<article @class(['entry', 'is-newest' => $newest]) {{ $attributes }}>
    @if ($animal->status === 'adopted')<x-rosette />@endif
    <x-photo :animal="$animal" travel />
    <div class="entry-body">
        <p class="entry-no tm-code">{{ $animal->entryNumber() }} · <span class="fw-semibold">{{ $animal->category->code }} {{ $animal->category->name }}</span></p>
        <h{{ $headingLevel }} class="entry-name"><a href="{{ route('animals.show', $animal) }}" class="stretched-link">{{ $animal->name }}</a></h{{ $headingLevel }}>
        <p class="entry-record">{{ $animal->recordLine() }}</p>
        <dl class="entry-meta">
            <div class="d-flex align-items-center gap-1"><dt class="visually-hidden">Town</dt><x-icon name="pin" class="icon-xs" /><dd>{{ $animal->city }}</dd></div>
            <div><dt class="visually-hidden">Size</dt><dd>{{ \App\Models\Animal::SIZES[$animal->size] }}</dd></div>
            <div class="fee"><dt class="visually-hidden">Adoption fee</dt><dd>{{ $animal->feeLabel() }}</dd></div>
        </dl>
    </div>
</article>
