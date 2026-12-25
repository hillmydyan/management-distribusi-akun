<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\AccountVerification;
use App\Models\MarketingHolder;
use App\Models\Region;
use App\Models\User;
use App\Livewire\Hr\Distribution\Index;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SelectAllDistributionTest extends TestCase
{
    use RefreshDatabase;

    protected function makeValidAccount(string $username): Account
    {
        $account = Account::create([
            'account_number' => 'ACC-TEST-' . $username,
            'tiktok_username' => $username,
            'google_email' => $username . '@test.local',
            'google_password' => encrypt('x'),
            'account_status' => 'ACTIVE',
            'account_source' => 'NEW',
        ]);

        AccountVerification::create([
            'account_id' => $account->id,
            'status' => 'VALID',
            'verified_at' => now(),
        ]);

        return $account;
    }

    protected function actingAsTestUser()
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        return $user;
    }

    public function test_select_all_checks_every_row()
    {
        $this->actingAsTestUser();
        $accounts = collect(range(1, 5))->map(fn($i) => $this->makeValidAccount("user{$i}"));

        Livewire::test(Index::class)
            ->set('selectAll', true)
            ->assertSet('selectAll', true);

        $component = Livewire::test(Index::class)->set('selectAll', true);
        foreach ($accounts as $account) {
            $this->assertTrue($component->get('distributionsData')[$account->id]['is_distribute']);
        }
    }

    public function test_select_all_then_toggle_off_unchecks_every_row()
    {
        $this->actingAsTestUser();
        $accounts = collect(range(1, 5))->map(fn($i) => $this->makeValidAccount("off{$i}"));

        $component = Livewire::test(Index::class)
            ->set('selectAll', true)
            ->set('selectAll', false);

        foreach ($accounts as $account) {
            $this->assertFalse($component->get('distributionsData')[$account->id]['is_distribute']);
        }
        $this->assertFalse($component->get('selectAll'));
    }

    public function test_checking_every_row_manually_activates_select_all()
    {
        $this->actingAsTestUser();
        $accounts = collect(range(1, 3))->map(fn($i) => $this->makeValidAccount("manual{$i}"));

        $component = Livewire::test(Index::class);
        foreach ($accounts as $account) {
            $component->set("distributionsData.{$account->id}.is_distribute", true);
        }

        $component->assertSet('selectAll', true);
    }

    public function test_unchecking_one_row_after_select_all_deactivates_select_all()
    {
        $this->actingAsTestUser();
        $accounts = collect(range(1, 4))->map(fn($i) => $this->makeValidAccount("partial{$i}"));

        $component = Livewire::test(Index::class)->set('selectAll', true);

        $firstId = $accounts->first()->id;
        $component->set("distributionsData.{$firstId}.is_distribute", false);

        $component->assertSet('selectAll', false);
        $this->assertTrue($component->instance()->isIndeterminate);
    }

    public function test_select_all_survives_delete_of_some_accounts()
    {
        $this->actingAsTestUser();
        $accounts = collect(range(1, 5))->map(fn($i) => $this->makeValidAccount("del{$i}"));

        $component = Livewire::test(Index::class)->set('selectAll', true);

        // Simulate distributing (removing) 2 accounts out from under the component,
        // then force a data reload the way loadData() would happen on next render.
        $accounts->take(2)->each(fn($a) => $a->delete());
        $component->call('loadData');

        $remaining = $accounts->slice(2);
        foreach ($remaining as $account) {
            $this->assertTrue($component->get('distributionsData')[$account->id]['is_distribute'] ?? false);
        }
        // selectAll should remain true since all *remaining* rows are still selected
        $component->assertSet('selectAll', true);
    }

    public function test_simpan_semua_only_submits_checked_rows_with_holder_and_no_duplicates()
    {
        $this->actingAsTestUser();
        $holder = MarketingHolder::create(['name' => 'Holder A', 'status' => 'ACTIVE']);
        $accounts = collect(range(1, 3))->map(fn($i) => $this->makeValidAccount("submit{$i}"));

        $component = Livewire::test(Index::class)->set('selectAll', true);

        foreach ($accounts as $account) {
            $component->set("distributionsData.{$account->id}.holder_id", $holder->id);
        }

        $component->call('simpanSemua');

        $this->assertDatabaseCount('account_distributions', 3);
        foreach ($accounts as $account) {
            $this->assertDatabaseHas('account_distributions', [
                'account_id' => $account->id,
                'holder_id' => $holder->id,
                'status' => 'DISTRIBUTED',
            ]);
        }

        // After save, distributed accounts drop out of the dataset entirely.
        $component->assertSet('selectAll', false);
        $this->assertCount(0, $component->get('distributionsData'));

        // Calling simpanSemua again must not create duplicates (no-op, nothing left to submit).
        $component->call('simpanSemua');
        $this->assertDatabaseCount('account_distributions', 3);
    }

    public function test_select_all_with_empty_dataset_stays_false()
    {
        $this->actingAsTestUser();

        Livewire::test(Index::class)
            ->assertSet('selectAll', false)
            ->assertSet('isIndeterminate', false);
    }
}

