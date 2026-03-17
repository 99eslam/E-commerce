<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SubCategoryController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\OrderDetailsController;
use App\Http\Controllers\Cartcontroller;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProducttypeController;
use App\Http\Controllers\SwapRequestController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });


Route::get('/get_roles',[RoleController::class,'getall']); //tested
Route::get('/getallcategories', [AdminController::class, 'getallcategory']); //tested //
Route::get('/get/products',[AdminController::class,'getallproduct']); //tested //
Route::get('/show/allsubcategory',[AdminController::class ,'showalllsubcategory']);    // new tested
Route::post('/make-order',[ClientController::class,'makeOrder']); //tested
Route::get('/get/products/{id}',[AdminController::class,'getoneproduct']); //tested
Route::middleware('auth:sanctum')->group(function () {

   // Route::post("/addnewsubcategory",[SubCategoryController::class,'store']);
    // Protected routes for admin (role_id = 1)
    Route::middleware('checkRole:1')->group(function () {
      Route::get('/allOrders', [OrderController::class, 'showAll']); //tested
      Route::get('/showorder_details/{id}' ,[ClientController::class,'showorderdetails']);

      Route::post('/storeorder_details' ,[ClientController::class,'storeorderdetails']);
      // Route::get('/showorder_details/{id}' ,[ClientController::class,'showorderdetails']);
      Route::post('/updateorder_details/{id}' ,[ClientController::class,'updateorderdetails']);
      Route::get('/getorder_details/{id}' ,[ClientController::class,'geetdetails']);




      Route::post('/storeswap' ,[ClientController::class,'storeswap']); //tested
      Route::get('/getswap/{id}' ,[ClientController::class,'showswap']); //tested
      Route::get('/getAllswap' ,[SwapRequestController::class,'showAll']); //tested
      Route::post('/updateswap/{id}' ,[ClientController::class,'updateswap']); //tested
      Route::delete('/deleteswap/{id}' ,[ClientController::class,'deleteswap']); //tested
  
      Route::get('/acceptswap/{id}' ,[ClientController::class,'acceptswap']);  //tested
  
      Route::get('/rejecttswap/{id}' ,[ClientController::class,'rejecttswap']); //tested
      Route::get('/getproducttype/{userid}' ,[ProducttypeController::class,'getall']);
      Route::get('/showprodcttype/{id}' ,[ProducttypeController::class,'show']);




        Route::get('/admin/users/{id}', [AdminController::class, 'show']);     //tested //

        Route::get('/getallusers' ,[AdminController::class,'showAllUsers']); //tested
        Route::post('/storeadmin', action: [AdminController::class, 'store']);        //tested //
        Route::post('/update/{id}',[AdminController::class,'update']);       //tested //
        Route::delete('/destroy/{id}',[AdminController::class,'destroy']);  //tested //



        Route::post('/addcategory', [AdminController::class, 'Addcategory']);  //tested //
        Route::get('/show/category/{id}',[AdminController::class,'showcategory']); //tested //
        Route::post('/updatecategory/{id}', [AdminController::class, 'updatecategory']); //tested //
        Route::delete('/deletecategory/{id}', [AdminController::class, 'deletecategory']); //tested //
         //--------------------------------------------------------------------------------------
        
         //---------------------------------------------------------------------------------------

         Route::post('/addsubcategory',[AdminController::class, 'Addsubcategory']); //tested //
        // Route::get('/show/allsubcategory',[AdminController::class ,'showalllsubcategory']);    // new tested
         Route::get('/showsubcategory/{id}',[AdminController::class , 'showsubcategory']); //tested //
         Route::put('/updatesubcategory/{id}', [AdminController::class, 'updatesubcategory']); //tested //
         Route::delete('/deletesubcategory/{id}', [AdminController::class, 'deletesubcategory']); //tested //



        Route::post('/addproduct',[AdminController::class, 'Addproduct']); //tested //


        Route::put('/updateadmin/product/{id}', [AdminController::class, 'updateproduct']); //tested //
        Route::delete('/deleteadmin/product/{id}', [AdminController::class, 'deleteproduct']); //tested //
        Route::post('/admin/user/{id}/ban', [AdminController::class, 'banuser']); //tested //


        Route::post('/addoffer',[AdminController::class, 'Addoffer']); //tested //
        Route::get('/showoffer/{id}' ,[AdminController::class ,'showoffer']);   //tested //
        Route::post('/updateoffer/{id}', [AdminController::class, 'updateoffer']); //tested //
        Route::delete('/deleteoffer/{id}', [AdminController::class, 'deleteoffer']); //tested //

  Route::put('/admin/offer/{id}/change-state/{state}', [AdminController::class, 'ChangeOfferState']); //tested //

//-------------------------------------------------------------------------------------------------------------------
        // product controller
        // Route::get('/get/products',[AdminController::class,'getallproduct']); //tested //

        // Route::get('/get/products/{id}',[AdminController::class,'getoneproduct']); //tested

      //  Route::post('/updatequantity/{id}', [AdminController::class, 'Updateproductquantity']);





    });

    // Protected routes for vendor (role_id = 2)
    Route::middleware('checkRole:2')->group(function () {
        //Route::get('/vendor/products', [App\Http\Controllers\ProductController::class, 'index']);
         //test
         Route::post('/storevendor',[VendorController::class,'store']); //tested //
         Route::get('/show/vendor/{id}',[VendorController::class,'show']);  //tested //
         Route::post('/updatevendor/{id}',[VendorController::class,'update']);  //tested //
         Route::delete('/deletevendor/{id}',[VendorController::class,'destroy']);  //tested //

         Route::post('/vendoraddproduct',[VendorController::class,'Addproduct']); //tested //
         Route::post('/vendorupdateproduct/{id}', [VendorController::class, 'updateproduct']); //tested //
         Route::delete('/vendordeleteproduct/{id}', [VendorController::class, 'deleteproduct']); //tested //
         // write set quantity routes
    });

    // Protected routes for client (role_id = 3)
    Route::middleware('checkRole:3')->group(function () {


        //----------------------------------------------------------------
        //client controller
     //--------------------------------------------------------------------
     Route::post('/storeclient',[ClientController::class,'store']); //tested //

     Route::get('/showclient/{id}',[ClientController::class,'show']);  //tested //
     Route::post('/updateclient/{id}',[ClientController::class , 'update']); //tested //
     Route::delete('/deleteclient/{id}',[ClientController::class , 'destroy']); //tested //

     
     Route::delete('/deleteorder/{id}', [ClientController::class, 'deleteOrder']); //tested
     


//====================================================================================================
    // Review controller
//====================================================================================================
     Route::post('/storereviews',[ClientController::class,'storereview']); //tested

     Route::get('/showreviews/{id}',[ClientController::class,'showreview']);//tested
     Route::post('/updatereviews/{id}',[ClientController::class,'updatereview']); //tested
     Route::delete('/deletereviews/{id}',[ClientController::class,'deletereview']);//tested
     Route::get('/average_rate/{productid}' ,[ClientController::class,'avgrate']); //tested
    Route::get('/rate_product/{productid}' ,[ClientController::class,'ratebyproduct']);  //tested


    //_________________________________________________________________________________________________
        // order details
    //_________________________________________________________________________________________________

    // Route::post('/storeorder_details' ,[ClientController::class,'storeorderdetails']);
    // // Route::get('/showorder_details/{id}' ,[ClientController::class,'showorderdetails']);
    // Route::post('/updateorder_details/{id}' ,[ClientController::class,'updateorderdetails']);
    // Route::get('/getorder_details/{id}' ,[ClientController::class,'geetdetails']);

    Route::post('/storecart' ,[ClientController::class,'storecart']); //tested
    Route::get('/showcart/{userid}' ,[ClientController::class,'showallcart']); //tested
    Route::put('/updatecart/{id}' ,[ClientController::class,'updatecart']); //tested
    Route::delete('/deletecart/{id}' ,[ClientController::class,'deletecart']);  //tested

    //________________________________________________________________________________________________________

    //
 

   });
});


Route::post('/storeproducttype' ,[ProducttypeController::class,'store']); //tested
Route::get('/getproducttype/{userid}' ,[ProducttypeController::class,'getall']);

Route::post('/updateproductype/{id}' ,[ProducttypeController::class,'update']); //tested
Route::delete('/deleteproducttype/{id}' ,[ProducttypeController::class,'destroy']); //tested







//________________________________________________________________________________________________________

         //cart controller
//________________________________________________________________________________________________________








//-----------------------------------------------------------------------------------------
     //product controller
     //-------------------------------------------------------
//        Route::post('/storeproduct',[ProductController::class,'store']);
//        Route::get('/showproduct/{id}',[ProductController::class,'show']);
//        Route::post('/updateproduct/{id}', [ProductController::class, 'update']);
//        Route::delete('/deleteproduct/{id}', [ProductController::class, 'destroy']);
//        Route::get('/products',[ClientController::class,'getall']);
//        Route::post('/updatequantity/{id}', [ProductController::class, 'updatequantity']);

//-----------------------------------------------------------------------------------------------
         //order controller

//      Route::post('/storeorder',[ClientController::class,'storeorder']);
    //  Route::get('/showorder/{id}',[ClientController::class,'showorder']);
//      Route::post('/updateorder/{id}', [ClientController::class, 'updateorder']);
     //-------------------------------------------------------------------------------------
       //order details controller
     //-------------------------------------------------------------------------------------
    //  Route::post('/storeorderdetails',[ClientController::class,'storeorderdetail']);
    //  Route::get('/showorderdetails/{id}',[ClientController::class,'showorderdetail']);
    //  Route::post('/updateorderdetails/{id}',[ClientController::class, 'updateorderdetail']);
