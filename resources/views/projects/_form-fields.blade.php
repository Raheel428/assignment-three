@php
    $title = old('title', $project?->title ?? '');
    $startDate = old('start_date', $project?->start_date?->format('Y-m-d') ?? '');
    $endDate = old('end_date', $project?->end_date?->format('Y-m-d') ?? '');
    $description = old('short_description', $project?->short_description ?? '');
    $selectedPhase = old('phase', $project?->phase ?? '');
@endphp    

      <div class="field">
            <label for="title">Project title</label>
            <input type="text"
                   id="title"
                   name="title"
                   maxlength="150"
                   value="{{ is_string($title) ? $title : '' }}"
                   aria-invalid="{{ $errors->has('title') ? 'true' : 'false' }}"
                   aria-describedby="title-help{{ $errors->has('title') ? ' title-error' : '' }}"
                   required>

            <p id="title-help" class="hint">
                Maximum 150 characters.
            </p>
            
            @error('title')
                <p id="title-error" class="field-error">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="project-dates">
            <div class="field">
                <label for="start-date">Start date</label>

                <input type="date"
                       id="start-date"
                       name="start_date"
                       value="{{ is_string($startDate) ? $startDate : '' }}"
                       aria-invalid="{{ $errors->has('start_date') ? 'true' : 'false' }}"
                       @if ($errors->has('start_date'))
                           aria-describedby="start-date-error"
                       @endif    
                       required>

                @error('start_date')
                    <p id="start-date-error" class="field-error">{{ $message }}</p> 
                @enderror          
            </div>
            
            <div class="field">
                <label for="end-date">End date</label>
                <input type="date"
                       id="end-date"
                       name="end_date"
                       value="{{ is_string($endDate) ? $endDate : '' }}"
                       aria-invalid="{{ $errors->has('end_date') ? 'true' : 'false' }}"
                       aria-describedby="end-date-help{{ $errors->has('end_date') ? ' end-date-error' : '' }}"
                       required>

                <p id="end-date-help" class="hint">
                    Use the start date or a later date.
                </p>

                @error('end_date')
                    <p id="end-date-error" class="field-error"> {{ $message }}</p>
                @enderror    
            </div>
        </div>
        
        <div class="field">
            <label for="short-description">Short description</label>
            <textarea id="short-description"
                      name="short_description"
                      rows="4"
                      maxlength="255"
                      aria-invalid="{{ $errors->has('short_description') ? 'true' : 'false' }}"
                      aria-describedby="description-help{{ $errors->has('short_description') ? ' description-error' : '' }}"
                      required>{{ is_string($description) ?
                      $description : '' }}</textarea>
            
            <p id="description-help" class="hint">
                Maximum 255 characters.
            </p>

            @error('short_description')
                <p id="description-error" class="field-error">{{ $message }}</p>
            @enderror    
        </div>
        
        <div class="field">
            <label for="phase">Phase</label>
            <select id="phase" 
                    name="phase"
                    aria-invalid="{{ $errors->has('phase') ? 'true' : 'false' }}"
                    @if ($errors->has('phase'))
                        aria-describedby="phase-error"
                    @endif    
                    required>
                <option value="">Choose a phase</option>
                
                @foreach (\App\Models\Project::PHASES as $value => $label)
                    <option value="{{ $value }}"
                            @selected($selectedPhase === $value)> 
                        {{ $label }}
                    </option>    
                @endforeach
            </select> 
            @error('phase')
                <p id="phase-error" class="field-error">{{ $message }}</p>
            @enderror    
        </div>
        