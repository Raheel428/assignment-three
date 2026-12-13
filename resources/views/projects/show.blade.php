@extends('layouts.app')

@section('title', 'Project details')

@section('content')
    <a class="back-link" href="{{ route('projects.index') }}">
        <span aria-hidden="true">←</span>
         Back to projects
    </a>
    
    <article aria-labelledby="project-heading">
        <header class="page-heading detail-heading">
            <div>
                <p class="page-eyebrow">Project details</p>
                <h1 id="project-heading">{{ $project->title }}</h1>
                <p class="page-intro">{{ $project->short_description }}</p>
            </div> 

         <span class="phase" data-phase="{{ $project->phase }}">
             {{ \App\Models\Project::PHASES[$project->phase] }}
         </span>
     </header>

     <div class="project-detail-layout">
         <section class="panel project-schedule"
                  aria-labelledby="schedule-heading">
            <h2 id="schedule-heading">Project schedule</h2>     

            <dl class="schedule-dates">
                <div>
                    <dt>Start date</dt>
                    <dd>
                       <time datetime="{{ $project->start_date->format('Y-m-d') }}">
                           {{ $project->start_date->format('d M Y') }}
                       </time>
                    </dd>
                </div>            
                <div>
                    <dt>End date</dt>
                    <dd>
                        <time datetime="{{ $project->end_date->format('Y-m-d') }}">
                             {{ $project->end_date->format('d M Y') }}
                        </time>
                    </dd> 
                </div>
            </dl>    

            <h2 id="phase-heading">Current project phase</h2>
            <ol class="phase-steps" aria-labelledby="phase-heading" role="list">
                @foreach (\App\Models\Project::PHASES as $value => $label)
                    <li @if ($project->phase === $value) aria-current="step" @endif>
                        <span class="phase-step-number" aria-hidden="true">
                            
                            {{ $loop->iteration }}
                        </span>
                        <span>{{ $label }}</span>
                
                        @if ($project->phase === $value)
                            <strong class="phase-current">Current</strong>
                        @endif    
                    </li>
                @endforeach
            </ol>
    
            @canany(['update', 'delete'], $project)
                <div class="form-actions detail-actions">
                    @can('update', $project)
                        <a class="button"
                           href="{{ route('projects.edit', $project) }}">

                            Edit project
                        </a>
                    @endcan       
                
                    @can('delete', $project)
                        <a class="button button-secondary button-danger-outline"
                           href="{{ route('projects.confirm-delete', $project) }}">
        
                            Delete project
                        </a>
                    @endcan        
                </div>
            @endcanany 
        </section>
    
        <aside class="panel project-owner" aria-labelledby="owner-heading">
           <h2 id="owner-heading">Project owner</h2>
           <div class="owner-identity">
                <span class="user-avatar" aria-hidden="true">

                   {{ strtoupper(substr($project->owner->username, 0, 1)) }}
                </span>
                <p class="owner-name"> {{ $project->owner->username }}</p>
            </div>
        
            <p class="owner-contact">
                <a href="mailto:{{ $project->owner->email }}">
                     {{ $project->owner->email }}
                </a>
            </p>
        
            @can('update', $project)
                <p class="hint">You own this project.</p>
            @endcan    
        </aside>
      </div>
    </article>
@endsection                    