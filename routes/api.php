<?php

use App\Http\Controllers\Admin\Product\ProductController;
use App\Http\Controllers\Api\Seller\RequestController;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/



Route::group(['namespace' => 'Api'], function () {

    Route::post('/login', 'LoginController@login'); //common route for both vendor & user to login
    Route::post('/signup', 'LoginController@signup'); //common route for both vendor & user to signup
    Route::post("/send-otp",'MasterController@sendOtp');
    Route::get("/verify-otp",'MasterController@verifyOtp');
    // Delete
    Route::post('/delete-account', 'LoginController@deleteAccount'); //common route for both vendor & user to login


    // Mobile No. Verification For Seller And User

    Route::post('/mobile-no', 'MasterController@moblieVerification');


    Route::get('/scrap-type', 'MasterController@getScrapType');
    Route::get('/scrap-type-color', 'MasterController@getScrapTypeColor');

    // Get Scrap Form

    Route::get('/scrap-form', 'MasterController@getScrapForm');

    //route for cms
    Route::post('/cms', 'MasterController@cms');

    //route for faq
    Route::post('/faq', 'MasterController@faq');

    //help & support route

    Route::get('/help-support', 'MasterController@helpSupport');

    //Quantity unit route
    Route::get('/quantity-unit', 'MasterController@getQuantityUnit');
    //application route
    Route::get('/application', 'MasterController@getApplication');

    //app version route

    Route::get('/app-version/{app_type?}', 'MasterController@appVersion');



    Route::group(['middleware' => ['user_status', 'telescope_status']], function () {
        Route::group(['namespace' => 'Seller', 'prefix' => 'seller', 'middleware' => 'auth:api-seller'], function () {

            Route::get('/check-status', 'HomeController@checkStatus'); //cvarified or notheck seller status 
            Route::get('/try-again', 'HomeController@tryAgain'); //delete the seller data 
            Route::post('/home', 'HomeController@home');
            Route::post('/add-product', 'ProductController@addProduct');

            // New api for add product in seller
            Route::post('/custom-product', 'ProductController@customProduct');

            Route::group(['prefix' => 'product'], function () {
                Route::post('/status', 'ProductController@productStatus');
                Route::post('/status-details', 'ProductController@productStatusDetails');
            });
            Route::post('/rating-review', 'RatingAndReviewController@ratingAndReview');

            //contact us
            Route::post('/contact-us', 'ContactUsController@contactUs');

            //route for chat module
            Route::group(['prefix' => 'chat'], function () {
                Route::post('/send-message', 'ChatController@sendMessage');
                Route::post('/list', 'ChatController@chatList');
                Route::Post('/details', 'ChatController@chatDetail');
                Route::post('/message-seen', 'ChatController@seenMessage');
            });

            //edit profile route
            Route::post('/edit-profile', 'EditProfileController@editProfile');

            //get profile route
            Route::get('/get-profile', 'EditProfileController@getProfile');
            //update device token
            Route::post('/device-token', 'HomeController@getDeviceToken');
            //notification list route

            Route::get('/notification', 'HomeController@getNotification');

            // Item Details
            Route::post('/item-details', 'HomeController@getItemDetails');

            // View All Items

            Route::post('/view-all-item', 'HomeController@viewAllItem');

            // Request Now for orders

            Route::post('/request-now', 'HomeController@requestNow');

            // Request Listing

            Route::post('/request-list', 'RequestController@requestList');

            // Request Details
            Route::post('/request-details', 'HomeController@getRequestDetails');

        });

        Route::group(['namespace' => 'User', 'prefix' => 'user', 'middleware' => 'auth:api-user'], function () {

            Route::get('/check-status', 'HomeController@checkStatus'); //varified or not check user status         
            Route::get('/try-again', 'HomeController@tryAgain'); //delete the user data        
            Route::post('/home', 'HomeController@home'); //get user home data
            Route::post('/view-all-product', 'HomeController@viewAllProduct'); //get all product on view all
            Route::post('/product-details', 'HomeController@getProductDetails'); //get product details of selected product
            Route::post('/request-now', 'HomeController@requestNow'); // RequestNow

            Route::post('/order-request', 'OrderController@orderRequest'); //order request for the available product
            Route::post('/order-status', 'OrderController@orderStatus');
            Route::post('/order-details', 'OrderController@orderDetails');
            Route::post('/order-history', 'OrderController@getOrderHistoryData');

            Route::post('/custom-order-request', 'OrderController@customOrderRequest');
            // New Custom Request For Buyer
            Route::post('/custom-add-request', 'OrderController@addOrderRequest');
            Route::post('/rating-review', 'RatingAndReviewController@ratingAndReview');
            //contact us
            Route::post('/contact-us', 'ContactUsController@contactUs');

            //route for chat module
            Route::group(['prefix' => 'chat'], function () {
                Route::post('/send-message', 'ChatController@sendMessage');
                Route::post('/list', 'ChatController@chatList');
                Route::Post('/details', 'ChatController@chatDetail');
                Route::post('/message-seen', 'ChatController@seenMessage');
            });

            //edit profile route
            Route::post('/edit-profile', 'EditProfileController@editProfile');

            //get profile route
            Route::get('/get-profile', 'EditProfileController@getProfile');

            //update device token
            Route::post('/device-token', 'HomeController@getDeviceToken');

            //notification list route

            Route::get('/notification', 'HomeController@getNotification');


        });
    });
});


###############################################################################################
##################        v2        ##################        Version - 2        ##############
###############################################################################################


Route::group(['namespace' => 'Api\v2'], function () {

    Route::group(['prefix' => 'v2'], function () {

        Route::post('/login', 'LoginController@login'); //common route for both vendor & user to login
        Route::post('/signup', 'LoginController@signup'); //common route for both vendor & user to signup

        // Delete
        Route::post('/delete-account', 'LoginController@deleteAccount'); //common route for both vendor & user to login


        // Mobile No. Verification For Seller And User

        Route::post('/mobile-no', 'MasterController@moblieVerification');


        Route::get('/scrap-type', 'MasterController@getScrapType');
        Route::get('/scrap-type-color', 'MasterController@getScrapTypeColor');

        // Get Scrap Form

        Route::get('/scrap-form', 'MasterController@getScrapForm');

        //route for cms
        Route::post('/cms', 'MasterController@cms');

        //route for faq
        Route::post('/faq', 'MasterController@faq');

        //help & support route

        Route::get('/help-support', 'MasterController@helpSupport');

        //Quantity unit route
        Route::get('/quantity-unit', 'MasterController@getQuantityUnit');
        //application route
        Route::get('/application', 'MasterController@getApplication');

        //app version route

        Route::get('/app-version/{app_type?}', 'MasterController@appVersion');



        Route::group(['middleware' => ['user_status', 'telescope_status']], function () {
            Route::group(['namespace' => 'Seller', 'prefix' => 'seller', 'middleware' => 'auth:api-seller'], function () {

                Route::get('/check-status', 'HomeController@checkStatus'); //cvarified or notheck seller status 
                Route::get('/try-again', 'HomeController@tryAgain'); //delete the seller data 
                Route::post('/home', 'HomeController@home');
                Route::post('/add-product', 'ProductController@addProduct');

                // New api for add product in seller
                Route::post('/custom-product', 'ProductController@customProduct');

                Route::group(['prefix' => 'product'], function () {
                    Route::post('/status', 'ProductController@productStatus');
                    Route::post('/status-details', 'ProductController@productStatusDetails');
                });
                Route::post('/rating-review', 'RatingAndReviewController@ratingAndReview');

                //contact us
                Route::post('/contact-us', 'ContactUsController@contactUs');

                //route for chat module
                Route::group(['prefix' => 'chat'], function () {
                    Route::post('/send-message', 'ChatController@sendMessage');
                    Route::post('/list', 'ChatController@chatList');
                    Route::Post('/details', 'ChatController@chatDetail');
                    Route::post('/message-seen', 'ChatController@seenMessage');
                });

                //edit profile route
                Route::post('/edit-profile', 'EditProfileController@editProfile');

                //get profile route
                Route::get('/get-profile', 'EditProfileController@getProfile');
                //update device token
                Route::post('/device-token', 'HomeController@getDeviceToken');
                //notification list route

                Route::get('/notification', 'HomeController@getNotification');

                // Item Details
                Route::post('/item-details', 'HomeController@getItemDetails');

                // View All Items

                Route::post('/view-all-item', 'HomeController@viewAllItem');

                // Request Now for orders

                Route::post('/request-now', 'HomeController@requestNow');

                // Request Listing

                Route::post('/request-list', 'RequestController@requestList');

                // Request Details
                Route::post('/request-details', 'HomeController@getRequestDetails');
                Route::get('/delete-account', 'HomeController@deleteAccount');

            });

            Route::group(['namespace' => 'User', 'prefix' => 'user', 'middleware' => 'auth:api-user'], function () {

                Route::get('/check-status', 'HomeController@checkStatus'); //varified or not check user status         
                Route::get('/try-again', 'HomeController@tryAgain'); //delete the user data        
                Route::post('/home', 'HomeController@home'); //get user home data
                Route::post('/view-all-product', 'HomeController@viewAllProduct'); //get all product on view all
                Route::post('/product-details', 'HomeController@getProductDetails'); //get product details of selected product
                Route::post('/request-now', 'HomeController@requestNow'); // RequestNow

                Route::post('/order-request', 'OrderController@orderRequest'); //order request for the available product
                Route::post('/order-status', 'OrderController@orderStatus');
                Route::post('/order-details', 'OrderController@orderDetails');
                Route::post('/order-history', 'OrderController@getOrderHistoryData');

                Route::post('/custom-order-request', 'OrderController@customOrderRequest');
                // New Custom Request For Buyer
                Route::post('/custom-add-request', 'OrderController@addOrderRequest');
                Route::post('/rating-review', 'RatingAndReviewController@ratingAndReview');
                //contact us
                Route::post('/contact-us', 'ContactUsController@contactUs');

                //route for chat module
                Route::group(['prefix' => 'chat'], function () {
                    Route::post('/send-message', 'ChatController@sendMessage');
                    Route::post('/list', 'ChatController@chatList');
                    Route::Post('/details', 'ChatController@chatDetail');
                    Route::post('/message-seen', 'ChatController@seenMessage');
                });

                //edit profile route
                Route::post('/edit-profile', 'EditProfileController@editProfile');

                //get profile route
                Route::get('/get-profile', 'EditProfileController@getProfile');

                //update device token
                Route::post('/device-token', 'HomeController@getDeviceToken');

                //notification list route

                Route::get('/notification', 'HomeController@getNotification');
                Route::get('/delete-account', 'HomeController@deleteAccount');
                
            });
        });
    });
});

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});
