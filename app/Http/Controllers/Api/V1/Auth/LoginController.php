<?php

namespace App\Http\Controllers\Api\V1\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Auth\LoginRequest;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class LoginController extends Controller
{
    /**
     * Handle the incoming request
     *
     * @param LoginRequest $request
     * @return Response
     */
    public function store(LoginRequest $request): Response
    {
        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json(
                ['message' => 'Invalid login credentials']
            );
        }

        return response()->json(
            ['token' => Auth::user()->createToken('api-token')->plainTextToken],
            Response::HTTP_OK
        );
    }
}
