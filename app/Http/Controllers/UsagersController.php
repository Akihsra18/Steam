<?php

namespace App\Http\Controllers;

use App\Http\Requests\UsagerRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\GroupeRequest;
use App\Http\Requests\CommentRequest;
use App\Http\Requests\JeuRequest;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use App\Models\Jeu;
use App\Models\Etudiant;
use App\Models\Prof;
use App\Models\Genre;
use App\Models\Comment;
use App\Models\Usager;
use App\Models\Groupe;
use App\Models\JeuUsager;
use Database\Seeders\UsagersSeeder;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;

class UsagersController extends Controller
{
    public function login(UsagerRequest $request)
    {
        $reussi = Auth::attempt(['email' => $request->email, 'password' => $request->password]);

        if($reussi){
            return redirect()->route('jeux.index') ->with('success', "Connexion réussie");
        }
        else{
            return redirect()->route('login')->withErrors(['Informations invalides']);
        }
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
 
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    
        return redirect()->route('jeux.index')->with('success', "Deconnexion réussie");
    }

    public function showLoginForm()
    {
        return View('usagers.showLoginForm');
    }

    public function showRegisterForm()
    {
        return View('usagers.showRegisterForm');
    }

    public function register(UsagerRequest $request)
    {
        try {            
            $usager = new Usager();
            $usager->email = $request->email;
            $usager->password = Hash::make($request->password);
            $usager->nomUsager = $request->nomUsager;
            $usager->nom = $request->nom;
            $usager->prenom = $request->prenom;
            $usager->role = $request->role;
            $usager->save();

            if($usager->role == 'etudiant'){
                $etudiant = new Etudiant();
                $etudiant->groupe_id = null;
                $etudiant->prenom = $usager->prenom;
                $etudiant->nom = $usager->nom;
                $etudiant->courriel = $usager->email;
                $etudiant->save();
            }

            if($usager->role == 'etudiantInfo'){
                $etudiant = new Etudiant();
                $etudiant->groupe_id = null;
                $etudiant->prenom = $usager->prenom;
                $etudiant->nom = $usager->nom;
                $etudiant->courriel = $usager->email;
                $etudiant->save();
            }

            if($usager->role == 'professeur'){
                $prof = new Prof();
                $prof->prenom = $usager->prenom;
                $prof->nom = $usager->nom;
                $prof->courriel = $usager->email;
                $prof->save();
            }

            if(Auth::check() && Auth::user()->role == 'professeur'){
                return redirect()->route('usagers.index')->with('success', 'L\'usager a été créé avec succès.');
            }
            else{
                return redirect()->route('login')->with('success', 'L\'usager a été créé avec succès.');
            }
        }
        catch (\Throwable $e) {
            Log::debug($e);
            if(Auth::check() && Auth::user()->role === 'professeur'){
                return redirect()->route('usagers.index')->with('error', 'Informations invalides.');
            }
            else{
                return redirect()->route('login')->with('error', 'Informations invalides.');
            }
        }
    }

    public function profile()
    {
        $usager = Auth::user();
    
        $jeux = Jeu::all();

        $jeuxEnregistres = array();

        foreach($jeux as $jeu){
            if($jeu->usagers->contains($usager)){
                $jeuxEnregistres[] = $jeu;
            }
        }

        $jeuxCrees = Jeu::where('created_by', $usager->id)->get();

        $etudiants = Etudiant::all();

        return View('jeux.profile', compact('usager', 'jeux', 'jeuxEnregistres', 'jeuxCrees', 'etudiants'));
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $usagers = Usager::all();

        return View('usagers.index', compact('usagers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return View('usagers.create');
    }

    public function createGr()
    {
        $profs = Prof::all();
        $groupes = Groupe::all();
        $etudiants = Etudiant::where('groupe_id', null)->get();

        return View('usagers.createGr', compact('profs', 'groupes', 'etudiants'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(GroupeRequest $request)
    {
        try {            
            $groupe = new Groupe();
            $groupe->prof_id = $request->prof_id;
            $groupe->numero = $request->numero;
            $groupe->save();

            $etudiants = Etudiant::where('groupe_id', null)->get();

            foreach($request->etudiant_id as $etudiant_id){
                foreach($etudiants as $etudiant){
                    if($etudiant->id == $etudiant_id){
                        $etudiant->groupe_id = $groupe->id;
                        $etudiant->save();
                    }
                }
            }

            return redirect()->route('jeux.profile')->with('success', 'Le groupe a été créé avec succès.');
        }
        catch (\Throwable $e) {
            Log::debug($e);
            return redirect()->route('jeux.profile')->with('error', 'Informations invalides.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Usager $usager)
    {
        return View('usagers.modify', compact('usager'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UsagerRequest $request, Usager $usager)
    {
        try{
            $usager->email = $request->email;
            $usager->password = Hash::make($request->password);
            $usager->nomUsager = $request->nomUsager;
            $usager->nom = $request->nom;
            $usager->prenom = $request->prenom;
            $usager->role = $request->role;
            $usager->save();

            if($request->role === 'etudiantInfo' || 'etudiant'){
                $etudiant = Etudiant::where('courriel', $request->email)->get();
                $etudiant->prenom = $request->prenom;
                $etudiant->nom = $request->nom;
                $etudiant->courriel = $request->email;
                $etudiant->save();
            }

            if($request->role === 'professeur'){
                $prof = Prof::where('courriel', $request->email)->get();
                $prof->prenom = $request->prenom;
                $prof->nom = $request->nom;
                $prof->courriel = $request->email;
                $prof->save();
            }

            return redirect()->route('jeux.profile')->with('success', "Modification de l\'usager " . $usager->email . " réussi!");
        }
        catch(\Throwable $e){
            Log::debug($e);
            return redirect()->route('jeux.profile')->withErrors(['La modification n\'a pas fonctionné']);
        }
    }

    public function delete(Usager $usager)
    {
        return View('usagers.delete', compact('usager'));
    }
    
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try{
            $usager = Usager::findOrFail($id);

            if(Auth::user() == $usager){
                $usager->jeux()->detach();
                $usager->delete();
                return redirect()->route('login')->with('success', 'Suppression de l\'usager ' . $usager->email . ' réussi!');
            }
            else{
                $usager->jeux()->detach();
                $usager->delete();
                return redirect()->route('jeux.profile')->with('success', 'Suppression de l\'usager ' . $usager->email . ' réussi!');
            }
        }
        catch(\Throwable $e){
            Log::debug($e);
            return redirect()->route('jeux.profile')->withErrors(['La suppression n\'a pas fonctionné']);
        }
    }
}
