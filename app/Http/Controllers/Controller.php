<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

/**
 * Class Controller
 * 
 * Base controller class for all application controllers.
 * 
 * @package App\Http\Controllers
 * 
 * @OA\Info(
 *     title="Mod.io API",
 *     version="1.0.0",
 *     description="API for managing games and mods",
 *     @OA\Contact(
 *         email="support@mod.io"
 *     )
 * )
 * @OA\SecurityScheme(
 *     type="oauth2",
 *     securityScheme="oauth2",
 *     @OA\Flow(
 *         flow="password",
 *         tokenUrl="/oauth/token",
 *         refreshUrl="/oauth/token",
 *         scopes={}
 *     )
 * )
 */
class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
}
