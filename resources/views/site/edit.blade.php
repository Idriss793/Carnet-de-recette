@extends('layouts.app')



@section('content')
<div class="card">
    <div class="card-header">
        <h4> Créer une nouvelle recette<a href="{{route('recette.index')}}" class="btn btn-danger float-end">retour</a>
        </h4>
    </div>
    <div class="card-body">
        <form action="{{route('recette.update', $recette->id)}}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label>Nom</label>
                <input type="text" name="nom" class="form-control" value="{{$recette->nom}}">
                @if($recette->image)
                    <img src="{{ asset('storage/' . $recette->image) }}" alt="Image actuelle" width="150">
                @endif

                @error('nom') <span class="text-danger">{{$message}} </span>@enderror
            </div>
            <div class="mb-3">
                <label>Image</label>
                <input type="file" name="image" class="form-control" value="{{$recette->image}}">
                @error('image') <span class="text-danger">{{$message}}</span> @enderror
            </div>
             <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" id="description" rows="4" >{{$recette->description}}</textarea>
                @error('description') <span class="text-danger">{{$message}}</span> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Ingrédient</label>
                <textarea name="ingrediant" class="form-control" id="ingrediant" rows="4" >{{$recette->ingrediant}}</textarea>
                @error('ingrediant') <span class="text-danger">{{$message}}</span> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Préparation</label>
                  <textarea class="form-control" id="preparation" name="preparation" rows="4"  >{{$recette->preparation}}</textarea>
                @error('preparation') <span class="text-danger">{{$message}}</span> @enderror
            </div>

            <div class="mb-3">
                <label>Auteur</label>
                <input type="text" id="auteur" name="auteur" class="form-control" value="{{$recette->auteur}}">
                @error('auteur') <span class="text-danger">{{$message}}</span> @enderror
            </div>
            <div class="mb-3">
                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </div>
            
        </form>
    </div>
</div>
@endsection