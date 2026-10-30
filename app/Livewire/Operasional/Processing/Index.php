<?php

namespace App\Livewire\Operasional\Processing;

use App\Models\OperationalProcess;
use App\Models\AccountHistory;
use App\Models\Device;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    public $search = '';
    public $processesData = [];

    protected $queryString = [
        'search' => ['except' => ''],
    ];

    protected $rules = [
        'processesData' => 'array',
        'processesData.*.follower' => 'nullable',
        'processesData.*.period' => 'nullable',
        'processesData.*.status' => 'nullable',
        'processesData.*.account_status' => 'nullable',
        'processesData.*.notes' => 'nullable',
        'processesData.*.phone_number' => 'nullable|string|max:50',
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
                'account_status' => optional($process->account)->account_status ?? 'ACTIVE',
                'notes' => $process->notes,
                'phone_number' => optional($process->account?->device)->phone_number,
            ];
        }
    }

    public function simpan($id)
    {
        $this->validate();

        if (isset($this->processesData[$id])) {
            $process = OperationalProcess::find($id);
            if ($process && $process->pic_user_id === Auth::id()) {
                $this->saveProcess($process, $this->processesData[$id]);
                $username = optional($process->account)->tiktok_username ?? 'Akun';
                session()->flash('message', "Perubahan akun {$username} berhasil disimpan.");
                $this->loadData();
            }
        }
    }

    public function simpanSemua()
    {
        $this->validate();

        foreach ($this->processesData as $id => $data) {
            $process = OperationalProcess::find($id);
            if ($process && $process->pic_user_id === Auth::id()) {
                $this->saveProcess($process, $data);
            }
        }

        session()->flash('message', 'Semua perubahan berhasil disimpan.');
        $this->loadData();
    }

    private function saveProcess(OperationalProcess $process, array $data)
    {
        $finalProcessStatus = $data['status'] ?? $process->status;
        if (($data['account_status'] ?? '') === 'BANNED') {
            $finalProcessStatus = 'FAILED';
        }

        $process->update([
            'follower' => $data['follower'] ?? 0,
            'period' => $data['period'] ?? null,
            'status' => $finalProcessStatus,
            'notes' => $data['notes'] ?? null,
            'started_at' => $process->started_at ?? now(),
        ]);

        if ($finalProcessStatus === 'COMPLETED' || $finalProcessStatus === 'FAILED') {
            $process->update(['completed_at' => now()]);
        }

        // Update Account Status if it was changed
        if ($process->account && isset($data['account_status']) && $process->account->account_status !== $data['account_status']) {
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

        // Update Device / Phone Number
        $currentPhoneNumber = optional($process->account?->device)->phone_number;
        $newPhoneNumber = $data['phone_number'] ?? null;
        if ($newPhoneNumber !== $currentPhoneNumber && $process->account) {
            if (!empty($newPhoneNumber)) {
                $device = Device::firstOrCreate(
                    ['phone_number' => $newPhoneNumber],
                    ['device_identifier' => 'HP-' . $newPhoneNumber, 'status' => 'AVAILABLE']
                );
                $process->account->update(['device_id' => $device->id]);
            } else {
                $process->account->update(['device_id' => null]);
            }
        }
    }

    public function render()
    {
        $query = OperationalProcess::with(['account.region', 'account.device'])
            ->where('pic_user_id', Auth::id())
            ->whereIn('status', ['RECEIVED', 'ON_PROGRESS']);

        if (!empty($this->search)) {
            $searchTerm = '%' . trim($this->search) . '%';
            $query->where(function ($q) use ($searchTerm) {
                $q->whereHas('account', function ($accountQuery) use ($searchTerm) {
                    $accountQuery->where('tiktok_username', 'like', $searchTerm)
                        ->orWhere('google_email', 'like', $searchTerm)
                        ->orWhere('account_number', 'like', $searchTerm)
                        ->orWhereHas('region', function ($regionQuery) use ($searchTerm) {
                            $regionQuery->where('name', 'like', $searchTerm)
                                ->orWhere('code', 'like', $searchTerm);
                        })
                        ->orWhereHas('device', function ($deviceQuery) use ($searchTerm) {
                            $deviceQuery->where('phone_number', 'like', $searchTerm)
                                ->orWhere('device_identifier', 'like', $searchTerm);
                        });
                })
                ->orWhere('period', 'like', $searchTerm);
            });
        }

        $processes = $query->get();

        // Ensure processesData is populated for all returned items if not yet set
        foreach ($processes as $process) {
            if (!isset($this->processesData[$process->id])) {
                $this->processesData[$process->id] = [
                    'follower' => $process->follower,
                    'period' => $process->period,
                    'status' => $process->status === 'RECEIVED' ? 'ON_PROGRESS' : $process->status,
                    'account_status' => optional($process->account)->account_status ?? 'ACTIVE',
                    'notes' => $process->notes,
                    'phone_number' => optional($process->account?->device)->phone_number,
                ];
            }
        }

        $totalCount = OperationalProcess::where('pic_user_id', Auth::id())
            ->whereIn('status', ['RECEIVED', 'ON_PROGRESS'])
            ->count();

        return view('livewire.operasional.processing.index', [
            'processes' => $processes,
            'totalCount' => $totalCount,
        ])->layout('layouts.app');
    }
}
