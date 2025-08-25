<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Illuminate\Http\Request;

class LoginResponse implements LoginResponseContract
{
    /**
     * Create an HTTP response that represents the object.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function toResponse($request)
    {
        $user = auth()->user();

        // Check if user has admin role
        if ($user && $user->hasRole('admin')) {
            return $request->wantsJson()
                ? new JsonResponse([], 200)
                : redirect()->intended('/dashboard');
        }

        // Default redirect for regular users to landing page
        return $request->wantsJson()
            ? new JsonResponse([], 200)
            : redirect()->intended('/');
    }
}