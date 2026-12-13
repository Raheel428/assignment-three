@extends('layouts.app')

@section('title', 'Sign in')

@section('content')
<section class="panel auth-panel" aria-labelledby="login-heading">
    <h1 id="login-heading">Sign in</h1>

    <p class="hint">
        Sign in to manage your projects.
    </p>
    
    <form method="POST"
          action="{{ route('login.store') }}"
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

                @if ($errors->has('username'))
                    aria-describedby="username-error"
                @endif    
                required
            >

            @error('username')
                <p id="username-error" class="field-error">{{ $message }}</p>
            @enderror    
        </div>

        <div class="field">
            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                autocomplete="current-password"
                aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"

                @if ($errors->has('password'))
                    aria-describedby="password-error"
                @endif    
                required
            >
            
            @error('password')
               <p id="password-error" class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="button">
                Sign in
            </button>
            
            <a href="{{ route('register') }}" 
               class="button button-secondary">
                Create an account
            </a>
        </div>
    </form>
</section>
@endsection                
        
