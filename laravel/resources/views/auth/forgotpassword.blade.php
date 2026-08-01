<x-guest-layout>
    <form action="{{ route('forgotpassword.submit') }}" method="POST" class="login-form flex toColumn gap20 aligncenter">
        @csrf
        <img src="mylogo.svg" class="lelogo" alt="le_logo">
        <a href="/login" class="flex flex-start return_page none-decoration mCenter">
                <i class="fa-solid fa-caret-left fa-jello new-class-for-i" style="color: rgb(255, 255, 255);"></i>
                <h2 class="title1-desktop correct_margin">Mot de passe oublié</h2>
        </a>
        <span class="flex info-email">
            <label class="title2-desktop" for="email">Entrer l'adresse e-mail associé à votre compte pour recevoir un lien afin de regagner l'accès à votre compte</label>
        </span>
        <div>
            <input type="text" name="emailpro" class="email_input" id="emailpro" placeholder="email@gmail.com">
            <br>
            <div class="flex mCenter">
                @error("verify")
                    {{ $message }}
                @enderror
            </div>
            
        </div>
        <button type="submit" class="connexionpwd">Confirmer</button>

    </form> 
</x-guest-layout>
    

    