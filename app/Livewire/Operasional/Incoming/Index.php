<?php

namespace App\Livewire\Operasional\Incoming;

use App\Models\OperationalProcess;
use App\Models\AccountHistory;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    public $notes = [];

    public function terima($processId, $flash = true)
    {
        $process = OperationalProcess::find($processId);
        
        if ($process && $process->status === 'SENT' && $process->pic_user_id === Auth::id()) {
            $process->update([
                'status' => 'RECEIVED',
                'received_at' => now(),
            ]);

            AccountHistory::create([
                'account_id' => $process->account_id,
                'user_id' => Auth::id(),
                'action' => 'RECEIVED_BY_OPS',
                'description' => 'Akun diterima oleh tim Operasional',
            ]);

            if ($flash) {
                session()->flash('message', 'Akun berhasil diterima.');
            }
        }
    }

    public function kembalikan($processId)
    {
        $process = OperationalProcess::find($processId);
        
        if ($process && $process->status === 'SENT' && $process->pic_user_id === Auth::id()) {
            $note = $this->notes[$processId] ?? 'Dikembalikan oleh Operasional (Tanpa Keterangan)';

            $process->update([
                'status' => 'RETURNED_REVISION',
                'notes' => $note,
            ]);

            AccountHistory::create([
                'account_id' => $process->account_id,
                'user_id' => Auth::id(),
                'action' => 'RETURNED_BY_OPS',
                'description' => 'Akun dikembalikan ke Staff Akun dari Incoming. Alasan: ' . $note,
            ]);

            session()->flash('message', 'Akun berhasil dikembalikan ke Staff Akun.');
            unset($this->notes[$processId]);
        }
    }

    public function terimaSemua()
    {
        $processes = OperationalProcess::where('pic_user_id', Auth::id())
            ->where('status', 'SENT')
            ->get();

        $count = 0;
        foreach ($processes as $process) {
            $this->terima($process->id, false);
            $count++;
        }

        if ($count > 0) {
            session()->flash('message', $count . ' akun berhasil diterima.');
        }
    }

    public function render()
    {
        $incomingProcesses = OperationalProcess::with(['account.region', 'account.device', 'category'])
            ->where('pic_user_id', Auth::id())
            ->where('status', 'SENT')
            ->latest()
            ->get();

        return view('livewire.operasional.incoming.index', [
            'processes' => $incomingProcesses,
        ])->layout('layouts.app');
    }
}
