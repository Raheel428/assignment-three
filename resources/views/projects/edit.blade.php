@extends('layouts.app')

@section('title', 'Edit project')

@section('content')
<div class="project-editor">
    <a class="back-link" href="{{ route('projects.index') }}">
        <span aria-hidden="true">←</span>
        Back to projects
    </a>
    
    <header class="page-heading">
        <div>
            <p class="page-eyebrow">Project workspace</p>
            <h1>Edit project</h1>
            <p class="page-intro">Update the details for {{ $project->title }}.</p>
        </div>
    </header>
    
    <div class="project-editor-layout">
        <section class="panel project-form-panel" aria-labelledby="form-heading">
            <h2 id="form-heading">Project details</h2>
            <p id="project-form-help" class="hint">All fields are required.</p>

            <form method="POST"
                  action="{{ route('projects.update', $project) }}"
                  class="project-form"
                  aria-describedby="project-form-help">
                @csrf 
                @method('PUT')
                
                @include('projects._form-fields', ['project' => $project])

                <div class="form-actions">
                    <button type="submit" class="button">Save changes</button>

                    <a class="button button-secondary"
                       href="{{ route('projects.show', $project) }}">
                        Cancel
                    </a>
                </div>
            </form>
        </section>
        
        <aside class="panel project-owner" aria-labelledby="owner-heading">
            <h2 id="owner-heading">Project owner</h2>

            <div class="owner-identity">
                <span class="user-avatar" aria-hidden="true">
                    {{ strtoupper(substr(auth()->user()->username, 0, 1)) }}
                
                </span>
                <p class="owner-name">{{ auth()->user()->username }}</p>
            </div>
            
            <p class="owner-contact">
                <a href="mailto:{{ auth()->user()->email }}">
                    {{ auth()->user()->email }}
                </a> 
            </p>
            
            <p class="hint">You own this project.</p>
        </aside>
    </div>
</div>
@endsection            

        
                 
                       