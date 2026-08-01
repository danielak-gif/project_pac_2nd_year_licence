<x-guest-layout>
    <form action="" class="login-form flex toColumn aligncenter gap20">
        @csrf
        <img src="mylogo.svg" class="lelogo" alt="le_logo">
        <div class="">
            
            <a href="/" class="flex flex-start return_page none-decoration aligncenter">
                <i class="fa-solid fa-caret-left fa-jello new-class-for-i" style="color: rgb(255, 255, 255);"></i>
                <h2 class="title1-desktop correct_margin">Retour à la page d'accueil</h2>
            </a>
        </div>
        <span class="flex reset-infolbl">
            <label class="title1-desktop">Mot de passe réinitialisé avec succès</label>
        </span>
        
        <p class="message_sucess_emailsend body-highlighted-desktop">Un message vous a été envoyé sur votre compte électronique. Veuillez le consulter</p>
    </form>
</x-guest-layout>