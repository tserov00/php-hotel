<?php

namespace App\Livewire\Admin\Services;

use App\Models\Service;
use App\Services\ArchiveService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.app')]
class ServiceShow extends Component
{
    #[Locked]
    public int $id;

    public function archiveRecord(int $id, ArchiveService $archives)
    {
        $archives->archiveService($id);

        return redirect()->route('adminServices.index')->with('status', 'Услуга и связанные заказы отправлены в архив.');
    }

    public function render()
    {
        return view('livewire.admin.services.show', ['service' => Service::withTrashed()->findOrFail($this->id)]);
    }
}
