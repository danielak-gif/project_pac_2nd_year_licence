<x-guest-layout>
    <form action="{{ route('verifyemail.submit') }}" method="POST" class="login-form flex toColumn aligncenter gap20" name="code" id="code">

        @csrf
        <img src="mylogo.svg" class="lelogo" alt="le_logo">
        <div class="">
            
            <a href="/forgotpassword" class="flex flex-start return_page none-decoration mCenter ">
                <i class="fa-solid fa-caret-left fa-jello new-class-for-i" style="color: rgb(255, 255, 255);"></i>
                <h2 class="title1-desktop text-center ">Réinitialisation de mot de passe</h2>
            </a>
        </div>
        <span class="flex reset-infolbl">
            <label class="title1-desktop">Un code à 6 chiffres a été envoyé pour la vérification <?php if (isset($emailpro)) echo " au nom de " . $emailpro ?></label>
        </span>
        <div class="flex wrap content-digits" name="numbers">
            <input  type="number" min="0" max="9" maxlength="1" id="numberone" name="numberone"  class="digit" onKeyUp="suivant(this, 'numbertwo', 1)" required/>        
            <input type="number" class="digit" name="numbertwo" min="0" max="9" maxlength="1"  onKeyUp="suivant(this, 'numberthree', 1)" required>
            <input type="number" class="digit" min="0" max="9" maxlength="1" name="numberthree" id="digit" onKeyUp="suivant(this, 'numberfour', 1)" required>
            <input type="number" class="digit" min="0" max="9" maxlength="1" name="numberfour" id="digit" onKeyUp="suivant(this, 'numberfive', 1)" required>
            <input type="number" class="digit"min="0" max="9" maxlength="1" name="numberfive" id="digit" onKeyUp="suivant(this, 'numbersix', 1)" required>
            <input type="number" class="digit" min="0" max="9" maxlength="1" name="numbersix" id="digit"  required>
            <input type="hidden" name="emailpro" value={{ $emailpro }}>
            <input type="hidden" name="resultat" value={{ $resultat }}>
            <input type="hidden" name="user_id" value={{ $user_id }}>
        </div>
        @error("numbers")
            {{ $message }}
        @enderror
        <button type="submit" class="connexionpwd">Confirmer</button>
        
    </form>
    <script>

        // select  all the input numbers

        document.querySelectorAll('input[type="number"]').forEach(input=>{
            input.oninput = () =>{
                if(input.value.length > input.maxLength) 
                    input.value = input.value.slice(0,input.maxLength);
            };
        });
    </script>

</x-guest-layout>