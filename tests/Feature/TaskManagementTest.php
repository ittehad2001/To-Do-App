<?php

namespace Tests\Feature;

use App\Enums\TaskStatus;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class TaskManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_tasks(): void
    {
        $this->get(route('tasks.index'))->assertRedirect(route('login'));
    }

    public function test_authenticated_users_can_view_the_task_board(): void
    {
        $user = User::factory()->create();

        Task::factory()->count(2)->for($user)->create();

        $this->actingAs($user)
            ->get(route('tasks.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Tasks/Index')
                ->has('tasks', 2)
                ->has('statusOptions'));
    }

    public function test_users_can_create_tasks(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('tasks.store'), [
                'title' => 'Ship the report',
                'description' => 'Include Q1 numbers.',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('tasks.index'));

        $this->assertDatabaseHas('tasks', [
            'user_id' => $user->id,
            'title' => 'Ship the report',
            'description' => 'Include Q1 numbers.',
            'status' => TaskStatus::Pending->value,
        ]);
    }

    public function test_users_can_update_their_tasks(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->for($user)->create([
            'title' => 'Old',
            'status' => TaskStatus::Pending,
        ]);

        $this->actingAs($user)
            ->patch(route('tasks.update', $task), [
                'title' => 'New title',
                'description' => 'Updated notes',
                'status' => TaskStatus::InProgress->value,
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('tasks.index'));

        $task->refresh();

        $this->assertSame('New title', $task->title);
        $this->assertSame('Updated notes', $task->description);
        $this->assertSame(TaskStatus::InProgress, $task->status);
    }

    public function test_users_cannot_update_tasks_they_do_not_own(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $task = Task::factory()->for($owner)->create();

        $this->actingAs($intruder)
            ->from(route('tasks.index'))
            ->patch(route('tasks.update', $task), [
                'title' => 'Hijacked',
            ])
            ->assertForbidden();

        $this->assertSame($owner->id, $task->fresh()->user_id);
        $this->assertNotSame('Hijacked', $task->fresh()->title);
    }

    public function test_users_can_delete_their_tasks(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->for($user)->create();

        $this->actingAs($user)
            ->delete(route('tasks.destroy', $task))
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('tasks.index'));

        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_users_cannot_delete_tasks_they_do_not_own(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $task = Task::factory()->for($owner)->create();

        $this->actingAs($intruder)
            ->delete(route('tasks.destroy', $task))
            ->assertForbidden();

        $this->assertDatabaseHas('tasks', ['id' => $task->id]);
    }
}
