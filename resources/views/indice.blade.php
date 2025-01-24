<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Prodotti</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  </head>
  <body>

    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="{{route('home')}}">Home</a>
                </li>
                <li class="nav-item">
                <a class="nav-link" href="{{route('products')}}">Tutti i prodotti</a>
                </li>
                <li class="nav-item">
                <a class="nav-link disabled" aria-disabled="true">Presto disponibile</a>
                </li>
            </ul>
            </div>
        </div>
    </nav>
    <h1>I nostri prodotti</h1>

    <div class="container-fluid">
        <div class="row">
            @foreach ($products as $product)
            <div class="col-12 col-md-2">
            <div class="card" style="width: 18rem;">
                <img src="https://picsum.photos/200?{{$product['id']}}" class="card-img-top" alt="immagine {{$product['name']}}">
                <div class="card-body">
                    <h5 class="card-title">{{$product['name']}}</h5>
                    <h6 class="card-title">{{$product['category']}}</h6>
                    <p class="card-text">Categoria: {{$product['price']}}€</p>
                    <a href="{{route('detail', ['name'=>$product['name']])}}" class="btn btn-primary">Vai al dettaglio</a>
                </div>
            </div>
            </div>           
            @endforeach
        </div>
    </div>




































    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>