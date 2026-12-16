<?php

namespace App\Livewire\Admin\Services;

use App\Models\Service;
use App\Services\ArchiveService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class ServiceList extends Component
{
    use WithPagination;

    #[Url]
    public bool $archive = false;

    public function archiveRecord(int $id, ArchiveService $archives)
    {
        $archives->archiveService($id);

        return redirect()->route('adminServices.index')->with('status', 'Услуга и связанные заказы отправлены в архив.');
    }

    public function render()
    {
        $query = Service::orderBy('id');
        if ($this->archive) {
            $query->onlyTrashed();
        }

        return view('livewire.admin.services.index', ['services' => $query->paginate(10), 'archive' => $this->archive]);
    }
}
