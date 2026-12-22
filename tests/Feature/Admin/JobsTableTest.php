<?php

namespace Tests\Feature\Admin;

use App\Filament\Resources\Jobs\Pages\ManageJobs;
use App\Models\Job;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class JobsTableTest extends TestCase
{
    use RefreshDatabase;

    public function test_jobs_table_shows_added_date_and_orders_newest_first(): void
    {
        $admin = User::factory()->admin()->create();
        $olderJob = Job::factory()->create([
            'title' => 'Lowongan Lebih Lama',
            'created_at' => now()->subDay(),
        ]);
        $newerJob = Job::factory()->create([
            'title' => 'Lowongan Baru Ditambahkan',
            'created_at' => now(),
        ]);

        Livewire::actingAs($admin)
            ->test(ManageJobs::class)
            ->assertTableColumnExists('created_at')
            ->assertCanSeeTableRecords([$newerJob, $olderJob], inOrder: true);
    }
}
