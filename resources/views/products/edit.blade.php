@extends('app')

@section('titre', 'Éditer le produit')

@section('content')
    <div class="row">
        <div class="col-6 h2">Éditer le produit</div>
        <div class="col text-end">
            <a class="btn btn-primary" href="{{ route('products.index') }}">Retour</a>
        </div>
    </div>

    <form action="{{ route('products.update', $product->id) }}" method="POST" class="mt-3">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" id="nom" name="nom"
                class="form-control @error('nom') is-invalid @enderror"
                value="{{ old('nom', $product->nom) }}" required>
            @error('nom')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="details" class="form-label">Détails</label>
            <textarea id="details" name="details" rows="4"
                class="form-control @error('details') is-invalid @enderror" required>{{ old('details', $product->details) }}</textarea>
            @error('details')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Mettre à jour</button>
        <a href="{{ route('products.index') }}" class="btn btn-secondary ms-2">Annuler</a>
    </form>
@endsection
