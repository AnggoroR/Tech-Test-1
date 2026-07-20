<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $transactions = Transaction::with('product')->filter($request->only('search'))->latest()->paginate(10)->withQueryString();

        return view('dashboard.transactions.index',[
            'title'=>'Transactions',
            'transactions'=>$transactions
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function create()
    {
        return view('dashboard.transactions.create',[
            'title'=>'Add Transaction',
            'products'=>Product::all()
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
        $validated = $request->validate([
            'product_id'=>'required|exists:products,id',
            'quantity'=>'required|integer|min:1',
            'transaction_date'=>'required|date',

        ]);

        $product = Product::findOrFail($validated['product_id']);
        $validated['total_price'] = $validated['quantity'] * $product->price;

        Transaction::create($validated);

        return redirect('/dashboard/transactions')->with('success','Transaction added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function show($id)
    {
        $transaction = Transaction::with('product')->findOrFail($id);

        return view('dashboard.transactions.show',[
            'title'=>'Transaction Detail',
            'transaction'=>$transaction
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
        $transaction = Transaction::findOrFail($id);

        return view('dashboard.transactions.edit',[
            'title'=>'Edit Transaction',
            'transaction'=>$transaction,
            'products'=>Product::all()
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request,$id)
    {
        $validated = $request->validate([
            'product_id'=>'required|exists:products,id',
            'quantity'=>'required|integer|min:1',
            'transaction_date'=>'required|date',

        ]);

        $product = Product::findOrFail($validated['product_id']);
        $validated['total_price'] = $validated['quantity'] * $product->price;

        Transaction::where('id',$id)->update($validated);

        return redirect('/dashboard/transactions')->with('success','Transaction updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Transaction::destroy($id);
        return redirect('/dashboard/transactions')->with('success','Transaction deleted!');
    }
}
