<?php

namespace App\Livewire\Staff\Operational;

use App\Models\OperationalProcess;
use App\Models\AccountHistory;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class Returned extends Component
{
    use WithPagination;

    public $editingProcessId = null;
    public $editingUsername = '';

    public function mount()
    {
        // Initialization if needed
    }

    public function editUsername($processId, $currentUsername)
    {
        $this->editingProcessId = $processId;
        $this->editingUsername = $currentUsername;
    }

    public function cancelEdit()
    {
        $this->editingProcessId = null;
        $this->editingUsername = '';
    }

    public function updateUsername()
    {
        \Log::info("updateUsername called", [
            'process_id' => $this->editingProcessId,
            'username' => $this->editingUsername
        ]);

        if (!$this->editingProcessId) {
            \Log::warning("No editingProcessId");
            return;
        }

        try {
            $process = OperationalProcess::with('account')->findOrFail($this->editingProcessId);
            
            $process->account->update([
                'tiktok_username' => $this->editingUsername
            ]);

            AccountHistory::create([
                'account_id' => $process->account_id,
                'user_id' => Auth::id(),
                'action' => 'UPDATE_USERNAME',
                'description' => 'Username diperbarui dari Returned: ' . $this->editingUsername,
            ]);

            session()->flash('message', 'Username berhasil diperbarui.');
            $this->cancelEdit();
            \Log::info("Update successful");
        } catch (\Exception $e) {
            \Log::error("Error updating username: " . $e->getMessage());
            session()->flash('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function resend($processId)
    {
        $process = OperationalProcess::findOrFail($processId);
        $process->update([
            'status' => 'SENT', // Return back to Ops Incoming (or ON_PROGRESS if we wanted it to go back to processing directly)
        ]);

        AccountHistory::create([
            'account_id' => $process->account_id,
            'user_id' => Auth::id(),
            'action' => 'RESENT_TO_OPS',
            'description' => 'Akun dikirim ulang ke Operasional setelah diperbaiki',
        ]);

        session()->flash('message', 'Akun berhasil dikirim ulang ke tim Operasional.');
    }

    public function render()
    {
        // Get processes that were returned by Operasional
        $processes = OperationalProcess::with(['account.region', 'pic'])
            ->where('status', 'RETURNED_REVISION')
            ->latest()
            ->paginate(10);

        return view('livewire.staff.operational.returned', [
            'processes' => $processes,
        ])->layout('layouts.app');
    }
}
