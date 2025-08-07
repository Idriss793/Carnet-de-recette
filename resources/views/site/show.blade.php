@extends('layouts.app')

@section('content')
<a href="{{route('recette.index')}}" class="btn-close float-end" aria-label="Fermer"></a>
<div class="card" style="width:40rem;">
    <img src="{{asset('storage/'.$recette->image)??asset('image/image.png')}}" class="card-img-top" alt="">
    <div class="card-body">
        <h5 class="card-title">{{$recette->nom}}</h5>
        <h4 class="card-title">Auteur:{{$recette->auteur}}</h4>
        <p class="card-text">{{$recette->description}}</p>
        <h4>Ingrédiant</h4>
        <p class="card-text">{{$recette->ingrediant}}</p>
        <h4>Préparation</h4>
        <p class="card-text">{{$recette->preparation}}</p>
    </div>
</div>
@endsection