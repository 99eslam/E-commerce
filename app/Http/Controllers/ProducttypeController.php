<?php

namespace App\Http\Controllers;

use App\Models\product;
use App\Models\Producttype;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;



class ProducttypeController extends Controller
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
    public function show($id)
    {
        $Producttype = Producttype::find($id);
        return response()->json($Producttype);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $producttype = new Producttype();
        $producttype->description= $request->get('description');
        $producttype->save();
        return response()->json(['message' => 'product type added successfully'],201);

    }

    /**
     * Display the specified resource.
     */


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
        $producttype = product::find($id);
        $producttype->description= $request->get('description');
        $producttype->save();
        return response()->json(['message' => 'product type updated successfully'],201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        $producttype = Producttype::find($id);
        $producttype->delete();
        return response()->json(['message' => 'product type deleted successfully'],201);
    }
    // public function getall($userid)
    // {
    //     $user = User::find($userid);
    //     $role = Role::find($userid->roleid);
    //     if(strtoupper($role->description).contains('CLIENT'))
    //     {
    //         return Producttype::where('description','LIKE','use')->get();
    //     }
    //     return Producttype::all();
    // }


    public function getall($userid)
{
    // Find the User object using the ID
    $user = User::find($userid);

    // Check if the user exists before proceeding
    if (!$user) {
        return response()->json(['error' => 'User not found'], 404);
    }

    // Retrieve the Role object based on the user's roleid
    $role = Role::find($user->roleid);

    // Check if the role exists before proceeding
    if (!$role) {
        return response()->json(['error' => 'Role not found'], 404);
    }

    // Check if the role description contains 'CLIENT'
    if (str_contains(strtoupper($role->description), 'CLIENT')) {
        return Producttype::where('description', 'LIKE', '%use%')->get();
    }

    // Return all product types if the role is not 'CLIENT'
    return Producttype::all();
}
}
