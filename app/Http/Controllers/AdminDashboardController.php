<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $today = now()->startOfDay();
        $monthStart = now()->startOfMonth();

        $statistics = [
            'totalOrganizations' => Organization::count(),
            'pendingOrganizations' => Organization::where('status', 'pending')->count(),
            'newOrganizationsToday' => Organization::whereDate('created_at', $today)->count(),
            'newOrganizationsThisMonth' => Organization::where('created_at', '>=', $monthStart)->count(),
            'activeOrganizations' => Organization::where('status', 'active')->count(),
            'activeSubscriptions' => Organization::where('plan', '!=', 'trial')
                ->where('status', 'active')
                ->where(function ($query) use ($today) {
                    $query->whereNull('subscription_ends_at')
                        ->orWhereDate('subscription_ends_at', '>=', $today);
                })
                ->count(),
            'activeTrials' => Organization::where('plan', 'trial')
                ->where('status', 'active')
                ->whereDate('trial_ends_at', '>=', $today)
                ->count(),
            'expiredTrials' => Organization::where('plan', 'trial')
                ->whereDate('trial_ends_at', '<', $today)
                ->count(),
            'expiringSubscriptions' => Organization::where('plan', '!=', 'trial')
                ->where('status', 'active')
                ->whereDate('subscription_ends_at', '>=', $today)
                ->whereDate('subscription_ends_at', '<=', now()->addDays(7)->endOfDay())
                ->count(),
            'suspendedOrganizations' => Organization::where('status', 'suspended')->count(),
            'globalAccounts' => User::whereIn('role', ['super_admin', 'superviseur', 'admin_systeme'])
                ->orWhere(function ($query) {
                    $query->where('role', 'administrateur')
                        ->where(function ($query) {
                            $query->whereNull('organization_id')
                                ->orWhereHas('organization', fn ($organizationQuery) => $organizationQuery->where('is_super_admin', true));
                        });
                })
                ->count(),
        ];

        $planDistribution = Organization::selectRaw('plan, COUNT(*) as total')
            ->groupBy('plan')
            ->pluck('total', 'plan');

        $recentOrganizations = Organization::latest()->take(8)->get();

        return view('admin.dashboard', compact('statistics', 'planDistribution', 'recentOrganizations'));
    }
}
