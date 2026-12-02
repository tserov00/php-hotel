@props(['align' => 'right', 'width' => '48', 'contentClasses' => 'dropdown-menu__content'])

@php
$alignmentClasses = match ($align) {
    'left' => 'dropdown-panel--left',
    'top' => 'dropdown-panel--top',
    default => 'dropdown-panel--right',
};

$width = match ($width) {
    '48' => 'dropdown-panel--regular',
    default => $width,
};
@endphp

<div class="dropdown" x-data="{ open: false }" @click.outside="open = false" @close.stop="open = false">
    <div @click="open = ! open">
        {{ $trigger }}
    </div>

    <div x-show="open"
            x-transition:enter="dropdown-enter"
            x-transition:enter-start="dropdown-transition-start"
            x-transition:enter-end="dropdown-transition-end"
            x-transition:leave="dropdown-leave"
            x-transition:leave-start="dropdown-transition-end"
            x-transition:leave-end="dropdown-transition-start"
            class="dropdown-panel {{ $width }} {{ $alignmentClasses }}"
            x-cloak
            @click="open = false">
        <div class="dropdown-menu {{ $contentClasses }}">
            {{ $content }}
        </div>
    </div>
</div>
