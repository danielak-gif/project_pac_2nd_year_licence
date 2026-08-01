<header>
        <div class="flex boxed_header">
            <div>
                <img src="{{ asset('mylogo.svg') }}" alt="le_logo" class="thelogo">
            </div>
            <!--   création des liens A a   """""ccueil, Prédiction, Contact, Dashboard -->
            
                
            @if (isset($_SESSION['thelogin'])) 
                SESSION['thelogin'] = $login;
            
                
            @endif
            @auth
            <nav class="flex header-menu">
                <li>
                    <a href="/">Accueil</a>
                </li>
                <li>
                    <a href="/predict">Prédiction</a>
                </li>
                <li>
                    <a href="/config-user">config User</a>
                </li>
                <div>
                    
                    <a href="{{ route('logout') }}">Se déconnecter</a>
                    
                </div>         
            </nav>
            @endauth
            @guest
            <nav class="flex header-menu">
                <li>
                    <a href="/">Accueil</a>
                </li>
                <li>
                    <a href="{{ route('auth.login') }}">Prédiction</a>
                </li>
                <li>
                    <a href="{{ route('auth.login') }}">Dashboard</a>
                </li>      
                <li>
                    <a style=" background: var(--ocean-blue); border-radius: 12px; height:19px; border-width: 25px; border:none;" href="{{ route('auth.login') }}">Se connecter</a>
                </li>     
            </nav>
            @endguest
        </div>
    </header>