<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use JWTAuth;
use Exception;
use Tymon\JWTAuth\Http\Middleware\BaseMiddleware;

class JwtMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        try {
            $user = JWTAuth::parseToken()->authenticate();
            
             if($user) {
                if( ($user->is_user_active == "active") || ($user->is_user_active == "pending") ) {
                    $user;
                }  else {
                    $response = [
                        'success'      => false,
                        'isAuthorized' => 401,
                        'message'      => "Konto vom Administrator deaktiviert",
                        'status'       => 401,
                        'code'         => 401
                    ];
                    //print_r($response, 401);
                    //http_response_code(201);
                    http_response_code(401);
                    print_r(json_encode($response, JSON_PRETTY_PRINT));
                    exit();
                }
            }  else {
                $response = [
                    'success'      => false,
                    'isAuthorized' => 401,
                    'message'      => "Konto vom Administrator gelöscht",
                    'status'       => 401,
                    'code'         => 401
                ];
                //print_r($response, 401);
                //http_response_code(201);
                http_response_code(401);
                print_r(json_encode($response, JSON_PRETTY_PRINT));
                exit();
            } 
        } catch (Exception $e) {
            if ($e instanceof \Tymon\JWTAuth\Exceptions\TokenInvalidException){

                // if ( $request->hasHeader("Accept-Language") ) { 
                //     if($request->header("Accept-Language")=='en'){
                //         $response = [
                //             'success'      => false,
                //             'isAuthorized' => 401,
                //             'message'      => "Your account has been used on another device",
                //             'status'       => 401,
                //             'code'         => 401
                //         ];
                //     }else{
                //         $response = [
                //             'success'      => false,
                //             'isAuthorized' => 401,
                //             'message'      => "Dein Account wurde auf einem anderen Gerät verwendet",
                //             'status'       => 401,
                //             'code'         => 401
                //         ];
                //     }
                // }else{
                //     $response = [
                //         'success'      => false,
                //         'isAuthorized' => 401,
                //         'message'      => "Dein Account wurde auf einem anderen Gerät verwendet",
                //         'status'       => 401,
                //         'code'         => 401
                //     ];
                // }
                $response = [
                    'success'      => false,
                    'isAuthorized' => 401,
                    'message'      => "Dein Account wurde auf einem anderen Gerät verwendet",
                    'status'       => 401,
                    'code'         => 401
                ];
                
                //print_r($response, 401);
                //http_response_code(201);
                http_response_code(401);
                print_r(json_encode($response, JSON_PRETTY_PRINT));
                exit();
            }else if ($e instanceof \Tymon\JWTAuth\Exceptions\TokenExpiredException){
                $response = [
                    'success'      => false,
                    'isAuthorized' => 401,
                    'message'      => "Bitte melde dich erneut an. Bei Problemen kontaktiere uns bitte",
                    'status'       => 401,
                    'code'         => 401
                ];
                http_response_code(401);
                print_r(json_encode($response, JSON_PRETTY_PRINT));
                exit();
            }else{
                $response = [
                    'success'      => false,
                    'isAuthorized' => 404,
                    'message'      => "Bitte melde dich erneut an. Bei Problemen kontaktiere uns bitte",
                    'status'       => 404,
                    'code'         => 404,
                ];
                http_response_code(404);
                print_r(json_encode($response, JSON_PRETTY_PRINT));
                exit();
            }
        }    
            return $next($request);
    }
}
