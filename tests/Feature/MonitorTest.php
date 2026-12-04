<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Monitor;
use App\Models\User;
use App\Jobs\CheckMonitorJob;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Http;

class MonitorTest extends TestCase
{
    use RefreshDatabase;
    
    public function test_user_can_create_monitor_and_dispatch_job(): void
    {
        Queue::fake();

        $user = User::factory()->create();

        $response = $this->actingAs($user)->post("/monitors",[
            'name' => 'Google',
            'url' => 'https://google.com'
        ]);

        $response->assertSessionHasNoErrors();

        $response->assertRedirect();
        $this->assertDatabaseHas('monitors',[
            'user_id'=>$user->id,
            'name' => 'Google',
            'url' => 'https://google.com'
        ]);

        Queue::assertPushed(CheckMonitorJob::class);
    }

    public function test_user_cannot_view_another_users_monitor()
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $monitor = Monitor::create([
            'user_id'=>$userA->id,
            'name' => 'Hacker Target',
            'url' => 'https://hacker.com'
        ]);

        $response = $this->actingAs($userB)->get("/monitors/{$monitor->id}");
        $response->assertForbidden();
    }

    public function test_job_records_failed_ping_and_creates_incident()
    {
        Http::fake(['https://brokensite.com' => Http::response('Server Error', 500)]);

        $user = User::factory()->create();

        $monitor = Monitor::create([
            'user_id' => $user->id,
            'name' => 'Broken Site',
            'url' => 'https://brokensite.com'
        ]);

        CheckMonitorJob::dispatchSync($monitor);

        $this->assertDatabaseHas('ping_checks', [
            'monitor_id' => $monitor->id,
            'is_up' => false,
            'status_code' => 500,
        ]);

        $this->assertDatabaseHas('incidents', [
            'monitor_id' => $monitor->id,
            'resolved_at' => null
        ]);
    }
}
