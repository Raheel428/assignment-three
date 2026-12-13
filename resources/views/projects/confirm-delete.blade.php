@extends('layouts.app')

@section('title', 'Delete project')

@section('content')
<section class="panel delete-panel" 
         aria-labelledby="delete-heading">
    <div class="delete-copy">
       <h1 id="delete-heading">Delete project</h1>
    
    <p>
        Are you sure you want to delete
        <strong>{{ $project->title }}</strong>?
    </p>
    
    <p>This permanently removes the project.</p>
</div>

    <form method="POST"
          action="{{ route('projects.destroy', $project) }}"
          class="form-actions">
        @csrf 
        @method('DELETE')
        
        <button type="submit" 
                class="button button-danger">
            Permanently delete project
        </button>

        <a href="{{ route('projects.show', $project) }}"
           class="button button-secondary">
            Cancel
        </a>
    </form>
</section>
@endsection                    
