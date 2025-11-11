<?php

namespace App\Traits;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

trait HasRole
{
    public function authorizeRole($roles)
    {
        $user = Auth::user()->load('role');
        Log::info('User role in authorizeRole: ', ['role'=> $user->role]);

        if (!$user || !in_array($user->role->name, (array) $roles)) {
            abort(response()->json(['message' => 'Unauthorized'], 403));
        }
    }
}
