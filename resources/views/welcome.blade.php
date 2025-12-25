@extends('app')

@section('titre', 'Bienvenue')

@section('content')
    <div class="text-center">
        <h1 class="mt-4">Bienvenue sur l'application CRUD</h1>
        <p class="lead">Gérez vos produits : affichez, créez et recherchez facilement.</p>
        <a href="{{ route('products.index') }}" class="btn btn-primary">Voir les produits</a>
    </div>
@endsection
