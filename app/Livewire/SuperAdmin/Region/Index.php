<?php

namespace App\Livewire\SuperAdmin\Region;

use App\Models\Region;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $showForm = false;

    public $regionId = null;
    public $name = '';
    public $code = '';
    public $status = 'ACTIVE';

    protected $queryString = ['search', 'statusFilter'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function toggleForm()
    {
        $this->showForm = !$this->showForm;
        $this->resetValidation();
        if (!$this->showForm) {
            $this->resetForm();
        }
    }

    public function resetForm()
    {
        $this->regionId = null;
        $this->name = '';
        $this->code = '';
        $this->status = 'ACTIVE';
    }

    public function edit($id)
    {
        $region = Region::findOrFail($id);
        $this->regionId = $region->id;
        $this->name = $region->name;
        $this->code = $region->code;
        $this->status = $region->status ?? 'ACTIVE';
        $this->showForm = true;
    }

    public function save()
    {
        $rules = [
            'name' => 'required|string|max:100|unique:regions,name,' . $this->regionId,
            'code' => 'nullable|string|max:10',
            'status' => 'required|in:ACTIVE,INACTIVE',
        ];

        $this->validate($rules);

        $data = [
            'name' => trim($this->name),
            'code' => $this->code ? strtoupper(trim($this->code)) : null,
            'status' => $this->status,
        ];

        if ($this->regionId) {
            $region = Region::findOrFail($this->regionId);
            $region->update($data);
            session()->flash('message', "Region '{$region->name}' berhasil diperbarui.");
        } else {
            $region = Region::create($data);
            session()->flash('message', "Region baru '{$region->name}' berhasil ditambahkan.");
        }

        $this->toggleForm();
    }

    public function toggleStatus($id)
    {
        $region = Region::findOrFail($id);
        $newStatus = ($region->status === 'ACTIVE') ? 'INACTIVE' : 'ACTIVE';
        $region->update(['status' => $newStatus]);

        session()->flash('message', "Status region '{$region->name}' diubah menjadi {$newStatus}.");
    }

    public function delete($id)
    {
        $region = Region::withCount(['accounts', 'devices'])->findOrFail($id);

        if ($region->accounts_count > 0 || $region->devices_count > 0) {
            session()->flash('error', "Region '{$region->name}' tidak dapat dihapus karena masih digunakan oleh {$region->accounts_count} akun dan {$region->devices_count} device. Anda dapat menonaktifkan statusnya (INACTIVE).");
            return;
        }

        $regionName = $region->name;
        $region->delete();
        session()->flash('message', "Region '{$regionName}' berhasil dihapus.");
    }

    public function render()
    {
        $query = Region::withCount(['accounts', 'devices']);

        if (!empty($this->search)) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('code', 'like', '%' . $this->search . '%');
            });
        }

        if (!empty($this->statusFilter)) {
            $query->where('status', $this->statusFilter);
        }

        $regions = $query->latest()->paginate(10);

        return view('livewire.super-admin.region.index', [
            'regions' => $regions,
        ])->layout('layouts.app');
    }
}
