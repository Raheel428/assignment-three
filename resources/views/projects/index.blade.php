@extends('layouts.app')

@section('title', 'Browse projects')

@section('content')
    <header class="page-heading">
        <div>
            <p class="page-eyebrow">Project workspace</p>
            <h1>Browse projects</h1>
            <p class="page-intro">
                Explore software projects, follow their phases and manage your own work.
            </p>
        </div>
        
        @auth
            <a class="button button-light"
               href="{{ route('projects.create') }}">
                <span aria-hidden="true">+</span>
                Create project
            </a>
        @endauth
    </header>            

<section class="panel" 
         aria-labelledby="search-heading">
     <h2 id="search-heading">Find a project</h2>

      <p id="search-help" class="hint">
          Search by title or start date. If you enter both, either can match.
          Select a phase to narrow the results.
      </p> 
        
    <form method="GET" 
          action="{{ route('projects.index') }}"
          id="project-filters"
          class="search-form project-filters" 
          aria-describedby="search-help">
        <div class="field">
            <label for="title">Project title</label>
            <input type="text" 
                   id="title" 
                   name="title"
                   maxlength="150" 
                   placeholder="Search project titles"
                   value="{{ $searchTitle }}">
        </div> 
           
        <div class="field">
            <label for="start-date">Start date</label>
            <input type="date" 
                   id="start-date" 
                   name="start_date"
                   value="{{ $startDate }}">
         </div>

         <div class="field">
             <label for="phase">Phase</label>
             <select id="phase" name="phase">
                 <option value="">All phases</option>
                 @foreach (\App\Models\Project::PHASES as $value => $label)
                      
                     <option value="{{ $value }}"
                         @selected($selectedPhase === $value)>
                         {{ $label }}
                     </option>
                 @endforeach
             </select> 
         </div> 
          
         <div class="filter-toolbar">
             @auth 
                 <label class="filter-toggle"
                        for="mine">
                     <input type="checkbox"
                            id="mine"
                            name="mine"
                            value="1"
                            @checked($onlyMine)>
                     Only my projects
                 </label>
             @endauth            

             <div class="form-actions">
                 <button type= "submit" 
                         class="button">
                     Apply filters 
                 </button>

                <a class="button button-secondary"
                   href="{{ route('projects.index') }}">
                    Clear
                </a>        
            </div>
        </div>    
    </form> 

    @include('projects._active-filters')
</section>         

<div class="projects-toolbar">
    <h2>Projects ({{ $projects->total() }})</h2>

    <div class="project-sort">
         <label for="project-sort">Sort by</label>

         <select id="project-sort"
                 name="sort"
                 form="project-filters"
                 aria-describedby="sort-help">
             <option value="newest" @selected($sort === 'newest')>
                Newest first
             </option>
             <option value="oldest" @selected($sort === 'oldest')>
                Oldest first
            </option>
            <option value="title" @selected($sort === 'title')>
                Title A-Z 
            </option>
        </select>
        
        <p id="sort-help" class="sort-help">
            Changes update the results.
        </p>
        
        <noscript>
            <button type="submit"
                    form="project-filters"
                    class="button button-secondary">
                Sort
            </button>
        </noscript>
    </div>
</div>                    

<div class="project-grid">
    @if ($projects->count() >0)
        <div class="project-list-head" aria-hidden="true">
            <span>Project</span>
            <span>Phase</span>
            <span>Start date</span>
            <span>Action</span>
        </div>
    @endif
    
    @forelse ($projects as $project)
        <article class="project-card" aria-labelledby="project-{{ $project->pid }}">
            <div class="project-summary">
                <h3 id="project-{{ $project->pid }}">
                    {{ $project->title }}
                </h3>

                <p>{{ $project->short_description }}</p>
            </div>
            
            <p class="project-phase">
                <span class="project-label">Phase:</span>

                <span class="phase"
                      data-phase="{{ $project->phase }}">
                    {{ ucfirst($project->phase) }}
                </span>    
            </p>
            
            <p class="project-start">
                <span class="project-label">Start date:</span>
                <time datetime="{{ $project->start_date->format('Y-m-d') }}"> {{ $project->start_date->format('d M Y') }}</time>
            </p>
            
            <a class="button button-secondary project-action" 
               href="{{ route('projects.show', $project) }}"
               aria-label="View details for {{ $project->title }}">
                View details
                <span aria-hidden="true">→</span>
            </a>
        </article>
    @empty
        <p class="empty-state">No projects found.</p>
    @endforelse
</div>                    

@if ($projects->hasPages())
    <nav class="pagination" aria-label="Project pages">
        @if (!$projects->onFirstPage())
            <a class="button button-secondary"
               href="{{ $projects->previousPageUrl() }}" rel="prev">
                Previous
            </a>
        @endif

        <span>
            Page {{ $projects->currentPage() }} of {{ $projects->lastPage()
}}
       </span>

       @if ($projects->hasMorePages())
           <a class="button button-secondary"
              href="{{ $projects->nextPageUrl() }}" rel="next">
              Next
           </a>
        @endif
    </nav>
@endif 
@endsection           
