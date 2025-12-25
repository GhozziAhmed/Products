@extends('app')

@section('titre', 'Créer Un Produit')

@section('content')
    <div class="row">
        <div class="col-11 h2">Créer un nouveau produit</div>
        <div class="col">
            <a class="btn btn-primary" href="{{ route('products.index') }}">Retour</a>
        </div>
    </div>
    <form action="{{ route('products.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nom" class="form-label">Nom:</label>
            <input type="text" class="form-control" id="nom" name="nom" value="{{ old('nom') }}"
                aria-describedby="emailHelp">
            @error('nom')
                <div class="text-danger">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="details" class="form-label">Détails:</label>
            <textarea class="form-control" id="details" name="details">{{ old('details') }}</textarea>
            @error('details')
                <div class="text-danger">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
@endsection
