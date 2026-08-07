<footer>
        <div class="flex boxed_footer">
            <div class="flex toColumn">
                <img src="{{ asset('mylogo.svg') }}" alt="le_logo" class="thelogo">
                <p style=" margin-left: 20px; font-size: 16px; color:var(--off-white);">Un outil de référence pour la prédiction</p>
            </div>


            <!--   création des liens Accueil, Prédiction, Contact, Dashboard -->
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
                    <a href="">Info Modele</a>
                </li> 
            <div>
            @endguest
            </div>
        </div>
</footer> 