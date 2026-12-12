<table {{ $attributes->class([
    'w-full border-collapse text-left text-sm text-gray-900 dark:text-gray-50',
    '[&_caption]:border-b [&_caption]:border-gray-200 [&_caption]:px-6 [&_caption]:py-5 [&_caption]:text-left [&_caption]:text-gray-600',
    'dark:[&_caption]:border-gray-700 dark:[&_caption]:text-gray-300',
    '[&_th]:whitespace-nowrap [&_th]:bg-gray-100 [&_th]:p-3.5 [&_th]:text-xs [&_th]:font-semibold [&_th]:tracking-wide [&_th]:text-gray-600',
    'dark:[&_th]:bg-gray-900 dark:[&_th]:text-gray-300 sm:[&_th]:px-5 sm:[&_th]:py-4',
    '[&_td]:border-t [&_td]:border-gray-200 [&_td]:p-3.5 [&_td]:align-middle',
    'dark:[&_td]:border-gray-700 sm:[&_td]:px-5 sm:[&_td]:py-4',
    '[&_tbody_tr:hover]:bg-gray-100 dark:[&_tbody_tr:hover]:bg-gray-900',
]) }}>
    {{ $slot }}
</table>
