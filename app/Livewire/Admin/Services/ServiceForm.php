<?php

namespace App\Livewire\Admin\Services;

use App\Models\Service;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.app')]
class ServiceForm extends Component
{
    #[Locked]
    public ?int $id = null;

    public $name = '';
    public $code = '';
    public $description = '';
    public $price_per_unit = '';

    public function mount(?int $id = null): void
    {
        if ($id !== null) {
            $service = Service::findOrFail($id);
            $this->id = $id;
            $this->fill($service->only('name', 'code', 'description', 'price_per_unit'));
        }
    }

    public function save()
    {
        $service = $this->id ? Service::findOrFail($this->id) : new Service();
        if ($this->id) {
            $this->code = $service->code;
        }

        $data = $this->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('services')->ignore($this->id)],
            'code' => ['required', 'string', 'max:255', 'regex:/^[a-z][a-z0-9_]*$/', Rule::unique('services')->ignore($this->id)],
            'description' => ['nullable', 'string', 'max:5000'],
            'price_per_unit' => ['required', 'numeric', 'decimal:0,2', 'gt:0', 'max:99999999.99'],
        ], [
            'code.regex' => 'Код должен начинаться с латинской буквы и содержать только строчные латинские буквы, цифры и подчёркивания.',
        ]);

        $service->fill($data)->save();

        return redirect()->route('adminServices.show', $service->id)
            ->with('status', $this->id ? 'Услуга обновлена.' : 'Услуга создана.');
    }

    public function render()
    {
        return view('livewire.admin.services.form');
    }
}
