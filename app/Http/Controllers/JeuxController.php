<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Http\Requests\CommentRequest;
use App\Http\Requests\JeuRequest;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use App\Models\Jeu;
use App\Models\Etudiant;
use App\Models\Genre;
use App\Models\Comment;
use App\Models\Usager;
use App\Models\JeuUsager;
use App\Models\Prof;
use App\Models\Groupe;
use Illuminate\Support\Facades\Log;

class JeuxController extends Controller
{
    /**
     * Display a listing of the resource.
     * 
     * @return \Illuminate\View\View;
     */
    public function index() : View
    {
        $jeuxPopulaire = Jeu::all()
            ->sortByDesc('rating')
            ->sortByDesc('joueursSimultaneParM');

        $jeuxRecent = Jeu::all()
            ->sortByDesc('dateDeSortie')
            ->take(3);

        $jeuxMeilleur = Jeu::all()
            ->sortByDesc('rating')
            ->take(3);

        $jeuxJC = Jeu::all()
            ->sortByDesc('joueursSimultaneParM')
            ->take(3);

        $jeuxMoinsPop = Jeu::all()
            ->sortBy('joueursSimultaneParM')
            ->take(3);

        $jeux = array (
            $jeuxPopulaire,
            $jeuxRecent,
            $jeuxMeilleur,
            $jeuxJC,
            $jeuxMoinsPop
        );

        return View('jeux.index', compact('jeux'));
    }

    public function browse()
    {
        return View('jeux.browse');
    }

    public function details()
    {
        return View('jeux.details');
    }

    public function streams()
    {
        return View('jeux.streams');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $genres = Genre::all();

        return View('jeux.create', compact('genres'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(JeuRequest $request)
    {
        try {
            $usager_id = Auth::user()->id;
            $jeu = new Jeu();
            $jeu->genre_id = $request->genre_id;
            $jeu->created_by = $usager_id;
            $jeu->nom = $request->nom;
            $jeu->developpeur = $request->developpeur;
            // $jeu->photo = $request->photo;
            // $jeu->showPhoto1 = $request->showPhoto1;
            // $jeu->showPhoto2 = $request->showPhoto2;
            // $jeu->showPhoto3 = $request->showPhoto3;
            // $jeu->showVideo = $request->showVideo;
            $jeu->description = $request->description;
            $jeu->joueursSimultaneParM = $request->joueursSimultaneParM;
            $jeu->rating = $request->rating;
            $jeu->size = $request->size;
            $jeu->dateDeSortie = $request->dateDeSortie;
            $jeu->created_at = now();

            $uploadedFile1 = $request->file('photo');
            $nomFichierUnique1 = str_replace(' ', '_', $jeu->nom) . '-' . uniqid() . '.' . $uploadedFile1->extension();
            $uploadedFile2 = $request->file('showPhoto1');
            $nomFichierUnique2 = str_replace(' ', '_', $jeu->nom) . '-' . uniqid() . '.' . $uploadedFile2->extension();
            $uploadedFile3 = $request->file('showPhoto2');
            $nomFichierUnique3 = str_replace(' ', '_', $jeu->nom) . '-' . uniqid() . '.' . $uploadedFile3->extension();
            $uploadedFile4 = $request->file('showPhoto3');
            $nomFichierUnique4 = str_replace(' ', '_', $jeu->nom) . '-' . uniqid() . '.' . $uploadedFile4->extension();
            $uploadedFile5 = $request->file('showVideo');
            $nomFichierUnique5 = str_replace(' ', '_', $jeu->nom) . '-' . uniqid() . '.' . $uploadedFile5->extension();

            try{
                $request->photo->move(public_path('img/jeux'), $nomFichierUnique1);
                $request->showPhoto1->move(public_path('img/jeux'), $nomFichierUnique2);
                $request->showPhoto2->move(public_path('img/jeux'), $nomFichierUnique3);
                $request->showPhoto3->move(public_path('img/jeux'), $nomFichierUnique4);
                $request->showVideo->move(public_path('img/jeux'), $nomFichierUnique5);
            }
            catch(\Symfony\Component\HttpFoundation\File\Exception\FileException $e) {
                Log::error("Erreur lors du téléversement du fichier. ", [$e]);
            }

            $jeu->photo = $nomFichierUnique1;
            $jeu->showPhoto1 = $nomFichierUnique2;
            $jeu->showPhoto2 = $nomFichierUnique3;
            $jeu->showPhoto3 = $nomFichierUnique4;
            $jeu->showVideo = $nomFichierUnique5;

            $jeu->save();

            return redirect()->route('jeux.index')->with('success', 'Le jeu a été créé avec succès.');
        }
        catch (\Throwable $e) {
            Log::debug($e);
            return redirect()->route('jeux.index')->withErrors(['Une erreur s\'est produite lors de la création du jeu. ']);
        }
        return redirect()->route('jeux.index');
    }

    public function storeUsagerJeu(Request $request)
    {
        try {
            $jeu = Jeu::find($request->jeu_id);
            $usager = Usager::find($request->usager_id);

            if($jeu->usagers->contains($usager)){
                Log::debug("La relation existe déjà");
            }
            else {
                $jeu->usagers()->attach($usager);
                $jeu->save();
            }

            return redirect()->route('jeux.index');
        }
        catch (\Throwable $e) {
            Log::debug($e);
            return redirect()->route('jeux.index');
        }

        return redirect()->route('jeux.index');
    }

    public function storeComments(CommentRequest $request, Jeu $jeu)
    {
        try {
            $comment = new Comment();
            $comment->usager_id = Auth::user()->id;
            $comment->jeu_id = $jeu->id;
            $comment->comment = $request->comment;
            $comment->created_at = now();
            $comment->save();
            return redirect()->route('jeux.show', [$jeu])->with('success', 'Le commentaire a été ajouté avec succès.');
        }
        catch (\Throwable $e) {
            Log::debug($e);
            return redirect()->route('jeux.show', [$jeu])->withErrors(['Une erreur s\'est produite lors de l\'ajout du commentaire. ']);
        }
    }

    public function download(Jeu $jeu)
    {
        try {
            $usager = Auth::user();

            if($jeu->usagers->contains($usager)){
                Log::debug("La relation existe déjà");
                return redirect()->route('jeux.show', [$jeu])->with('error', 'Le jeu avait déjà été enregistré.');
            }
            else {
                $jeuUsager = new JeuUsager();
                $jeuUsager->usager_id = Auth::user()->id;
                $jeuUsager->jeu_id = $jeu->id;
                $jeuUsager->created_at = now();
                $jeuUsager->save();
                return redirect()->route('jeux.show', [$jeu])->with('success', 'Le jeu a été enregistré avec succès.');
            }
        }
        catch (\Throwable $e) {
            Log::debug($e);
            return redirect()->route('jeux.show', [$jeu])->withErrors(['Une erreur s\'est produite lors de l\'enregistrement du jeu. ']);
        }
    }

    /**
     * Display the specified resource.
     * 
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show(Jeu $jeu)
    {
        $usagers = Usager::where('id', $jeu->created_by)->get();
        $etudiants = Etudiant::all();
        $profs = Prof::all();

        return View('jeux.show', compact('jeu', 'usagers', 'etudiants', 'profs'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Jeu $jeu)
    {
        $genres = Genre::all();

        return View('jeux.modify', compact('jeu', 'genres'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(JeuRequest $request, Jeu $jeu)
    {
        try{
            $jeu->genre_id = $request->genre_id;
            $jeu->nom = $request->nom;
            $jeu->developpeur = $request->developpeur;
            // $jeu->photo = $request->photo;
            // $jeu->showPhoto1 = $request->showPhoto1;
            // $jeu->showPhoto2 = $request->showPhoto2;
            // $jeu->showPhoto3 = $request->showPhoto3;
            // $jeu->showVideo = $request->showVideo;
            $jeu->description = $request->description;
            $jeu->joueursSimultaneParM = $request->joueursSimultaneParM;
            $jeu->rating = $request->rating;
            $jeu->size = $request->size;
            $jeu->dateDeSortie = $request->dateDeSortie;
            
            $uploadedFile1 = $request->file('photo');
            $nomFichierUnique1 = str_replace(' ', '_', $jeu->nom) . '-' . uniqid() . '.' . $uploadedFile1->extension();
            $uploadedFile2 = $request->file('showPhoto1');
            $nomFichierUnique2 = str_replace(' ', '_', $jeu->nom) . '-' . uniqid() . '.' . $uploadedFile2->extension();
            $uploadedFile3 = $request->file('showPhoto2');
            $nomFichierUnique3 = str_replace(' ', '_', $jeu->nom) . '-' . uniqid() . '.' . $uploadedFile3->extension();
            $uploadedFile4 = $request->file('showPhoto3');
            $nomFichierUnique4 = str_replace(' ', '_', $jeu->nom) . '-' . uniqid() . '.' . $uploadedFile4->extension();
            $uploadedFile5 = $request->file('showVideo');
            $nomFichierUnique5 = str_replace(' ', '_', $jeu->nom) . '-' . uniqid() . '.' . $uploadedFile5->extension();

            try{
                $request->photo->move(public_path('img/jeux'), $nomFichierUnique1);
                $request->showPhoto1->move(public_path('img/jeux'), $nomFichierUnique2);
                $request->showPhoto2->move(public_path('img/jeux'), $nomFichierUnique3);
                $request->showPhoto3->move(public_path('img/jeux'), $nomFichierUnique4);
                $request->showVideo->move(public_path('img/jeux'), $nomFichierUnique5);
            }
            catch(\Symfony\Component\HttpFoundation\File\Exception\FileException $e) {
                Log::error("Erreur lors du téléversement du fichier. ", [$e]);
            }

            $jeu->photo = $nomFichierUnique1;
            $jeu->showPhoto1 = $nomFichierUnique2;
            $jeu->showPhoto2 = $nomFichierUnique3;
            $jeu->showPhoto3 = $nomFichierUnique4;
            $jeu->showVideo = $nomFichierUnique5;

            $jeu->save();
            
            return redirect()->route('jeux.profile')->with('success', "Modification de " . $jeu->nom . " réussi!");
        }
        catch(\Throwable $e){
            Log::debug($e);
            return redirect()->route('jeux.profile')->withErrors(['La modification n\'a pas fonctionné']);
        }
    }

    public function delete(Jeu $jeu)
    {
        return View('jeux.delete', compact('jeu'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try{
            $jeu = Jeu::findOrFail($id);
            $jeu->usagers()->detach();
            $jeu->delete();
            return redirect()->route('jeux.profile')->with('success', "Suppression de " . $jeu->nom . " réussi!");
        }
        catch(\Throwable $e){
            Log::debug($e);
            return redirect()->route('jeux.profile')->withErrors(['La suppression n\'a pas fonctionné']);
        }
    }
}
