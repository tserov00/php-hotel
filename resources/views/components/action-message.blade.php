@props(['on'])

<div x-data="{ shown: false, timeout: null }"
     x-init="@this.on('{{ $on }}', () => { clearTimeout(timeout); shown = true; timeout = setTimeout(() => { shown = false }, 2000); })"
     x-show="shown"
     x-transition:leave.opacity.duration.1500ms
     x-cloak
    {{ $attributes->merge(['class' => 'action-message']) }}>
    {{ $slot->isEmpty() ? __('Saved.') : $slot }}
</div>
