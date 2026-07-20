<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $products = Product::filter($request->only('search'))->latest()->paginate(10)->withQueryString();
        $user = Auth::user()->name;

        return view('dashboard.products.index', [
            'title' => 'Products',
            'products' => $products,
            'user' => $user
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function create()
    {
        $user = Auth::user()->name;

        return view('dashboard.products.create', [
            'title' => 'Add Product',
            'user' => $user,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'product_name' => 'required|string|min:2|max:100',
            'product_code' => 'required|string|max:20|unique:products,product_code',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        Product::create($validatedData);
        return redirect('/dashboard/products')->with('add', 'Successfully added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function show($id)
    {
        $user = Auth::user()->name;
        $product = Product::findOrFail($id);

        return view('dashboard.products.show', [
            'title' => 'Detail Product',
            'product' => $product,
            'user' => $user,
        ]);
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $user = Auth::user()->name;
        $product = Product::findOrFail($id);

        return view('dashboard.products.edit', [
            'title' => 'Edit Product',
            'product' => $product,
            'user' => $user
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'product_name' => 'required|string|min:2|max:100',
            'product_code' => 'required|string|max:20|unique:products,product_code,' . $id,
            'price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        Product::where('id', $id)->update($validatedData);
        return redirect('/dashboard/products')->with('success', 'Successfully updated');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        Product::destroy($id);
        return redirect('/dashboard/products')->with('success', 'Produk berhasil dihapus!');
    }
}
