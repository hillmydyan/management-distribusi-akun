<?php

namespace App\Livewire\Operasional\Completed;

use App\Models\OperationalProcess;
use App\Models\AccountHistory;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    public $returnCategories = [];

    public function kembalikan($processId)
    {
        $process = OperationalProcess::find($processId);
        
        if ($process && $process->status === 'COMPLETED' && $process->pic_user_id === Auth::id()) {
            $isKerkun = !empty($this->returnCategories[$processId]);
            $process->update([
                'status' => 'RETURNED',
                'returned_at' => now(),
                'notes' => $isKerkun ? 'Auto Keranjang Kuning' : null,
            ]);

            AccountHistory::create([
                'account_id' => $process->account_id,
                'user_id' => Auth::id(),
                'action' => 'RETURNED_TO_STAFF',
                'description' => 'Akun dikembalikan ke Staff Akun',
            ]);

            session()->flash('message', 'Akun berhasil dikembalikan ke Staff.');
        }
    }

    public function kembalikanSemua()
    {
        $processes = OperationalProcess::where('pic_user_id', Auth::id())
            ->where('status', 'COMPLETED')
            ->get();

        $count = 0;
        foreach ($processes as $process) {
            $this->kembalikan($process->id);
            $count++;
        }

        if ($count > 0) {
            session()->flash('message', $count . ' akun berhasil dikembalikan ke Staff.');
        }
    }

    public function render()
    {
        $processes = OperationalProcess::with(['account.region'])
            ->where('pic_user_id', Auth::id())
            ->where('status', 'COMPLETED')
            ->latest()
            ->get();

        return view('livewire.operasional.completed.index', [
            'processes' => $processes,
        ])->layout('layouts.app');
    }
}
