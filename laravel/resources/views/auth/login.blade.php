<x-guest-layout>
    <form action="{{ route('login.submit') }}" method="POST" class="login-form flex toColumn aligncenter">
        @csrf
        <img src="mylogo.svg" class="lelogo" alt="le_logo">
        <h2 class="title1-desktop">Bienvenue</h2>
        <p class="title2-desktop">Veuillez vous connecter au site</p>
        <div class="flex toColumn text-center">
            <input type="text" name="login" class="login_input" id="login" placeholder="Nom d'utilisateur">
            @error("login")
            {{ $message }}
            @enderror
        </div>  
        <div class="flex toColumn text-center">
            <input type="password" name="password" id="password" class="password_input" placeholder="Mot de passe">
            {{-- <input type="text" name="" id="password"  class="password_input" placeholder="Mot de passe"> --}}
             @error("password")
            {{ $message }}
            @enderror
        </div>
        <button type="submit"class="connexion">Se connecter</button>
        <a href="{{ route('auth.forgotpassword') }}">Mot de passe oublié</a>
    </form>
</x-guest-layout>


    