<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Routing\ViewController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeEmail;
use App\Models\Role;

class ConfigUserController extends Controller
{
    public function index(Request $request )      
    {
        $nom = $request->nom;
        $prenom = $request->prenom;
        // 1 . Generation du login
        $login = strtolower($request->nom) . '.' . strtolower($request->prenom);


        $caract = "abcdefghijkmnopqrstuvwxyz0123456789";
        $nb_caract= 5;
        $resultat = "";
        for  ($i=1; $i <= $nb_caract; $i++){

            //On compte le nombre de caractères
            $Nbr = strlen($caract);

            // On choisit un caractère au hasard dans la chaîne sélectionnée :
            $Nbr = mt_rand(0,($Nbr-1));
            $alea = $caract[$Nbr];
            $resultat = $resultat . $alea;
        }
        $code = "Token{$resultat}";

        $user = User::create([ 
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'emailpro' => $request->email,
            'login' => $login,
            'password' => Hash::make("$code"),
        ]);

        //4. Attributs des rôles 
        $roleIds = Role::whereIn('nom', $request->roles)->pluck('id');
        $user->roles()->attach($roleIds);
        // foreach (($request->roles) as $elm){
        //     $lesroles = Role::all();
            
        //     $role = Role::where( 'nom', $elm)->get();
        //     $user->roles()->attach($role);
        // }
           

        




        $_SESSION['thecode'] =  $code;
#        Mail::to($user->emailpro)->send(new WelcomeEmail($user));
        $users = User::paginate(10);

        $message = 'Compte créé avec succès';
        return  view('admin/config-users', compact('message', 'login' ,'code', 'users'));
      
    }

    public function liste_user()
    {
        $users = User::with('roles')->paginate(10);
        return view('admin.config-users', compact('users'));
    } 

    public function update_user($id){
        $users = User::with('roles')->findOrFail($id);
        $roles = Role::all();
        return view('admin.update', compact('users','roles'));
    }

    public function update_user_traitement(Request $request){
        $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
            'email' => 'required',
            'roles' => 'nullable|array',
        ]);

        $login = strtolower($request->nom) . '.' . strtolower($request->prenom);

        $user = User::findOrFail($request->id);
        //  Mise à jour des informations de base 
        $user->update([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'emailpro' => $request->email,
            'login' => $login,
        ]);

        // 2. Mise à jour des rôles 
        // sync() supprime automatiquement les anciens rôles et ajoute les nouveaux
        if ($request->has('roles')) {
            $roleIds = Role::whereIn('nom', $request->roles)->pluck('id');
            $user->roles()->sync($roleIds);
        } else {
            //Si  aucun rôle n'a été coché , on détache tout
            $user->roles()->detach();
        }
            
        return redirect('/config-user')->with('status', 'L\'utilisateur a bien été modifié avec succès');

    }

    public function delete_user($id){
        $user = User::findOrFail($id);
        // supprimer la relation dan la table pivot puis l'utilisateur
        $user->roles()->detach();
        $user->delete();
        return redirect('/config-user')->with('status', 'L\'utilisateur a bien été supprimé avec succès');
    }
}
