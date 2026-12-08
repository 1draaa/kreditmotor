<?php

namespace App\Http\Responses;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Symfony\Component\HttpFoundation\Response;

/**
 * Respons setelah login berhasil: arahkan admin ke dashboard admin dan
 * pelanggan ke dashboard pelanggan, tanpa mengorbankan fitur dua faktor Fortify.
 */
class RoleBasedLoginResponse implements LoginResponseContract
{
    /**
     * Create an HTTP response that represents the object.
     */
    public function toResponse($request): Response
    {
        if ($request->wantsJson()) {
            return new JsonResponse(['two_factor' => false]);
        }

        return redirect()->intended($this->defaultRedirectFor());
    }

    /**
     * Tujuan default berdasarkan peran pengguna yang baru masuk.
     */
    protected function defaultRedirectFor(): string
    {
        $user = Auth::user();

        return $user instanceof User && $user->role === 'admin'
            ? route('admin.dashboard')
            : route('customer.dashboard');
    }
}
