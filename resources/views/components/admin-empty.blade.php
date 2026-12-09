@props(['title', 'description' => null])

<div class="hotel-panel hotel-empty-state">
    <h2 class="hotel-results-heading__title">{{ $title }}</h2>
    @if ($description)
        <p class="hotel-empty-state__copy">{{ $description }}</p>
    @endif
    {{ $slot }}
</div>
