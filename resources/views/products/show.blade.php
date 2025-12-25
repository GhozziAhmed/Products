@extends('app')

@section('titre', $product->nom)

@section('content')
<div class="card mt-3">
    <div class="card-header">
        <h2 class="mb-0">{{ $product->nom }}</h2>
    </div>
    <div class="card-body">
        <p><strong>ID:</strong> {{ $product->id }}</p>
        <p><strong>Détails:</strong></p>
        <p>{{ $product->details }}</p>

        <hr>

        <p class="text-muted mb-0">
            Créé le : {{ $product->created_at->format('d/m/Y H:i') }} |
            Mis à jour : {{ $product->updated_at->format('d/m/Y H:i') }}
        </p>
    </div>
    <div class="card-footer">
        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning">Modifier</a>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Retour</a>

        <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline ms-2" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Supprimer</button>
        </form>
    </div>
</div>
@endsection
