<?php

namespace App\Http\Controllers\Api\v2;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SwagController extends Controller
{
    
    /**
 *    @OA\Response(
     *          response=422,
     *          description="The mobile no format is invalid."
     *         ),
 */
    /**
     * @OA\Post(
     *     path="/plasso-plastic/api/v2/login/",
     *   @OA\Response(
     *          response=200,
     *          description="Successful operation",
     *         ),
     *   @OA\Response(
     *          response=401,
     *          description="Unauthenticated",
     *         ),
     *   @OA\Response(
     *          response=422,
     *          description="The mobile no format is invalid."
     *         ),
     *     tags={"Login"},
     *     summary="Mobile_login",
     *     description="Multiple status values can be provided with comma separated string",
    
     *     operationId="login",
     *     @OA\Parameter(
     *         name="user_type",
     *         in="query",
     *         description="Status values that needed to be considered for filter",
     *         required=true,
     *         explode=true,
     *         @OA\Schema(
     *            
     *             type="integer",
     *            
     *         )
     *     ),
     *            @OA\Parameter(
     *         name="mobile_no",
     *         in="query",
     *         description="Status values that needed to be considered for filter",
     *         required=true,
     *         explode=true,
     *         @OA\Schema(
     *            
     *             type="integer",
     *            
     *         )
     *     ),
     
    *)
     */




}
