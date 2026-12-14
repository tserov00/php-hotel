@props(['record', 'action'])

@if (!$record->trashed() && !($record instanceof \App\Models\User && $record->id === auth()->id()))
    <form method="POST" action="{{ $action }}" onsubmit="return confirm('Отправить запись и связанные с ней записи в архив? Возврата оплаты не будет.')">
        @csrf
        @method('DELETE')
        <x-button size="sm" variant="danger" type="submit">В архив</x-button>
    </form>
@endif
