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
                @can('view-prediction') 
                <li>
                    <a href="/predict">Prédiction</a>
                </li>
                @endcan
                @can('manage-users')
                <li>
                    <a href="/config-user">config User</a>
                </li>
                @endcan
                @can('view-model-performance')
                <li>
                    <a href="{{ route('info-model.view') }}">Info Modele</a>
                </li>
                @endcan
                <li>
                    
                    <a href="{{ route('logout') }}" style="border-radius: 12px; border-width: 35px; border:none ; background : var(--emerald-green); text-decoration: none;">Se déconnecter</a>
                    
                </li>         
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
                    <a href="{{ route('auth.login') }}">Info Modele</a>
                </li>      
                <li>
                    <a style=" background: var(--bright-blue); border-radius: 12px; border-width: 25px; border:none;" href="{{ route('auth.login') }}">Se connecter</a>
                </li>     
            </nav>
            @endguest
        </div>
    </header>