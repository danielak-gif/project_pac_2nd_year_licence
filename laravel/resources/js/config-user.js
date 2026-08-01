const divForUser = document.getElementById('div-for-user');

if (divForUser) {
    divForUser.addEventListener('click', (event)=> {
        event.preventDefault();
        console.log("L'utilisateur a cliqué sur  créer un utilisateur")
        const configUser = document.getElementById('config-user');
        if (configUser) {
            configUser.innerHTML = ``;
            let htmlConfigUser = `
                <form action='/add-user'" method="POST" class="new_project">

                    

                    <br>
                    <div class="flex space-between w350">
                        <label for="nom" class="title1-desktop ">Nom</label>
                        <input type="text" name="nom" id="nom" class="">
                    </div>
                    <br>
                    <div class="flex space-between w350">
                        <label for="prenom" class="title1-desktop ">Prenom</label>
                        <input type="text" name="prenom" id="prenom" placeholder="">
                    </div>
                    <br>
                    <div class="flex space-between w350">
                        <label for="email" class="title1-desktop ">Email</label>
                        <input type="text" name="email" id="email" placeholder="">
                    </div>
                    <br>
                    <div class="flex space-between w350">
                        <label for="roles[]" class="title1-desktop ">Role</label>
                        <select name="roles[]" multiple>
                            <option value="">-- Choisissez une valeur --</option>
                            <option value="ADMINISTRATEUR">ADMINISTRATEUR</option>
                            <option value="AUDITEUR">AUDITEUR</option>
                            <option value="DECIDEUR">DECIDEUR</option>
                            <option value="AGENT_MARITIME">AGENT_MARITIME</option>
                            <option value="DATA_ANALYST">DATA_ANALYST</option>
                        </select>
                    </div>
                    <br>
                    <div class="text-center">
                        <button type="submit" class="wh-cl btn_add_user bg_emerald_green" name="add_user">CONFIRMER</button>
                    </div>
                </form>
            `
            configUser.innerHTML = htmlConfigUser;
        }
    })
}

