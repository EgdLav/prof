<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function register(Request $request)
    {
        $v = validator($request->all(), [
            'nickname' => 'required|string|max:20',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:3',
        ]);

        if ($v->fails()) {
            return $this->errors($v->errors());
        }

        $user = User::create($v->validated());
        return response()->json([
            'data' => [
                'user' => new UserResource($user),
            ]
        ], 201);
    }

    public function  login(Request $request)
    {
        $v = validator([
            'email' => 'required',
            'password' => 'required',
        ]);
        if ($v->fails()) {
            return $this->errors($v->errors());
        }
        $credentials = request(['email', 'password']);
        if (!auth()->attempt($credentials)) {
            return $this->errors('failed', code: 401);
        }

        $user = auth()->user();

        $token = Str::uuid();
        $user->update(['token' => $token]);
        return response()->json(['credentials' => $user['token']]);
    }
    public function logout(Request $request) {
        $user = auth()->user();
        $user->update(['token' => null]);
        return response()->noContent();
    }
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

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
