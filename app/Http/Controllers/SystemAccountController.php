<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class SystemAccountController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $accounts = User::with('organization')
            ->where(function ($query) {
                $query->whereIn('role', ['super_admin', 'superviseur', 'admin_systeme'])
                    ->orWhere(function ($query) {
                        $query->where('role', 'administrateur')
                            ->where(function ($query) {
                                $query->whereNull('organization_id')
                                    ->orWhereHas('organization', fn ($organizationQuery) => $organizationQuery->where('is_super_admin', true));
                            });
                    });
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('role')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.accounts.index', compact('accounts', 'search'));
    }
}
