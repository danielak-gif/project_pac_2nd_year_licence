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
                <li>
                    <a href="/predict">Prédiction</a>
                </li>
                <li>
                    <a href="/config-user">config User</a>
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
                    <a href="">Contact</a>
                </li> 
            <div>
            @endguest
            </div>
        </div>
</footer> 