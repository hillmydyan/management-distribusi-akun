<?php

namespace App\Livewire\Operasional\Processing;

use App\Models\OperationalProcess;
use App\Models\AccountHistory;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    public $processesData = [];

    protected $rules = [
        'processesData' => 'array',
        'processesData.*.follower' => 'nullable',
        'processesData.*.period' => 'nullable',
        'processesData.*.status' => 'nullable',
        'processesData.*.account_status' => 'nullable',
        'processesData.*.notes' => 'nullable',
    ];

    public function mount()
    {
        $this->loadData();
    }

    public function loadData()
    {
        $processes = OperationalProcess::with(['account.region', 'account.device'])
            ->where('pic_user_id', Auth::id())
            ->whereIn('status', ['RECEIVED', 'ON_PROGRESS'])
            ->get();

        $this->processesData = [];
        foreach ($processes as $process) {
            $this->processesData[$process->id] = [
                'follower' => $process->follower,
                'period' => $process->period,
                'status' => $process->status === 'RECEIVED' ? 'ON_PROGRESS' : $process->status,
                'account_status' => $process->account->account_status,
                'notes' => $process->notes,
            ];
        }
    }

    public function simpanSemua()
    {
        $this->validate();

        foreach ($this->processesData as $id => $data) {
            $process = OperationalProcess::find($id);
            if ($process) {
                $process->update([
                    'follower' => $data['follower'],
                    'period' => $data['period'],
                    'status' => $data['status'],
                    'notes' => $data['notes'],
                    'started_at' => $process->started_at ?? now(), // set started_at if not set
                ]);

                if ($data['status'] === 'COMPLETED') {
                    $process->update(['completed_at' => now()]);
                }

                // Update Account Status if it was changed
                if ($process->account->account_status !== $data['account_status']) {
                    $process->account->update([
                        'account_status' => $data['account_status']
                    ]);
                    
                    AccountHistory::create([
                        'account_id' => $process->account_id,
                        'user_id' => Auth::id(),
                        'action' => 'UPDATE_STATUS',
                        'description' => 'Status akun diubah menjadi ' . $data['account_status'],
                    ]);
                }
            }
        }

        session()->flash('message', 'Perubahan berhasil disimpan.');
        $this->loadData(); // reload the data
    }

    public function render()
    {
        $processes = OperationalProcess::with(['account.region', 'account.device'])
            ->where('pic_user_id', Auth::id())
            ->whereIn('status', ['RECEIVED', 'ON_PROGRESS'])
            ->get();

        return view('livewire.operasional.processing.index', [
            'processes' => $processes,
        ])->layout('layouts.app');
    }
}
