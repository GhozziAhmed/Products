@extends('app')

@section('titre', 'Produits')

@section('content')
    @if (session()->has('info'))
        <div class="alert alert-success">
            {{ session('info') }}
        </div>
    @endif
    <table class="table">
        <thead>
            <tr>
                <th scope="col">Nom</th>
                <th scope="col">Détails</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
                <tr>
                    <td>{{ $product->nom }}</td>
                    <td>{{ Str::limit($product->details, 50) }}</td>
                    <td>
                        <a href="{{ route('products.show', $product) }}" class="btn btn-info btn-sm text-white">Voir</a>
                        <a href="{{ route('products.edit', $product) }}"
                            class="btn btn-warning btn-sm text-white">Modifier</a>
                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Êtes-vous sûr?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Aucun produit trouvé</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    {{ $products->links('pagination::bootstrap-5') }}
@endsection
