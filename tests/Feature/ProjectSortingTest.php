<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectSortingTest extends TestCase
{
    use RefreshDatabase;

    public function test_project_sort_orders(): void
    {
        $owner = User::factory()->create();

        $a = $this->project($owner, 'Zulu', '2026-12-10');
        $b = $this->project($owner, 'Alpha', '2026-12-01');
        $c = $this->project($owner, 'Alpha', '2026-12-10');
        $d = $this->project($owner, 'Middle', '2026-12-05');

        $orders = [
            'default' => [$c, $a, $d, $b],
            'newest' => [$c, $a, $d, $b],
            'oldest' => [$b, $d, $a, $c],
            'title' => [$b, $c, $d, $a],
        ];

        foreach ($orders as $sort => $models) {
            $parameters = $sort === 'default'
                ? []
                : ['sort' => $sort];

            $expected = array_map(
                fn ($project) => $project->getKey(),
                $models
            );

            $selected = $sort === 'default'
                ? 'newest'
                : $sort;

            $response = $this->get(
                route('projects.index', $parameters)
            );

            $response->assertOk()
                ->assertViewHas('sort', $selected);

            $actual = $response
                ->viewData('projects')
                ->getCollection()
                ->modelKeys();

            $this->assertSame(
                $expected,
                $actual,
                'Incorrect order for: '.$sort
            );
        }
    }

    public function test_rejects_invalid_sort(): void
    {
        $index = route('projects.index');

        $this->from($index)
            ->get(route('projects.index', [
                'sort' => 'unsupported',
            ]))
            ->assertRedirect($index)
            ->assertSessionHasErrors('sort');
    }

    private function project(
        User $owner,
        string $title,
        string $startDate
    ): Project {
        return $owner->projects()->create([
            'title' => $title,
            'start_date' => $startDate,
            'end_date' => '2026-12-20',
            'short_description' => 'Sorting test.',
            'phase' => 'design',
        ]);
    }
}
