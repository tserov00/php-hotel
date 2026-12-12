@props(['href' => null, 'variant' => 'primary', 'size' => 'default'])

@php
    $baseClasses = 'inline-flex cursor-pointer items-center justify-center rounded-xl border text-center font-semibold no-underline transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 disabled:cursor-wait disabled:opacity-60';

    $variantClasses = match ($variant) {
        'secondary' => 'border-gray-300 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700',
        'danger' => 'border-transparent bg-red-600 text-white hover:bg-red-700',
        default => 'border-transparent bg-indigo-600 text-white hover:bg-indigo-700',
    };

    $sizeClasses = match ($size) {
        'sm' => 'min-h-9 whitespace-nowrap px-3 py-1.5 text-sm',
        'lg' => 'min-h-12 px-6 py-2.5 text-base',
        default => 'min-h-11 px-4 py-2.5 text-sm',
    };
@endphp

@if ($href !== null)
    <a href="{{ $href }}" {{ $attributes->class([$baseClasses, $variantClasses, $sizeClasses]) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['type' => 'submit'])->class([$baseClasses, $variantClasses, $sizeClasses]) }}>{{ $slot }}</button>
@endif
