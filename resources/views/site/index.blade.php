<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Accueil</title>
</head>
<body>
    <nav class="navbar bg-body-tertiary ">
        <div class="container-fluid justify-content-center">
            <form class="d-flex" role="search">
                <form action="{{ route('recette.index') }}" method="GET" class="mb-4">
                    <div class="input-group">
                        <input class="form-control me-2" type="search" name="search"  placeholder="Search" value="{{ request('search') }}" aria-label="Search">
                        <button class="btn btn-outline-success" type="submit">Search</button>
                    </div>
                    
                </form>
                <a href="{{route('recette.create')}}" class="btn btn-success ms-2" style="width: 270px;" type="submit">Crée une recette</a>
            </form>
        </div>
    </nav>
    <div class="container mt-5">
        <h1>Carnet de Recettes</h1><br><br>
        @if (session('status'))
        <div class="alert alert-success">
            {{session('status')}}
        </div>
        @endif
    
        
        <!-- @if (isset($recette))
            <div class="card" style="width: 22rem;">
                <img src="{{asset('img/image.png')}}" class="card-img-top" alt="...">
                <div class="card-body">
                    <h5 class="card-title">Card title</h5>
                    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
                    <a href="#" class="btn btn-primary">Consulter</a>
                    <a href="#" class="btn btn-secondary">Modifier</a>
                    <a href="#" class="btn btn-danger">Retirer</a>
                </div>
            </div>
        @else -->
            <div class="row">
                @foreach ($recettes as $recette)
                    <div class="col-md-4 mb-4">
                        <div class="card" style="width:22rem;">
                            <img src="{{asset('storage/'.$recette->image)??asset('image/image.png')}}" class="card-img-top" alt="">
                            <div class="card-body">
                                <h5 class="card-title">{{$recette->nom}}</h5>
                                <p class="card-text">{{$recette->description}}</p>
                
                            <a href="{{route('recette.show',$recette->id)}}" class="btn btn-primary">Consulter</a>
                            <a href="{{route('recette.edit',$recette->id)}}" class="btn btn-secondary">Modifier</a>
                            <form action="{{route ('recette.destroy', $recette->id) }}" class="d-inline" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Retirer</button>
                            </form>
                            </div>
                        </div>
                    </div>

                     
                @endforeach
                 
            </div>
        <!-- @endif -->

   
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

 