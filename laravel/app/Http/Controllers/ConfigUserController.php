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
        $nom_pt = strtolower($nom);
        $prenom_pt = strtolower($prenom);
        $login = "{$nom_pt}.{$prenom_pt}";

        $caract = "abcdefghijkmnopqrstuvwxyz0123456789@!&$";
        $nb_caract= 6;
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

        foreach (($request->roles) as $elm){
            $lesroles = Role::all();
            
            $role = Role::where( 'nom', $elm)->get();
            $user->roles()->attach($role);
        }
           

        




        $_SESSION['thecode'] =  $code;
#        Mail::to($user->emailpro)->send(new WelcomeEmail($user));
        $users = User::paginate(10);

        $message = 'Compte créé avec succès';
        return  view('admin/config-users', compact('message', 'login' ,'code', 'users'));
      
    }

    public function liste_user()
    {
        $users = User::paginate(10);
        return view('admin.config-users', compact('users'));
    } 

    public function update_user($id){
        $users = User::find($id);
        return view('admin.update', compact('users'));
    }

    public function update_user_traitement(Request $request){
        $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
            'email' => 'required',
        ]);
        $nom = $request->nom;
        $prenom = $request->prenom;
        $nom_pt = strtolower($nom);
        $prenom_pt = strtolower($prenom);
        $login = "{$nom_pt}.{$prenom_pt}";

        $user = User::find($request->id);
        $user->nom = $request->nom;
        $user->prenom = $request->prenom;
        $user->emailpro = $request->email;
        $user->login = $login;


        $roles = $user->roles()->get();
        
        $array_roles = array();
        foreach (($request->roles) as $elm){
            # Réindexation
            $array_roles = array_values($array_roles); 
            $array_roles[] = $elm;
        }
        

        $count = count($array_roles);
        $i = 0;    
        foreach (($roles->toArray()) as $arrays){
            $i += 1; 
        }

        $count_ini = count($roles->toArray());
        if ($i > 1){
            
            
            if ($count_ini == $count){
                $i = 0;
                foreach (($roles->toArray()) as $array){
                    $i += 1;
                    $the_roles = Role::find($array["id"]);
                    $user->roles()->detach($the_roles);
                    $role = Role::where( 'nom', $array_roles[$i-1])->get();
                    $user->roles()->attach($role);
                }
            }


            if ($count_ini < $count){
                $i = 0;
                foreach (($roles->toArray()) as $array){
                    $i += 1;
                    $the_roles = Role::find($array["id"]);
                    $user->roles()->detach($the_roles);
                    $role = Role::where( 'nom', $array_roles[$i-1])->get();
                    $user->roles()->attach($role);
                }

                for ($t = $i; $t< $count + 1; $t++){
                    $role = Role::where( 'nom', $array_roles[$t-1])->get();
                    $user->roles()->attach($role);
                }
            }

            if ($count_ini > $count){
                $i = 0;
                foreach (($roles->toArray()) as $array){
                    $i += 1;
                    if ($i > $count){
                        $the_roles = Role::find($array["id"]);     
                        $user->roles()->detach($the_roles);
                        
                    }else {
                        $the_roles = Role::find($array["id"]);
                        $user->roles()->detach($the_roles);
                        $role = Role::where( 'nom', $array_roles[$i-1])->get();
                        $user->roles()->attach($role);
                    }
                }
            }

        }else {

            if ($count_ini == $count){
                foreach (($roles->toArray()) as $array){
                    $i += 1;
                    $the_roles = Role::find($array["id"]);
                    $user->roles()->detach($the_roles);
                    $role = Role::where( 'nom', $array_roles[0])->get();
                    $user->roles()->attach($role);
                }
            }


            if ($count_ini < $count){
                $i = 0;
                foreach (($roles->toArray()) as $array){
                for ($t = $i; $t< $count; $t++){
                    $i += 1;
                    if ($i > $count_ini){

                        $role = Role::where( 'nom', $array_roles[$i-1])->get();    
                        $user->roles()->attach($roles);
                    }else {

                        $the_roles = Role::find($array["id"]);
                        $user->roles()->detach($the_roles);
                        $role = Role::where( 'nom', $array_roles[$i-1])->get();
                        $user->roles()->attach($role);
                    }    
                }
                }
            }
        }          
      
               
            $user->update();
            return redirect('/config-user')->with('status', 'L\'utilisateur a bien été modifié avec succès');

    }

    public function delete_user($id){
        $user = User::find($id);
        $user->delete();
        return redirect('/config-user')->with('status', 'L\'utilisateur a bien été supprimé avec succès');
    }
}
