<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>@yield('title', 'Projects') | Project Portfolio</title>

    <link rel="preconnect"
    href="https://fonts.googleapis.com">
    <link rel="preconnect"
    href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;600;700&amp;display=swap">
  
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    <script src="{{ asset('js/site.js') }}" defer></script>
</head>
<body>
    <a class="skip-link" href="#main-content">Skip to main content</a>

    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" href="{{ route('projects.index') }}">
                <span class="brand-mark" aria-hidden="true">P</span>
                <span>Project Portfolio</span>
            </a>    

            @auth
                <span class="nav-user">
                    <span class="user-avatar" aria-hidden="true"> 
                        {{ strtoupper(substr(auth()->user()->username, 0,
                        1)) }}
                    </span>
                    <span>
                        Signed in as {{ auth()->user()->username }}
                    </span>
                </span>
            @endauth                

            <nav class="site-nav" aria-label="Main navigation">
                <a href="{{ route('projects.index') }}"
                   @if (request()->routeIs('projects.index'))
                       aria-current="page"
                   @endif>
                    Browse projects
                </a>        
                
                @auth
                <a href="{{ route('projects.create') }}"
                   @if (request()->routeIs('projects.create'))
                       aria-current="page"
                    @endif>
                     Create project
                </a>     
    
                <form method="POST"
                      action="{{ route('logout') }}"
                          class="nav-logout">
                        @csrf
                        <button type="submit" class="nav-button">
                            Sign out 
                        </button>
                    </form>   
                @else
                    <a href="{{ route('login') }}"
                       @if (request()->routeIs('login'))
                           aria-current="page"
                        @endif>
                        Sign in
                    </a>       

                    <a href="{{ route('register') }}"
                       @if (request()->routeIs('register'))
                           aria-current="page"
                        @endif>
                         Create account
                    </a>        
                @endauth 
            </nav>            
        </div>
    </header>
    
    <main id="main-content" class="container" tabindex="-1">
        @if (session('status'))
            <p class="notice" role="status">
                {{ session('status') }}
            </p>
        @endif 
        
        @if ($errors->any())
            @php
                $errorFieldIds = [
                    'title' => 'title',
                    'start_date' => 'start-date',
                    'end_date' => 'end-date',
                    'short_description' => 'short-description',
                    'phase' => 'phase',
                    'username' => 'username',
                    'email' => 'email',
                    'password' => 'password',
                    'password_confirmation' => 'password_confirmation',
                ];
            @endphp
            
            <div id="error-summary"
                 class="error-summary"
                 role="alert"
                 tabindex="-1">
                 <p>Please check the following:</p>

                 <ul>
                    @foreach ($errors->getMessages() as $field => $fieldMessages)
                        @foreach ($fieldMessages as $message)
                        
                             <li>
                                @if (isset($errorFieldIds[$field]))
                                   <a href="#{{ $errorFieldIds[$field] }}">{{ 
                                $message }}</a>
                                @else
                                    {{ $message }}
                                @endif
                            </li>
                        @endforeach
                    @endforeach 
                 </ul> 
            </div>                                     
        @endif

        @yield('content')
    </main>
    
    <footer class="site-footer">
        <div class="container">
            <p>Project Portfolio</p>
        </div>
    </footer>
</body>
</html>            