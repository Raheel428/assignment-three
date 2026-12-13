@php
   $filterQuery = array_filter([
   'title' => $searchTitle,
   'start_date' => $startDate,
   'phase' => $selectedPhase,
   'mine' => $onlyMine ? '1' : null,
   'sort' => $sort,
   ], fn ($value) => $value !== null && $value !== '');

   $activeFilterLabels = [];

   if ($searchTitle !== '') {
       $activeFilterLabels['title'] = 'Title: ' . $searchTitle;
   }

   if ($startDate !== null) {
       $activeFilterLabels['start_date'] = 'Starts: ' 
       . date('d M Y', strtotime($startDate));
   }

   if ($selectedPhase !== '') {
       $activeFilterLabels['phase'] = 'Phase: '
           . \App\Models\Project::PHASES[$selectedPhase];
   }

   if($onlyMine) {
    $activeFilterLabels['mine'] = 'Only my projects';
   }
@endphp

@if ($activeFilterLabels)
    <ul class="active-filters" aria-label="Active filters" role="list">
        @foreach ($activeFilterLabels as $filterName => $filterLabel)
            @php
                $remainingQuery = $filterQuery;
                unset($remainingQuery[$filterName]);
            @endphp
            
            <li>
                <a class="filter-chip"
                   href="{{ route('projects.index', $remainingQuery)
}}"
                   aria-label="Remove filter: {{ $filterLabel }}">
                    <span>{{ $filterLabel }}</span>
                    <span aria-hidden="true">×</span>
                </a>
            </li>        
        @endforeach
    </ul>
@endif        
