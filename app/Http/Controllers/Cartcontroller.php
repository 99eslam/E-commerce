<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;

class Cartcontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $cart =  new Cart();
        $cart->userid = $request->get('userid');
        $cart->productid = $request->get('productid');
        $cart->quantity = $request->get('quantity');

        $cart->save();

        return response()->json(['message' => 'cart create succesfully' ,'cart'=> $cart],201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $cart = Cart::find($id);

        $cart->userid = $request->get('userid');
        $cart->productid = $request->get('productid');
        $cart->quantity = $request->get('quantity');

        $cart->save();

        return response()->json(['message' => 'cart updated succesfully' , 'cart' => $cart] ,201 ) ;


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $cart = Cart::find($id);
        $cart ->delete();

        return response()->json(['message' => 'cart deleted successfully'], 201);
    }
    public function showall ($userid)
    {
     $cart = Cart::where('userid',$userid)->get();
     return $cart;
    }

}
