<?php

namespace App\Livewire\Staff\YellowCart;

use Livewire\Component;

class Process extends Component
{
    public $accountId;

    public function mount($id)
    {
        $this->accountId = $id;
    }

    public function render()
    {
        return <<<'HTML'
        <div>
            <h2>Proses Keranjang Kuning Detail Placeholder</h2>
        </div>
        HTML;
    }
}
