<?php
defined("INACTIVE") or define("INACTIVE", 0);
defined("ACTIVE") or define("ACTIVE", 1);
defined("REJECTED") or define("REJECTED", 2);
defined("DELETED") or define("DELETED", 3);
defined("SOLD") or define("SOLD", 4);




//for date formate
defined("DATE_FORMAT") or define("DATE_FORMAT", 'd M Y');
defined("TIME_FORMAT") or define("TIME_FORMAT", 'g:i a');
defined("SQL_DATE_FORMAT") or define("SQL_DATE_FORMAT", 'Y-m-d');
defined("SIMPLE_DATE_FORMAT") or define("SIMPLE_DATE_FORMAT", 'm/d/Y');
defined("DATE_TIME_FORMAT") or define("DATE_TIME_FORMAT", 'd M Y,H:i A');



//status code
defined("ACCESS_DENIED") or define("ACCESS_DENIED", 403); //permission 
defined("FATAL_ERROR") or define("FATAL_ERROR", 500);
defined('SERVER_ERROR') or define('SERVER_ERROR', 500);
defined('AUTH_ERROR') or define('AUTH_ERROR', 401);
defined('BLOCK_ERROR') or define('BLOCK_ERROR', 406);
defined("PARAM_MISSING") or define("PARAM_MISSING", 418);
defined("EXCEPTION_500") or define("EXCEPTION_500", 500);
defined('TOKEN_EXPIRED') or define('TOKEN_EXPIRED', 401);
defined('NOT_EXIST') or define('NOT_EXIST', 402);
defined('LINK_EXPIRED') or define('LINK_EXPIRED', 415);
defined('INCORRECT_PARAM') or define('INCORRECT_PARAM', 405);
defined('EXISTS') or define('EXISTS', 403);
defined('INVALID_IMAGE_EXTENSION') or define('INVALID_IMAGE_EXTENSION', 406);
defined('INVALID') or define('INVALID', 406);
defined('SUCCESS') or define('SUCCESS', 200);
defined('REQUIRED') or define('REQUIRED', 201);

defined('FAIL') or define('FAIL', 500);
defined('FAILED') or define('FAILED', 400); //invalid 
defined('UNPROCESSABLE_ENTITY') or define('UNPROCESSABLE_ENTITY', 422); //validation error
//user type
defined('SELLER') or define('SELLER', 1);
defined('BUYER') or define('BUYER', 2);
//file type
defined('IMAGE') or define('IMAGE', 1);
defined('VIDEO') or define('VIDEO', 2);

defined('ITEM_PER_PAGE') or define('ITEM_PER_PAGE', 10);
defined('HOME_PER_PAGE_ITEM') or define('HOME_PER_PAGE_ITEM', 5);

//business type

defined('PRIVATE') or define('PRIVATE', 1);
defined('PUBLIC') or define('PUBLIC', 2);
defined('OTHER') or define('OTHER', 3);

//this is used for order type(requested,ongoing & (completed or rejected)) for the buyer
defined('ONGOINGORDER') or define('ONGOINGORDER', 1);
defined('ORDERREQUEST') or define('ORDERREQUEST', 2);
defined('ORDERHISTORY') or define('ORDERHISTORY', 3);

//seller product status type
defined('SELLORDERSTATUS') or define('SELLORDERSTATUS', 1);
defined('SELLORDERHISTORY') or define('SELLORDERHISTORY', 2);






return [
    'USERTYPE' => [
        'SELLER' => 1,
        'BUYER' => 2,
    ],
    'USERTYPEVALUES' => [
        1 => 'Seller',
        2 => 'Buyer'
    ],

    'ORDERSTATUSVALUES' => [
        1 => 'Placed',
        2 => 'Accepted',
        3 => 'Dispatched',
        4 => 'Delivered',
        5 => 'Cancelled',
    ],
    'ORDERSTATUS' => [
        'PLACED' => 1,
        'ACCEPTED' => 2,
        'DISPATCHED' => 3,
        'DELIVERED' => 4,
        'CANCELLED' => 5,
    ],

    'PRODUCTSTATUS' => [
        'AVAILABLE' => 0,
        'SOLD' => 1,

    ],
    'PRODUCTSTATUSVALUES' => [
        0 => 'Available',
        1 => 'Sold',

    ],

    'PRODUCTTYPE' => [

        'SELLER' => 1,
        'ADMIN' => 2

    ],
    'PRODUCTTYPEVALUES' => [

        1 => 'Seller',
        2 => 'Admin'

    ],
    'BUSINESSTYPES' => [
        'TRADER' => 1,
        'MANUFACTURER' => 2,
        'RECYCLER' => 3
    ],
    'BUSINESSTYPESVALUES' => [
        1 => 'Trader',
        2 => 'Manufacturer',
        3 => 'Recycler'
    ],
    'SELLERPRODUCTSTATUS' => [
        'PLACED' => 1,
        'ACCEPTED' => 2,
        'PICKED' => 3,
        'COMPLETED' => 4,
        'CANCELLED' => 5,
    ],
    'SELLERPRODUCTSTATUSVALUES' => [
        1 => 'Placed',
        2 => 'Accepted',
        3 => 'Picked',
        4 => 'Completed',
        5 => 'Cancelled',
    ],

    'SALESTATUS' => [
        'UNSOLD' => 0,
        'SOLD' => 1
    ],
    'SALESTATUSVALUE' => [
        0 => 'Unsold',
        1 => 'Sold'
    ],
//for cms
    'CONTENTTYPE' => [
        'ABOUTUS' => 1,
        'PRIVACYPOLICY' => 2,
        'TERMSCONDITION' => 3
    ],

    'CONTENTTYPEVALUES' => [
        1=>'About Us',
        2=>'Privacy Policy',
        3=>'Terms & Condition'
    ]



];
