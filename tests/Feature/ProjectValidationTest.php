<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_rejects_invalid_data(): void
    {
        $owner = User::factory()->create();
        $this->actingAs($owner);

        $createUrl = route('projects.create');

        $this->from($createUrl)
            ->post(route('projects.store'), [
                'title' => '',
                'start_date' => '2026-12-20',
                'end_date' => '2026-12-08',
                'short_description' => 'Test.',
                'phase' => 'unknown',
            ])
            ->assertRedirect($createUrl)
            ->assertSessionHasErrors([
                'title',
                'end_date',
                'phase',
            ]);
        $this->assertDatabaseCount('projects', 0);
    }

    public function test_update_respects_validation_boundaries(): void
    {
        $owner = User::factory()->create();

        $project = $owner->projects()->create([
            'title' => 'Before update',
            'start_date' => '2026-12-01',
            'end_date' => '2026-12-20',
            'short_description' => 'Original.',
            'phase' => 'design',
        ]);

        $validData = [
            'title' => str_repeat('T', 150),
            'start_date' => '2026-12-08',
            'end_date' => '2026-12-08',
            'short_description' => str_repeat('D', 255),
            'phase' => 'design',
        ];

        $this->actingAs($owner)
            ->put(route('projects.update', $project), $validData)
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('projects.show', $project));

        $expected = array_merge($validData, [
            'pid' => $project->getKey(),
            'uid' => $owner->getKey(),
        ]);

        $this->assertDatabaseHas('projects', $expected);

        $invalidData = $validData;
        $invalidData['title'] = str_repeat('T', 151);
        $invalidData['short_description'] = str_repeat('D', 256);
        $invalidData['end_date'] = '2026-12-07';

        $editUrl = route('projects.edit', $project);

        $this->from($editUrl)
            ->put(route('projects.update', $project), $invalidData)
            ->assertRedirect($editUrl)
            ->assertSessionHasErrors([
                'title',
                'short_description',
                'end_date',
            ]);

        $this->assertDatabaseHas('projects', $expected);
    }
}
