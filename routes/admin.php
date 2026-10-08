<?php

use Illuminate\Support\Facades\Route;


Route::group(['namespace' => 'Admin', 'prefix' => 'admin'], function () {

    Route::get('/login', 'Auth\LoginController@showLoginForm')->name('admin.login');
    Route::post('/login', 'Auth\LoginController@login')->name('admin.login.submit');


    Route::group(['middleware' => ['auth:admin', 'telescope_status']], function () {
        Route::get('/dashboard', 'DashboardController@index')->name('admin.dashboard')->middleware('access:dashboard,view');
        Route::post('/logout', 'Auth\LoginController@logout')->name('admin.logout');
        //master route to get city using ajax  on the basis of state
        Route::get('/get-city', 'CommonController@getCity')->name('city.get');
        Route::get('/get-users', 'CommonController@getUsers')->name('user.get');
        Route::group(['prefix' => 'profile'], function () {
            Route::get('/{admin_id?}', 'AdminProfileController@index')->name('admin.profile');
            Route::post('/update', 'AdminProfileController@updateProfile')->name('profile.update');
            Route::post('/update-password', 'AdminProfileController@updatePassword')->name('password.update');
        });
        //scrap related route
        Route::group(['prefix' => 'master-data'], function () {
            Route::group(['prefix' => 'scrap-type'], function () {
                Route::get('/', 'MasterDataController@scrapType')->name('scrap.type')->middleware('access:master_data,view');
                Route::post('/add', 'MasterDataController@addScrapType')->name('scraptype.add');
                Route::get('/edit/{id?}', 'MasterDataController@editScrapType')->name('scraptype.edit');
                Route::post('/change-status', 'MasterDataController@changeStatusScrapType')->name('scraptype.change-status');
            });

            // Scrap Form 

            Route::group(['prefix' => 'scrap-form'], function () {
                Route::get('/', 'MasterDataController@scrapForm')->name('scrap.form');
                Route::post('/add', 'MasterDataController@addScrapForm')->name('scrapform.add');
            });

            //quantity unit route
            Route::get('/quantity-unit', 'MasterDataController@getQuantityUnit')->name('quantity.unit')->middleware('access:master_data,view');
            Route::post('/add-quantity-unit', 'MasterDataController@addQuantityUnit')->name('quantityUnit.add');
            Route::post('/delete-quantity-unit', 'MasterDataController@deleteQuantityUnit')->name('quantityUnit.delete');
            //scrap rate route
            Route::get('/scrap-rate', 'MasterDataController@getScrapRAte')->name('scrap.rate')->middleware('access:master_data,view');
            Route::post('/scrap-rate/add', 'MasterDataController@addUpdateScrapRate')->name('scrap.rate.add');

            //application route
            Route::get('/application', 'MasterDataController@getApplication')->name('application.list')->middleware('access:master_data,view');
            Route::post('/add-application', 'MasterDataController@addApplication')->name('application.add');
            // Route::post('/delete-application', 'MasterDataController@deleteApplication')->name('application.delete');
        });
        //end master data route here

        //Account request route

        Route::group(['prefix' => 'account-request', 'namespace' => 'AccountManagement'], function () {

            //seller account reauest route
            Route::group(['prefix' => '/seller'], function () {
                Route::get('/new', 'AccountRequestController@getNewSellerAccountRequest')->name('account.request.seller.new')->middleware('access:account_request,view'); //get view with data of the new seller account request
                Route::get('/details/{seller_id?}', 'AccountRequestController@sellerDetails')->name('seller.details')->middleware('access:account_request,view');
                Route::get('/new/export', 'AccountRequestController@sellerExport')->name('seller.new.export');
                //existing account change request route
                Route::get('/existing', 'EditAccountRequestController@getExistingSellerAccountRequest')->name('account.request.seller.existing')->middleware('access:account_request,view');
                Route::get('/existing/details/{seller_id?}', 'EditAccountRequestController@existingSellerAccountRequestDetails')->name('account.request.seller.existing.details')->middleware('access:account_request,view');
                Route::post('/verify', 'EditAccountRequestController@verify')->name('account.request.verify')->middleware('access:account_request,view');
                Route::get('/existing/export', 'EditAccountRequestController@sellerExport')->name('seller.existing.export');
            });
            //common route to change status
            Route::post('/account-request/change-request-status', 'AccountRequestController@changeRequestStatus')->name('change.account.request.status')->middleware('access:account_request,view');
            //buyer account request
            Route::group(['prefix' => '/buyer'], function () {
                Route::get('/new', 'AccountRequestController@getNewBuyerAccountRequest')->name('account.request.buyer.new')->middleware('access:account_request,view');
                Route::get('/details/{buyer_id?}', 'AccountRequestController@buyerDetails')->name('buyer.details')->middleware('access:account_request,view');
                Route::get('/new/export', 'AccountRequestController@buyerExport')->name('buyer.new.export');

                //edit profile request route
                Route::get('/existing', 'EditAccountRequestController@getExistingBuyerAccountRequest')->name('account.request.buyer.existing')->middleware('access:account_request,view');
                Route::get('/existing/details/{buyer_id?}', 'EditAccountRequestController@existingBuyerAccountRequestDetails')->name('account.request.buyer.existing.details')->middleware('access:account_request,view');
                Route::post('/verify', 'EditAccountRequestController@verify')->name('account.request.verify')->middleware('access:account_request,view');
                Route::get('/existing/export', 'EditAccountRequestController@buyerExport')->name('buyer.existing.export');
            });
        });





        //Banner route
        Route::get('/banner', 'BannerController@getBanner')->name('banner.get')->middleware('access:banner_management,view');
        Route::post('/banner-add', 'BannerController@addBanner')->name('banner.add');
        Route::post('/banner-delete', 'BannerController@deleteBanner')->name('banner.delete')->middleware('access:banner_management,delete');

        //user manegement route
        Route::group(['namespace' => 'UserManagement', 'prefix' => 'user-management'], function () {

            Route::group(['prefix' => 'seller'], function () {
                Route::get('/', 'SellerController@index')->name('usermanagement.seller')->middleware('access:user_management,view');
                Route::get('/profile/{sellerId?}', 'SellerController@sellerProfile')->name('usermanagement.seller.profile')->middleware('access:user_management,view');
                Route::get('/export-orders/{sellerId?}', 'SellerController@exportOrders')->name('usermanagement.seller.export-order');
                Route::get('/product-list', 'SellerController@getSellerOrder')->name('usermanagement.seller.order')->middleware('access:user_management,view');
                Route::get('/product-details/{sellerProductId?}', 'SellerController@getSellerOrderDetails')->name('usermanagement.seller.order.details')->middleware('access:user_management,view');

                Route::get('/add-seller', 'SellerController@addSeller')->name('seller.add');
                //edit seller
                Route::get('/edit-seller/{sellerId?}', 'SellerController@editSeller')->name('seller.edit');

                // change status of edit seller
                Route::post('/save_seller', 'SellerController@saveEditSeller')->name('seller.savee');

                Route::post('/save-seller', 'SellerController@saveSeller')->name('seller.save');
                //change status of seller
                Route::post('/change-seller-status', 'SellerController@changeRequestStatus')->name('change.seller.status')->middleware('access:user_management,edit');

                //export seller's data route
                Route::get('/export', 'SellerController@sellerExport')->name('seller.export');
            });
            Route::group(['prefix' => 'buyer'], function () {
                Route::get('/', 'BuyerController@index')->name('usermanagement.buyer')->middleware('access:user_management,view');
                Route::get('/profile/{buyerId?}', 'BuyerController@buyerProfile')->name('usermanagement.buyer.profile')->middleware('access:user_management,view');
                Route::get('/order-list', 'BuyerController@getBuyerOrder')->name('usermanagement.buyer.order')->middleware('access:user_management,view');
                Route::get('/order-details/{orderId?}', 'BuyerController@getBuyerOrderDetails')->name('usermanagement.buyer.order.details')->middleware('access:user_management,view');

                Route::get('/add-buyer', 'BuyerController@addBuyer')->name('buyer.add');
                Route::get('/export-orders/{sellerId?}', 'BuyerController@exportOrders')->name('usermanagement.buyer.export-order');


                //edit buyer
                Route::get('/edit-buyer/{buyerId?}', 'BuyerController@editBuyer')->name('buyer.edit');

                //change status of Edit Buyer

                Route::post('/edit-savebuyer', 'BuyerController@saveEditBuyer')->name('editbuyer.save');

                Route::post('/save-buyer', 'BuyerController@saveBuyer')->name('buyer.save');
                //change status of seller
                Route::post('/change-buyer-status', 'BuyerController@changeRequestStatus')->name('change.buyer.status')->middleware('access:user_management,edit');

                //export buyer's data route
                Route::get('/export', 'BuyerController@buyerExport')->name('buyer.export');
            });
        });

        //Offline Partner management
        Route::group(['namespace' => 'OfflinePartnerManagement', 'prefix' => 'offline-partner-management'], function () {
            Route::group(['prefix' => 'seller'], function () {
                Route::get('/', 'SellerController@index')->name('offlinepartnermanagement.seller');
                Route::get('/add-offline-seller', 'SellerController@addOfflineSeller')->name('offline.seller.add');
                Route::post('/save-offline-seller', 'SellerController@saveOfflineSeller')->name('offline.seller.save');

                //export seller's data route
                Route::get('/offline-seller-export', 'SellerController@OfflineSellerExport')->name('offline.seller.export');
                //edit seller
                Route::get('/edit-seller/{sellerId?}', 'SellerController@offlineEditSeller')->name('offline.seller.edit');
            });

            Route::group(['prefix' => 'buyer'], function () {
                Route::get('/', 'BuyerController@index')->name('offlinepartnermanagement.buyer');
                Route::get('/add-offline-buyer', 'BuyerController@addOfflineBuyer')->name('offline.buyer.add');
                Route::post('/save-offline-buyer', 'BuyerController@saveOfflineBuyer')->name('offline.buyer.save');
                Route::get('/profile/{buyerId?}', 'BuyerController@offlineBuyerProfile')->name('offlinebuyermanagement.buyer.profile');

                // Export Offline Buyer's Data
                Route::get('/offline-buyer-export', 'BuyerController@OfflineBuyerExport')->name('offline.buyer.export');

                //Edit Offline buyer
                Route::get('/edit-offline-buyer/{buyerId?}', 'BuyerController@OfflineEditBuyer')->name('offline.buyer.edit');
                // Changes Status Of Edit Offline Buyer
                Route::post('/edit-save-offline-buyer', 'BuyerController@saveEditofflineBuyer')->name('edit-offlinebuyer.save');
            });
        });

        //advertisement route
        Route::get('/advertisement', 'AdvertisementController@getAdvertisement')->name('advertisement.get')->middleware('access:advertisement_management,view');
        Route::post('/advertisement-add', 'AdvertisementController@addAdvertisement')->name('advertisement.add')->middleware('access:advertisement_management,create');
        Route::post('/advertisement-delete', 'AdvertisementController@deleteAdvertisement')->name('advertisement.delete')->middleware('access:advertisement_management,delete');


        //order management route

        Route::group(['prefix' => 'order-management', 'namespace' => 'OrderManagement'], function () {

            //sale request route
            Route::group(['prefix' => 'sale-request'], function () {
                Route::get('/sale', 'SaleRequestController@getSaleRequest')->name('ordermanagement.sale')->middleware('access:order_management,view');
                // New Seller Request 
                Route::get('/', 'SaleRequestController@getCustomSaleRequest')->name('custom.ordermanagement.sale')->middleware('access:order_management,view');
                Route::post('/change-status', 'SaleRequestController@changeStatus')->name('sale.changestatus')->middleware('access:order_management,edit');
                Route::get('/details/{productId?}', 'SaleRequestController@details')->name('sale.request.details')->middleware('access:order_management,view');
                // New Custom Details
                Route::get('/custom-details/{productId?}', 'SaleRequestController@customdetails')->name('custom.sale.request.details')->middleware('access:order_management,view');
                Route::get('/log-details/{requestId?}', 'SaleRequestController@customLogDetails')->name('custom.sale.request.log.details')->middleware('access:order_management,view');
                Route::post('/change-validity', 'SaleRequestController@changeValidity')->name('sale.changevalidity')->middleware('access:order_management,edit');

                Route::post('/rating', 'SaleRequestController@rating')->name('sale-request.rating');
                // Negotiation For Product Seller    
                //Route::get('/negotiation/{id?}', 'SaleRequestController@negotiationStatus')->name('sale-request.negitiation');
                Route::post('submit-negotiation', 'SaleRequestController@submitNegotiation')->name('sale-request.negotiation.submit');

                //export seller's order data route
                Route::get('export', 'SaleRequestController@export')->name('sale-request.export');
                // Seller Admin Negotiation
                Route::get('/negotiations/{orderId?}', 'PurchaseRequestController@negotiationStatus')->name('purchase.request.negotiation');
                // Submit Button For Negotiation In view responses ( Sellers)
                Route::post('submit-negotiation', 'PurchaseRequestController@submitNegotiation')->name('purchase.negotiation.submit');
                // Submit Button For Failed Negotiation 
                Route::post('failed-submit-negotiation', 'PurchaseRequestController@submitFailedNegotiation')->name('failed.negotiation.submit');
                Route::post('failed-seller-negotiation', 'SaleRequestController@failedSellerNegotiation')->name('failed.seller.negotiation');
                //Create PO
                Route::get('create-po-seller/{requestId?}', 'SaleRequestController@createPoSeller')->name('seller.create.po');
                Route::get('send-mail-request', 'SaleRequestController@sendMailSellerRequest')->name('seller.request.sendmail');
               
                // Route::get('create-po/{requestId?}', 'SaleRequestController@createPo')->name('sale.createpo');
                // Send Mail Create PO
                Route::get('send-mail', 'SaleRequestController@sendMailSeller')->name('seller.sendmail');
                // Picking UP Status
                Route::get('picking-up/{id?}', 'SaleRequestController@pickingupStatus')->name('picking.up.status');
                Route::post('save-request-picking', 'SaleRequestController@saveRequestpicking')->name('purchase.request.save');

                // Payment Status
                Route::get('payment-status/{id?}', 'SaleRequestController@paymentStatus')->name('payment.status');
                Route::get('update-payment-status/{id?}', 'SaleRequestController@UpdatepaymentStatus')->name('update.payment.status');
                Route::post('save-payment-status', 'SaleRequestController@saveBuyerPaymentStatus')->name('save.payment.status');
                Route::post('update-payment-status', 'SaleRequestController@updateBuyerPaymentStatus')->name('update.payment.status');

                // View Response
                // Route::get('/view-response/{request_id?}', 'SaleRequestController@viewResponse')->name('buyer.view.response');
                // accept reason on view response
                Route::post('/save-response{request_id?}', 'SaleRequestController@saveResponse')->name('buyer.save.response');
                // Accepted button on selected buyer change status at accept
                Route::post('accepted-buyer', 'SaleRequestController@changeResponse')->name('accepted-buyer');
                Route::post('accepted-buyer-responded', 'SaleRequestController@changeResponseResponded')->name('accepted-buyer-responded');
                // Select Offline Buyer
                Route::post('offline-buyer', 'SaleRequestController@selectOfflineBuyer')->name('offline-buyer');
                // View Response Buyer Admin Negotiation on Seller Product
                // Route::get('/buyer-negotiations/{request_id?}', 'SaleRequestController@viewResponsenegotiationStatus')->name('viewresponse.request.negotiation');
                // Save View Response Buyer Admin Negotiation On Seller Product
                Route::post('submit-buyer-negotiation', 'SaleRequestController@saveResponseNegotiation')->name('saveresponse.request.negotiation');
                // Delivery Status Buyer On in View Response
                // Route::get('/buyer-delivery/{request_id?}', 'SaleRequestController@viewResponseDeliveryStatus')->name('viewresponse.request.delivery');
                Route::post('save-delivery-details', 'SaleRequestController@savedeliveryDetails')->name('delivery.details.save');
                // View Response Buyer Admin Payment Status on Seller Product
                // Route::get('/response-buyer-payment/{request_id?}', 'SaleRequestController@viewResponsePaymentStatus')->name('viewresponse.request.payment');
                Route::post('save-buyer-payment-response', 'SaleRequestController@saveViewBuyerPaymentStatus')->name('buyer.payment.response');
            });

            //purchase request route
            Route::group(['prefix' => 'purchase-request'], function () {
                Route::get('/purchase', 'PurchaseRequestController@index')->name('ordermanagement.purchase')->middleware('access:order_management,view');
                //New Buyer Request Admin Pannel
                Route::get('/', 'PurchaseRequestController@indexPurchaseRequest')->name('custom.ordermanagement.purchase')->middleware('access:order_management,view');
                Route::post('/change-status', 'PurchaseRequestController@changeStatus')->name('purchase.changestatus')->middleware('access:order_management,edit');
                Route::get('/details/{orderId?}', 'PurchaseRequestController@details')->name('purchase.request.details')->middleware('access:order_management,view');
                Route::post('/purchase-price', 'PurchaseRequestController@addPrice')->name('purchase.request.price')->middleware('access:order_management,create'); //for custom request
                Route::post('/rating', 'PurchaseRequestController@rating')->name('purchase-request.rating');
                //export buyer's order data route
                Route::get('export', 'PurchaseRequestController@export')->name('purchase-request.export');
                //change validity
                Route::post('/change-validity', 'PurchaseRequestController@changeValidity')->name('purchase.changevalidity');

                //Buyer Admin Negotiation Status
                Route::get('/buyer-negotiations/{orderId?}', 'PurchaseRequestController@buyerNegotiationStatus')->name('buyer.request.negotiation');
                // Submit Button For Buyer Negotiation on Admin 
                Route::post('submit-negotiation', 'PurchaseRequestController@submitBuyerNegotiation')->name('buyer.negotiation.submit');
                //Create PO
                Route::get('create-po/{requestId?}', 'PurchaseRequestController@createPo')->name('purchase.createpo');
                // Route::get('response-create-po/{requestId?}', 'PurchaseRequestController@createResponsePo')->name('purchase.response.createpo');
                // Send Mail Create PO
                Route::get('send-mail', 'PurchaseRequestController@sendMailBuyer')->name('buyer.sendmail');
                Route::get('send-mail-response-seller', 'PurchaseRequestController@sendMailResponseSeller')->name('seller.response.sendmail');
                // Dispatched Details Status
                Route::get('dispatch-details/{id?}', 'PurchaseRequestController@dispatchDetails')->name('dispatch.status');
                Route::post('save-dispatch-details', 'PurchaseRequestController@savedispatchDetails')->name('dispatch.details.save');
                // Request Payment Status
                Route::get('/payment-status/{id?}', 'PurchaseRequestController@paymentStatus')->name('purchase.request.payment-status');
                Route::post('save-payment-status', 'PurchaseRequestController@savePaymentStatus')->name('save.buyer.payment.status');
                Route::get('/update-payment-status/{id?}', 'PurchaseRequestController@updatepaymentStatus')->name('purchase.request.payment-update-status');
                Route::post('update-payment-status', 'PurchaseRequestController@saveUpdatePaymentStatus')->name('save.buyer.payment.update.status');
                // View Response
                // Route::get('/view1-response/{request_id?}', 'PurchaseRequestController@viewResponse')->name('seller.view.response');
                // Accepted button on selected Seller change status at accept
                Route::post('accepted-seller', 'PurchaseRequestController@changeResponse')->name('accepted-seller');
                // View Response Buyer Admin Negotiation on Seller Product
                // Route::get('/seller-negotiations/{request_id?}', 'PurchaseRequestController@viewResponsenegotiationStatus')->name('seller.response.negotiation');
                // Save View Response Seller Admin Negotiation On Buyer Product
                Route::post('submit-seller-negotiation', 'PurchaseRequestController@saveResponseNegotiation')->name('saveresponse.seller.negotiation');
                // Delivery Status Seller On Buyer Request in View Response
                // Route::get('/seller-pickup/{request_id?}', 'PurchaseRequestController@viewResponsePickipStatus')->name('seller.response.pickup');
                Route::post('save-pickup-details', 'PurchaseRequestController@saveRequestpicking')->name('seller.pickup.details.save');
                // View Response Seller Admin Payment Status on Buyer Product
                // Route::get('/response-seller-payment/{request_id?}', 'PurchaseRequestController@viewResponsePaymentStatus')->name('response.seller.payment');
                Route::post('save-buyer-payment-response', 'PurchaseRequestController@responsePaymentStatus')->name('seller.payment.response');
                // View Response Seller On Buyer product Logs
                Route::get('/seller-respose-logs/{request_id?}', 'PurchaseRequestController@sellerRequestLog')->name('response.seller.log.details')->middleware('access:order_management,view');
                // New Custom Details
                Route::get('/buyer-logs/{productId?}', 'PurchaseRequestController@customLogDetails')->name('custom.buyer.log.details')->middleware('access:order_management,view');
            });
        });

        // Redirection Routes For Inventory

        Route::group(['prefix' => 'order-management/inventory'], function () {
            Route::group(['prefix' => 'purchase-request'], function () {
                Route::get('/view1-response/{request_id?}', 'OrderManagement\PurchaseRequestController@viewResponse')->name('seller.view.response');
                Route::get('response-create-po/{requestId?}', 'OrderManagement\PurchaseRequestController@createResponsePo')->name('purchase.response.createpo');
                 Route::get('/responded', 'InventoryController@respondedIndex')->name('respondedInventory')->middleware('access:product_management,view');
            Route::get('/in-process', 'InventoryController@inProcessIndex')->name('inProcessInventory')->middleware('access:product_management,view');
                Route::get('/seller-pickup/{request_id?}', 'OrderManagement\PurchaseRequestController@viewResponsePickipStatus')->name('seller.response.pickup');
                Route::get('/response-seller-payment/{request_id?}', 'OrderManagement\PurchaseRequestController@viewResponsePaymentStatus')->name('response.seller.payment');
              
                Route::get('/seller-negotiations/{request_id?}', 'OrderManagement\PurchaseRequestController@viewResponsenegotiationStatus')->name('seller.response.negotiation');
              
            });
            Route::group(['prefix' => 'sale-request'], function () {
                Route::get('/view-response/{request_id?}', 'OrderManagement\SaleRequestController@viewResponse')->name('buyer.view.response');
                Route::get('create-po/{requestId?}', 'OrderManagement\SaleRequestController@createPo')->name('sale.createpo');
                Route::get('/buyer-delivery/{request_id?}', 'OrderManagement\SaleRequestController@viewResponseDeliveryStatus')->name('viewresponse.request.delivery');
                Route::get('/response-buyer-payment/{request_id?}', 'OrderManagement\SaleRequestController@viewResponsePaymentStatus')->name('viewresponse.request.payment');

                Route::get('/buyer-negotiations/{request_id?}', 'OrderManagement\SaleRequestController@viewResponsenegotiationStatus')->name('viewresponse.request.negotiation');

            });
        });

        // Ends Here


        //product management route

        Route::group(['prefix' => 'product', 'namespace' => 'Product'], function () {

            Route::get('/', 'ProductController@index')->name('product')->middleware('access:product_management,view');
            Route::post('/change-status', 'ProductController@changeStatus')->name('product.changestatus')->middleware('access:product_management,edit');
            Route::get('/details/{productId?}', 'ProductController@details')->name('product.details')->middleware('access:product_management,view');
            Route::get('/new-product', 'ProductController@newProduct')->name('product.new')->middleware('access:product_management,create');
            Route::post('/new-product-add', 'ProductController@addNewProduct')->name('product.new.add')->middleware('access:product_management,create');
            Route::post('/change-validity', 'ProductController@changeValidity')->name('product.changevalidity')->middleware('access:product_management,edit');

            Route::get('/export', 'ProductController@export')->name('product.export');
        });
        Route::group(['prefix' => 'order-management/inventory'], function () {
            Route::get('/', 'InventoryController@index')->name('inventory')->middleware('access:product_management,view');
            Route::post('/change-status', 'InventoryController@changeStatus')->name('inventory.changestatus')->middleware('access:product_management,edit');
            Route::get('/details/{productId?}', 'InventoryController@details')->name('inventory.details')->middleware('access:product_management,view');
            Route::get('/edit-inventory/{productId?}', 'InventoryController@editInventory')->name('inventory.edit');
            Route::post('/update-inventory', 'InventoryController@updateInventory')->name('product.inventory.update');
        });
        //route to get scrap type color for product management page
        Route::get('/scrap-color', 'MasterDataController@scrapTypeColor')->name('scraptype.color');
        // route for cms
        Route::group(['prefix' => 'cms'], function () {
            Route::get('/', 'CmsController@index')->name('cms')->middleware('access:cms,view');
            Route::post('/add', 'CmsController@save')->name('cms.save')->middleware('access:cms,create');
        });
        //route for faq
        Route::group(['prefix' => 'faq'], function () {
            Route::get('/', 'FaqController@index')->name('faq')->middleware('access:faq,view');
            Route::post('/add', 'FaqController@addFaq')->name('faq.add')->middleware('access:faq,create');
        });

        //route for chat user/buyer & seller
        Route::group(['prefix' => 'chat', 'namespace' => 'Chat'], function () {
            Route::group(['prefix' => 'seller'], function () {
                Route::get('/', 'SellerChatController@index')->name('seller.chat.list');
                Route::post('/details', 'SellerChatController@chatDetails')->name('seller.chat.details');
                Route::post('/send-message', 'SellerChatController@sendMessage')->name('seller.message.send');
            });
            Route::group(['prefix' => 'buyer'], function () {
                Route::get('/', 'BuyerChatController@index')->name('buyer.chat.list');
                Route::post('/details', 'BuyerChatController@chatDetails')->name('buyer.chat.details');
                Route::post('/send-message', 'BuyerChatController@sendMessage')->name('buyer.message.send');
            });
        });

        //route for buyer & seller query
        Route::group(['prefix' => 'query', 'namespace' => 'Query'], function () {
            Route::group(['prefix' => 'seller'], function () {

                Route::get('/', 'SellerQueryController@index')->name('seller.query');
                Route::post('save', 'SellerQueryController@save')->name('seller.query.save');
            });
            Route::group(['prefix' => 'buyer'], function () {

                Route::get('/', 'BuyerQueryController@index')->name('buyer.query');
                Route::post('save', 'BuyerQueryController@save')->name('query.save');
            });
        });

        //rating and review management route
        Route::group(['prefix' => 'rating-review'], function () {
            Route::group(['prefix' => 'seller'], function () {
                Route::get('/', 'RatingReviewController@adminSellerRating')->name('seller.rating')->middleware('access:rating_&_review,view');
                Route::get('/details/{seller_id?}', 'RatingReviewController@adminSellerRatingDetails')->name('seller.rating.details');
                Route::get('/data', 'RatingReviewController@adminSellerRatingDetailsData')->name('seller.rating.details.data');
            });

            Route::group(['prefix' => 'buyer'], function () {
                Route::get('/', 'RatingReviewController@adminBuyerRating')->name('buyer.rating')->middleware('access:rating_&_review,view');
                Route::get('/details/{buyer_id?}', 'RatingReviewController@adminBuyerRatingDetails')->name('buyer.rating.details');
                Route::get('/data', 'RatingReviewController@adminBuyerRatingDetailsData')->name('buyer.rating.details.data');
            });
        });

        //route for payment management
        Route::group(['prefix' => 'payment', 'namespace' => 'Payment'], function () {
            Route::get('/purchase-history', 'PurchaseHistoryController@index')->name('purchase.history')->middleware('access:payment_management,view');
            Route::post('/payment-status', 'PurchaseHistoryController@paymentRecieve')->name('purchase.payment.recieve');
            Route::get('/purchase-history/export', 'PurchaseHistoryController@purchaseHistoryExport')->name('purchase.history.export');
            Route::get('/sale-history', 'SaleHistoryController@index')->name('sale.history')->middleware('access:payment_management,view');
            Route::post('/status', 'SaleHistoryController@paymentRecieve')->name('sale.payment.recieve');
            Route::get('/sale-history/export', 'SaleHistoryController@saleHistoryExport')->name('sale.history.export');
        });

        Route::group(['prefix' => 'subadmin', 'namespace' => 'Subadmin'], function () {
            Route::get('/', 'SubadminController@index')->name('subadmin.list')->middleware('access:subadmin_management,view');
            Route::post('/save', 'SubadminController@addSubadmin')->name('subadmin.add')->middleware('access:subadmin_management,create');
            Route::post('/delete', 'SubadminController@deleteAdmin')->name('subadmin.delete')->middleware('access:subadmin_management,delete');
            //role management route
            Route::get('/role-management', 'AccessController@index')->name('role')->middleware('access:role_management,view');
            Route::post('/add-role', 'AccessController@addRole')->name('role.add')->middleware('access:role_management,create');
            Route::get('/permission', 'AccessController@permission')->name('role.permission')->middleware('access:role_management,view');
            Route::post('/add-permission', 'AccessController@addPermission')->name('role.permission.add')->middleware('access:role_management,create');
            //unauthorised route
            Route::get('/unauthorized', 'AccessController@unauthorized')->name('unauthorized');
        });



        //help & support
        Route::get('/help-support', 'HelpSupportController@helpSupport')->name('help-support')->middleware('access:help_&_support,view');
        Route::post('/help-support-save', 'HelpSupportController@saveHelpSupport')->name('help-support.save');

        //admin notification
        Route::get('/notification', 'AdminNotificationController@index')->name('notification')->middleware('access:notification_management,view');
        Route::post('/send-notification', 'AdminNotificationController@sendNotification')->name('notification.send');

        //order issue admin response route

        Route::group(['prefix' => 'call-support'], function () {
            Route::get('/sale', 'OrderIssueAdminResponse@sale')->name('admin-response.sale');
            Route::get('/sale-issue-details/{id?}', 'OrderIssueAdminResponse@saleIssueDetails')->name('admin-response.sale.details');

            Route::post('/sale-response', 'OrderIssueAdminResponse@saveSaleResponse')->name('admin-response.sale.save');
            Route::get('/purchase', 'OrderIssueAdminResponse@purchase')->name('admin-response.purchase');
            Route::get('/purchase-issue-details/{id?}', 'OrderIssueAdminResponse@purchaseIssueDetails')->name('admin-response.purchase.details');
            Route::post('/purchase-response', 'OrderIssueAdminResponse@savePurchaseResponse')->name('admin-response.purchase.save');
        });

        //credit management route
        Route::group(['prefix' => 'credit-management'], function () {
            Route::get('/credit', 'CreditController@index')->name('credit');
            Route::post('/credit/add', 'CreditController@addCredit')->name('credit.add');
            Route::get('/profit', 'ProfitController@index')->name('profit');
            Route::post('/profit/add', 'ProfitController@addProfit')->name('profit.add');
        });

        //badge management

        Route::group(['prefix' => 'badge-management', 'namespace' => 'BadgeManagement'], function () {
            Route::group(['prefix' => 'seller'], function () {
                Route::get('/', 'SellerBadgeController@index')->name('seller.badge');
                Route::get('/add', 'SellerBadgeController@badge')->name('seller.badge.add');
                Route::post('/save', 'SellerBadgeController@badgeSave')->name('seller.badge.save');
                Route::get('/allote', 'SellerBadgeController@alloteBadge')->name('seller.badge.allote');
                Route::post('/allote-badge', 'SellerBadgeController@alloteBadgeSave')->name('seller.badge.allote.save');
            });
            Route::group(['prefix' => 'buyer'], function () {
                Route::get('/', 'BuyerBadgeController@index')->name('buyer.badge');
                Route::get('/add', 'BuyerBadgeController@badge')->name('buyer.badge.add');
                Route::post('/save', 'BuyerBadgeController@badgeSave')->name('buyer.badge.save');
                Route::get('/allote', 'BuyerBadgeController@alloteBadge')->name('buyer.badge.allote');
                Route::post('/allote-badge', 'BuyerBadgeController@alloteBadgeSave')->name('buyer.badge.allote.save');
            });
        });

        //route for admin notice
        Route::group(['prefix' => 'notice'], function () {
            Route::get('/', 'NoticeController@index')->name('notice');
            Route::post('/add', 'NoticeController@add')->name('notice.add');
        });
    });
});
