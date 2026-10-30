<?php

namespace App\Livewire\Operasional\Completed;

use App\Models\OperationalProcess;
use App\Models\AccountHistory;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    public $search = '';
    public $returnCategories = [];
    public $isAdvertised = [];

    protected $queryString = [
        'search' => ['except' => ''],
    ];

    public function mount()
    {
        $processes = OperationalProcess::with('account')
            ->where('pic_user_id', Auth::id())
            ->where('status', 'COMPLETED')
            ->get();
            
        foreach ($processes as $process) {
            $this->isAdvertised[$process->account_id] = (bool) optional($process->account)->is_advertised;
        }
    }

    public function updatedIsAdvertised($value, $accountId)
    {
        $account = \App\Models\Account::find($accountId);
        if ($account) {
            $account->update(['is_advertised' => $value]);
            session()->flash('message', 'Status iklan akun berhasil diperbarui.');
        }
    }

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
            
            // Reload local data
            $this->mount();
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
        $query = OperationalProcess::with(['account.region'])
            ->where('pic_user_id', Auth::id())
            ->where('status', 'COMPLETED');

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
                        });
                })
                ->orWhere('period', 'like', $searchTerm);
            });
        }

        $processes = $query->latest('completed_at')->get();

        $totalCount = OperationalProcess::where('pic_user_id', Auth::id())
            ->where('status', 'COMPLETED')
            ->count();

        return view('livewire.operasional.completed.index', [
            'processes' => $processes,
            'totalCount' => $totalCount,
        ])->layout('layouts.app');
    }
}
