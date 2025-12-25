<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::paginate(5);
        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nom' => ['bail', 'required', 'string', 'min:3', 'max:100'],
            'details' => ['bail', 'required', 'string', 'between:5,250'],
        ]);
        Product::create($validatedData);
        return redirect()->route('products.index')->with('info', 'Le produit a été bien crée !');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validatedData = $request->validate([
            'nom' => ['bail', 'required', 'string', 'min:3', 'max:100'],
            'details' => ['bail', 'required', 'string', 'between:5,250'],
        ]);
        $product->update($validatedData);
        return redirect()->route('products.index')->with('success', 'Produit mis à jour avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('products.index')->with('success', 'Produit supprimé avec succès');
    }

    public function search(Request $request)
    {
        $key = trim($request->input('key'));
        Log::info("Recherche effectuée avec la clé : " . $key);
        $products = Product::where('nom', 'LIKE', "%{$key}%")
            ->orWhere('details', 'LIKE', "%{$key}%")
            ->paginate(5);
        return view('products.index', compact('products'));
    }
}
