<?php

namespace App\Http\Controllers;

use App\Models\Recette;
use Illuminate\Http\Request;

class RecetteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //utilisation du query builder pour effectuer une requête sql
        $query=Recette::query();

        //récupération du mot recherche et recherche a partir du nom ou de la description
        if($search= $request->search){
            $query->where('nom', 'like', '%' . $search . '%')
              ->orWhere('description', 'like', '%' . $search . '%');
        }
        //récuperation du résultat trouver
        $recettes=$query->get();

        return view('site.index',compact('recettes','search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('site.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'nom'=>['required','string','max:200'],
            'image'=>['nullable', 'file', 'image', 'max:2048'],
            'description'=>['nullable','string'],
            'ingrediant'=>['required','string'],
            'preparation'=>['required','string'],
            'auteur'=>['nullable','string','max:200']
        ]);

         if ($request->hasFile('image')){
            $path= $request->file('image')->store('images','public');
        }else{
            $path = null;
        }

        Recette::create([
          'nom'=>$request->nom,
          'image'=>$path,
          'description'=>$request->description,
          'ingrediant'=>$request->ingrediant,
          'preparation'=>$request->preparation,
          'auteur'=>$request->auteur
        ]);

       

        return redirect('/recette')->with('status','Recette ajouter avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $recette= Recette::findOrFail($id);
       return view('site.show',compact('recette'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $recette=Recette::findOrFail($id);
        return view('site.edit',compact('recette'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //récupération de l'image depuis la requête et le stocker dans le storage
        if ($request->hasFile('image')){
            $path= $request->file('image')->store('images','public');
        }else{
            $path = null;
        }

        //récupération des données
        $recette=Recette::findOrFail($id);
        //Mise a jour des données
        $recette->update([
          'nom'=>$request->nom,
          'image'=>$path,
          'description'=>$request->description,
          'ingrediant'=>$request->ingrediant,
          'preparation'=>$request->preparation,
          'auteur'=>$request->auteur
        ]);
        return redirect('/recette')->with('status', 'recette mise à jours avec succes');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $category = Recette::findOrFail($id);
        $category->delete();
        return redirect('/recette')->with('status','Recette supprimer avec succès');
    }

  

}
