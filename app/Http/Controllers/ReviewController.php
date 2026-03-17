<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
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
        $review = new Review();
        $review->userid  = $request->get('userid');
        $review->productid  = $request->get('productid');
        $review->rates  = $request->get('rates');
        $review->comments  = $request->get('comments');


        $review->save();
        return response()->json(['message' => 'Review added successfully'],201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $review = Review::find($id);
       return $review;

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Review $review)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$id)
    {
        $review = Review::find($id);
        $review->userid  = $request->get('userid');
        $review->productid  = $request->get('productid');
        $review->rates  = $request->get('rates');
        $review->comments  = $request->get('comments');
        $review->save();
        return response()->json(['message' => 'Review updated successfully'],201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $review = Review::find($id);
        $review->delete();
        return response()->json(['message' => 'Review deleted successfully'],201);
    }


    public function averagerating ($productid)
    {
       $avg_rating = Review::where('productid' ,$productid)->avg('rates');
       return response()->json([
        'productid' => $productid,
        'average_rating' => $avg_rating
    ],201);
    }

    public function rateproduct ($productid)
    {
       $avg_rating = Review::where('productid' ,$productid)->get();
       return $avg_rating;
    }
}
