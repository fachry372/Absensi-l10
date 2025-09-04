<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // ✅ ini penting

class RedirectController
{
    public function __invoke()
    {
        $user = Auth::user();

        return match ($user->role) {
            'pengawas' => redirect('/pengawas/dashboard'),
            'kelas' => redirect('/kelas/dashboard'),
            default => abort(403),
        };
    }
}
