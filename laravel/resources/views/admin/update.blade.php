<x-app-layout >
    <div class="flex toColumn gap20 mCenter">
        <h1 class="title1-desktop wh-cl">MODIFIER UN UTILISATEUR</h1>
    <form action='/update-user/traitement' method="POST" class=" new_project">
        <br>
        <input type="text" name="id" id="" style="display: none;"  value="{{ $users->id }}">
        <div class="flex space-between w350">
            <label for="nom" class="title1-desktop ">Nom</label>
            <input type="text" name="nom" id="nom" class="" value="{{ $users->nom }}">
        </div>
        <br>
        <div class="flex space-between w350">
            <label for="prenom" class="title1-desktop ">Prenom</label>
            <input type="text" name="prenom" id="prenom"  value="{{ $users->prenom }}">
        </div>
        <br>
        <div class="flex space-between w350">
            <label for="email" class="title1-desktop ">Email</label>
            <input type="text" name="email" id="email"  value="{{ $users->emailpro }}">
        </div>
        <br>
        <div class="flex space-between w350">
            <label for="roles[]" class="title1-desktop ">Role</label>
            <select name="roles[]" multiple>
                <option value="{{ $users->role }}">{{ $users->role }}</option>
                <option value="ADMINISTRATEUR">ADMINISTRATEUR</option>
                <option value="AUDITEUR">AUDITEUR</option>
                <option value="DECIDEUR">DECIDEUR</option>
                <option value="AGENT_MARITIME">AGENT_MARITIME</option>
                <option value="DATA_ANALYST">DATA_ANALYST</option>
            </select>
        </div>
        <br>
        <div class="text-center">
            <button type="submit" class="form-televerser wh-cl title2-desktop btn_add_user" name="add_user">CONFIRMER</button>
        </div>
    </form>
    </div>
    
</x-app-layout>


