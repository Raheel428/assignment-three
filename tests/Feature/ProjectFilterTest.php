<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_combined_filters(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $byTitle = $this->project($owner, 'Target title');
        $byDate = $this->project(
            $owner,
            'Date only',
            '2026-12-08'
        );

        $this->project($owner, 'Unrelated project');
        $this->project($other, 'Target foreign');

        $this->project(
            $other,
            'Foreign date',
            '2026-12-08'
        );

        $this->project(
            $owner,
            'Target wrong phase',
            '2026-12-08',
            'development'
        );

        $expected = [
            $byTitle->getKey(),
            $byDate->getKey(),
        ];
        sort($expected);

        $this->actingAs($owner)
            ->get(route('projects.index', [
                'title' => 'Target',
                'start_date' => '2026-12-08',
                'phase' => 'design',
                'mine' => '1',
            ]))
            ->assertOk()
            ->assertViewHas('onlyMine', true)
            ->assertViewHas('selectedPhase', 'design')
            ->assertViewHas('projects', fn ($projects) => $projects->pluck('pid')
                ->sort()->values()->all() === $expected
            );
    }

    public function test_guest_mine_filter_keeps_public_results(): void
    {
        $firstOwner = User::factory()->create();
        $secondOwner = User::factory()->create();

        $first = $this->project($firstOwner, 'First public');
        $second = $this->project(
            $secondOwner,
            'Second public'
        );

        $expected = [$first->getKey(), $second->getKey()];
        sort($expected);

        $this->assertGuest();

        $this->get(route('projects.index', ['mine' => '1']))
            ->assertOk()
            ->assertViewHas('onlyMine', fn ($value) => $value === false
            )
            ->assertViewHas('projects', fn ($projects) => $projects->pluck('pid')
                ->sort()->values()->all() === $expected
            );
    }

    private function project(
        User $owner,
        string $title,
        string $date = '2026-12-01',
        string $phase = 'design'
    ): Project {
        return $owner->projects()->create([
            'title' => $title,
            'start_date' => $date,
            'end_date' => '2026-12-20',
            'short_description' => 'Filter test',
            'phase' => $phase,
        ]);
    }
}
