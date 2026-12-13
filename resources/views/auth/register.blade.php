@extends('layouts.app')

@section('title', 'Create account')

@section('content')
<section class="panel auth-panel" aria-labelledby="register-heading">
    <h1 id="register-heading">Create an account</h1>

    <p class="hint">
        Create an account to manage your projects.
    </p>
    
    <form method="POST"
          action="{{ route('register.store') }}"
          class="account-form">
        @csrf
        
        <div class="field">
            <label for="username">Username</label>
            <input
                type="text"
                id="username"
                name="username"
                maxlength="30"
                autocomplete="username"
                value="{{ is_string(old('username')) ? old('username') : '' }}"
                aria-invalid="{{ $errors->has('username') ? 'true' : 'false' }}"
                aria-describedby="username-help{{ $errors->has('username') ? ' username-error' : '' }}"
                required
            >
            <p id="username-help" class="hint">
                Use English letters, numbers, underscores or hyphens.
                Maximum 30 characters.
            </p>

            @error('username')
                <p id="username-error" class="field-error">{{ $message }}</p>
            @enderror    
        </div>
        
        <div class="field">
            <label for="email">Email address</label>
            <input
                type="email"
                id="email"
                name="email"
                maxlength="254"
                autocomplete="email"
                value="{{ is_string(old('email')) ? old('email') : '' }}"
                aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"

                @if ($errors->has('email'))
                    aria-describedby="email-error"
                @endif    
                required
            > 
            
            @error('email')
                <p id="email-error" class="field-error">{{ $message }}</p>
            @enderror    
        </div> 
        
        <div class="field">
            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                minlength="12"
                autocomplete="new-password"
                aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                aria-describedby="password-help{{ $errors->has('password') ? ' password-error' : '' }}"
                required
            >
            <p id="password-help" class="hint">
                Use at least 12 characters.
            </p>

            @error('password')
                <p id="password-error" class="field-error">{{ $message }}</p>
            @enderror    
        </div>
        
        <div class="field">
            <label for="password_confirmation">Confirm password</label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                minlength="12"
                autocomplete="new-password"
                aria-invalid="{{ $errors->has('password_confirmation') ? 'true' : 'false' }}"
                @if ($errors->has('password_confirmation'))
                    aria-describedby="password-confirmation-error"
                @endif    
                required
            > 

            @error('password_confirmation')
                <p id="password-confirmation-error" class="field-error">{{ $message }}</p>
            @enderror    
        </div>
        
        <div class="form-actions">
            <button type="submit" class="button">
                Create account
            </button>
            
            <a href="{{ route('projects.index') }}"
               class="button button-secondary">
                Back to projects
            </a>
        </div>
    </form> 
</section> 
@endsection             