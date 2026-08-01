<x-app-layout>
    <div class="form-televerser config-user-lbl flex mCenter" >
            <label for="" class="title1-desktop wh-cl ">GESTION DES UTILISATEURS</label>
    </div>
    <br>
    <br>
    <div class="flex mCenter container-for-user">
        <button type="submit" class="  title1-desktop form-televerser config-user wh-cl" name="div-for-user" id="div-for-user">Créer un utilisateur</button>
    </div>
    

    <div id="config-user" name="config-user" class="flex mCenter"></div>

    @if (isset($message) and isset($code) and isset($login))
        <br><br>
        <div style="background-color: var(--anthracite-grey); width: 100vw; height: 180px; display: flex; flex-direction: column; align-items: center;justify-content: center;"  >
            <p class=" title2-desktop wh-cl">{{ $message }}</p>
            <p class=" body-highlighted-desktop wh-cl">Login : {{ $login }}</p>
            <p class="body-highlighted-desktop wh-cl" >Mot de passe : {{ $code }}</p>
        </div>
    @endif
    <br><br>
    <div class="flex mCenter toColumn">
        @if (session('status'))
            <div style="width:70vw; background-color: var(--emerald-green20percent); height: 80px; color: var(--emerald-green); display:flex; justify-content: center; font: var(--title1-desktop); align-items: center; border-radius:10px;">
                {{ session('status') }}
            </div>
        @endif
        
        <br>
       <table >
        <thead>
            <tr>
                <th>#</th>
                <th>Nom</th>
                <th>Prenom</th>
                <th>EmailPro</th>
                <th>Login</th>
                <th>Role</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody> 
            @php
                $ide = 1;
            @endphp
            @if (isset($users))
                @foreach($users as $user)
                <tr>
                    <td>{{ $ide }}</td>
                    <td>{{ $user->nom}}</td>
                    <td>{{ $user->prenom }}</td>
                    <td>{{ $user->emailpro }}</td>
                    <td>{{ $user->login }}</td>
                    <td>
                        @foreach (($user->roles()->get()) as $roles)
                            {{ $roles->nom }}
                        @endforeach 
                    </td>
                    <td class="flex gap20 mCenter">
                        <a href="/update-user/{{ $user->id }}" class="modifier_user">Modifier</a>
                        <a href="/delete-user/{{ $user->id }}" class="supprimer_user">Supprimer</a>
                    </td>
                </tr>
                @php
                    $ide += 1;
                @endphp
                @endforeach
            @endif
        </tbody>
        </table> 
        @if (isset($users))
            {{ $users->links() }}
        @endif
        <br>
        <br>
        
    </div>
    {{-- @if (isset($code))
    
        <?php
        // $_SESSION['thecode'] = $code;
        ?>
    @endif --}}
    
    
    
    
</x-app-layout>