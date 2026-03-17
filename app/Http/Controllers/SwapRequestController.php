<?php

namespace App\Http\Controllers;

use App\Models\product;
use App\Models\SwapRequest;
use Illuminate\Http\Request;

class SwapRequestController extends Controller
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
        //
        $SwapRequest = new SwapRequest();
        $SwapRequest->requester_productid  = $request->get('requester_productid');
        $SwapRequest->requested_productid  = $request->get('requested_productid');
        $SwapRequest->price  = $request->get('price');
        // $SwapRequest->state  = $request->get('state');
        $SwapRequest->save();
        return response()->json(['message' => 'Swap Request added successfully'],201);

    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //
        $SwapRequest = SwapRequest::find($id);
        return $SwapRequest;

    }
    public function showAll()
    {
        //
        $SwapRequest = SwapRequest::all();
        return $SwapRequest;

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
        $SwapRequest = SwapRequest::find($id);
        $SwapRequest->requester_productid  = $request->get('requester_productid');
        $SwapRequest->requested_productid  = $request->get('requested_productid');
        $SwapRequest->price  = $request->get('price');
        $SwapRequest->save();
        return response()->json(['message' => 'Swap Request updated successfully'],201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        $SwapRequest = SwapRequest::find($id);
        $SwapRequest->delete();
        return response()->json(['message' => 'Swap Request deleted successfully'],201);
    }
    public function accept_swap_request($id)
    {
        $SwapRequest = SwapRequest::find($id);
        $SwapRequest->state= 1;

        $SwapRequest->save();
        $requested_product = product::find($SwapRequest->requested_productid);
        $requested_product->quantity -=1;
        $requested_product->save();
        return response()->json(['message' => 'accept'],201);
    }
    public function reject_swap_request($id)
    {
        $SwapRequest = SwapRequest::find($id);
        $SwapRequest->state= 1;
        $SwapRequest->save();
        return response()->json(['message' => 'reject'],201);
    }



}
