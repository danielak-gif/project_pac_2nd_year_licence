<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\RedirectResponse;
use App\Mail\PasswordCreateEmail;
use Illuminate\Support\Facades\Mail;
use App\Mail\EmailVerificationEmail;

class AuthController extends Controller
{
    public function login()
    {   
        if(Auth::check()) {
            return redirect()->route('site.view');
        }
        return view('auth.login');
    }
    public function doLogin(Request $request)
    {
        $credentials = $request->validate([
            'login' => ['required'],
            'password' => ['required'],
        ]);

    
        $_SESSION['thelogin'] =  $request->login;
        //$request = $request->validated();
        

        if(Auth::attempt($credentials)){
            $request->session()->regenerate();
            return redirect()->route('site.view');
        }

        return back()->withErrors(['login' => 'Login or password is wrong']);
    }

    public function logout(){
        Auth::logout();
        return redirect()->route('auth.login');
    }

    public function index_predict()
    {   
        if(!Auth::check()) {
            return view('auth.login');
        }
    }

    public function forgotpassword()
    {   
        if(Auth::check()) {
            return redirect()->route('site.view');
        }

        return view('auth/forgotpassword');
    }

    public function doforgotpassword(Request $request)
    {
        $login_credential = $request->validate([
            'emailpro' => 'required',
        ]);
       
        $user = User::where('emailpro', $login_credential['emailpro'])->first();
        if ($user) {
            $emailpro = $request->emailpro;
            $user_id = $user->id;

        $caract = "0123456789";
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

            $_SESSION['theresultat'] =  $resultat;
        
            Mail::to($user->emailpro)->send(new EmailVerificationEmail($user));

            return view('auth/verify-email', compact('emailpro', 'resultat', 'user_id'));
        }        

        return back()->withErrors(['emailpro' => 'Email  is wrong']);
    }

    public function verifyemail(){
        if(Auth::check()) {
            return redirect()->route('site.view');
        }
        return view('auth/verify-email');
    }

    public function resetpassword(){
        if(Auth::check()) {
            return redirect()->route('site.view');
        }
        return view('auth/reset_password');
    }

    public function doverifyemail(Request $request){
        $numbers_creditentials = $request->validate([
            'numberone' => 'required',
            'numbertwo' => 'required',
            'numberthree' => 'required',
            'numberfour' => 'required',
            'numberfive' => 'required',
            'numbersix' => 'required',
        ]);
        $nb1 = $request->numberone;
        $nb2 = $request->numbertwo;
        $nb3 = $request->numberthree;
        $nb4 = $request->numberfour;
        $nb5 = $request->numberfive;
        $nb6 = $request->numbersix;

        $verify = "{$nb1}{$nb2}{$nb3}{$nb4}{$nb5}{$nb6}";
        $resultat = $request->resultat;
        if($resultat !== $verify){
            return back()->withErrors(['verify' => 'Code de vérification incorrecte']);
        }

        $user = User::find($request->user_id);

        if ($user){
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
            $newcode = "Token{$resultat}";
            $user->password = Hash::make("$newcode");
            

            $_SESSION['thenewcode'] =  $newcode;
            Mail::to($user->emailpro)->send(new PasswordCreateEmail($user));

            $user->update();
            return redirect()->route('auth.resetpassword');
            
        }
        
    }


}
