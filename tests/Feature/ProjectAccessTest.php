<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_blocks_non_owners(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $original = [
            'title' => 'Protected project',
            'start_date' => '2026-12-01',
            'end_date' => '2026-12-20',
            'short_description' => 'Original.',
            'phase' => 'design',
        ];

        $project = $owner
            ->projects()
            ->create($original);

        $changes = $original;
        $changes['title'] = 'Changed title';

        $this->actingAs($other);

        $this->put(
            route('projects.update', $project),
            $changes
        )->assertForbidden();

        $this->delete(
            route('projects.destroy', $project)
        )->assertForbidden();

        $expected = array_merge($original, [
            'pid' => $project->getKey(),
            'uid' => $owner->getKey(),
        ]);

        $this->assertDatabaseHas(
            'projects',
            $expected
        );
    }

    public function test_guests_can_browse(): void
    {
        $owner = User::factory()->create();

        $project = $owner
            ->projects()
            ->create([
                'title' => 'Public project',
                'start_date' => '2026-12-01',
                'end_date' => '2026-12-20',
                'short_description' => 'Visible.',
                'phase' => 'design',
            ]);

        $this->assertGuest();

        $this
            ->get(route('projects.index'))
            ->assertOk()
            ->assertSee('Public project');

        $this->get(
            route('projects.show', $project)
        )->assertOk()
            ->assertSee('Public project')
            ->assertSee($owner->email);
    }

    public function test_ignores_forged_uid(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($owner);

        $response = $this->post(
            route('projects.store'),
            [
                'title' => 'Ownership test',
                'start_date' => '2026-12-08',
                'end_date' => '2026-12-20',
                'short_description' => 'Ownership',
                'phase' => 'design',
                'uid' => $other->getKey(),
            ]
        );

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('projects', [
            'title' => 'Ownership test',
            'uid' => $owner->getKey(),
        ]);

        $project = $owner
            ->projects()
            ->where('title', 'Ownership test')
            ->sole();

        $response->assertRedirect(
            route('projects.show', $project)
        );

        $this->assertDatabaseMissing('projects', [
            'title' => 'Ownership test',
            'uid' => $other->getKey(),
        ]);
    }

    public function test_owner_can_manage(): void
    {
        $owner = User::factory()->create();

        $data = [
            'title' => 'Owner project',
            'start_date' => '2026-12-08',
            'end_date' => '2026-12-20',
            'short_description' => 'Owner test.',
            'phase' => 'design',
        ];

        $project = $owner
            ->projects()
            ->create($data);

        $data['title'] = 'Updated project';
        $data['phase'] = 'development';

        $this->actingAs($owner);

        $response = $this->put(
            route('projects.update', $project),
            $data
        );

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(
            route('projects.show', $project)
        );

        $this->assertDatabaseHas('projects', [
            'pid' => $project->getKey(),
            'uid' => $owner->getKey(),
            'title' => 'Updated project',
            'phase' => 'development',
        ]);

        $this->delete(
            route('projects.destroy', $project)
        )->assertRedirect(route('projects.index'));

        $this->assertDatabaseMissing('projects', [
            'pid' => $project->getKey(),
        ]);
    }
}
