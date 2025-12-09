<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

class AuthUserController extends Controller
{
    public function getCurrentUser()
    {
        $user = auth()->user();

        return response()->json([
            'user' => $user,
            'shop' => $user->shop,
            'roles' => $user->getRoleNames(),
            'permissions' => $user->getAllPermissions()->pluck('name'),
        ]);
    }
}
