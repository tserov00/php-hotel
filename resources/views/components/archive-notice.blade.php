@props(['record'])

@if ($record->trashed())
    <div role="status" class="rounded-xl border border-gray-200 bg-gray-100 p-4 text-sm text-gray-700 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200">
        В архиве с {{ $record->deleted_at->format('d.m.Y H:i') }}. Запись доступна только для просмотра.
    </div>
@endif
