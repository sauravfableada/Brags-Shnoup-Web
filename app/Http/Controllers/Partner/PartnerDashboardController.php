<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PartnerDashboardController extends Controller
{
    /**
     * Display the Growth Partner Dashboard.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $partner = $user->growthPartner;

        // ──────────────── 10 KPI Statistics ────────────────
        $businessesIntroduced    = $partner->businesses()->count();
        $activePaidBusinesses    = $partner->businesses()->whereIn('vendor_subscription_active', ['active', 'yes'])->count();
        $newPaidSignups          = $partner->businesses()
            ->whereIn('vendor_subscription_active', ['active', 'yes'])
            ->where('created_at', '>=', now()->startOfMonth())
            ->count();
        $cancelledBusinesses     = $partner->businesses()->where('vendor_subscription_active', 'cancelled')->count();
        $totalSubscriptionRev    = $partner->total_revenue;
        $currentCommissionRate   = (float) $partner->commission_percentage;
        $totalCommissionEarned   = $partner->total_commission_earned;
        $commissionPaid          = $partner->total_commission_paid;
        $commissionOutstanding   = $partner->outstanding_commission;
        $consumerRegistrations   = User::where('referred_by_partner_id', $partner->id)
            ->where('role', '!=', 'seller')
            ->count();

        // Unique referral link
        $refLink = url('/register?ref=' . $partner->partner_code);

        // ──────────────── Introduced Businesses ────────────────
        $bizQuery = $partner->businesses();

        if ($request->filled('biz_search')) {
            $search = trim($request->input('biz_search'));
            $bizQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('dokan_store_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('biz_status')) {
            $status = $request->input('biz_status');
            if ($status === 'active') {
                $bizQuery->whereIn('vendor_subscription_active', ['active', 'yes']);
            } elseif ($status === 'cancelled') {
                $bizQuery->where('vendor_subscription_active', 'cancelled');
            } elseif ($status === 'inactive') {
                $bizQuery->whereNotIn('vendor_subscription_active', ['active', 'yes', 'cancelled']);
            }
        }

        $businesses = $bizQuery->orderBy('created_at', 'desc')
            ->paginate(10, ['*'], 'businesses_page')
            ->withQueryString();

        // Grouped revenue generated per business (prevents N+1 queries)
        $revenueByBiz = $partner->commissions()
            ->select('business_user_id', DB::raw('SUM(subscription_amount_ex_vat) as total_rev'))
            ->groupBy('business_user_id')
            ->pluck('total_rev', 'business_user_id');

        // ──────────────── Commission Breakdown ────────────────
        $commQuery = $partner->commissions()->with(['business', 'payout']);

        if ($request->filled('comm_status')) {
            $commQuery->where('status', $request->input('comm_status'));
        }

        $commissions = $commQuery->orderBy('created_at', 'desc')
            ->paginate(15, ['*'], 'commissions_page')
            ->withQueryString();

        // ──────────────── Payout Settlements ────────────────
        $payouts = $partner->payouts()->orderBy('paid_at', 'desc')->get();
        $settledPayoutsCount = $payouts->count();
        $conversionRate = $businessesIntroduced > 0 ? round(($activePaidBusinesses / $businessesIntroduced) * 100, 1) : 0;

        return view('partner.dashboard', compact(
            'partner',
            'user',
            'refLink',
            'businessesIntroduced',
            'activePaidBusinesses',
            'newPaidSignups',
            'cancelledBusinesses',
            'totalSubscriptionRev',
            'currentCommissionRate',
            'totalCommissionEarned',
            'commissionPaid',
            'commissionOutstanding',
            'consumerRegistrations',
            'settledPayoutsCount',
            'conversionRate',
            'businesses',
            'revenueByBiz',
            'commissions',
            'payouts'
        ));
    }

    /**
     * View the partner's signed agreement inline in browser.
     */
    public function viewAgreement()
    {
        $partner = Auth::user()->growthPartner;

        if (!$partner || !$partner->hasAgreement()) {
            return redirect()->route('partner.dashboard')
                ->with('error', 'No signed agreement document is currently available for your account.');
        }

        $filePath = $this->getAgreementFullPath($partner);
        if (!$filePath || !file_exists($filePath)) {
            return redirect()->route('partner.dashboard')
                ->with('error', 'The agreement file could not be located on the server. Please contact support.');
        }

        $fileName = $partner->agreement_original_name ?: "SHNOUP_Partner_Agreement_{$partner->partner_code}.pdf";

        return response()->file($filePath, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . addslashes($fileName) . '"',
        ]);
    }

    /**
     * Download the partner's signed agreement document.
     */
    public function downloadAgreement()
    {
        $partner = Auth::user()->growthPartner;

        if (!$partner || !$partner->hasAgreement()) {
            return redirect()->route('partner.dashboard')
                ->with('error', 'No signed agreement document is currently available for download.');
        }

        $filePath = $this->getAgreementFullPath($partner);
        if (!$filePath || !file_exists($filePath)) {
            return redirect()->route('partner.dashboard')
                ->with('error', 'The agreement file could not be located on the server. Please contact support.');
        }

        $fileName = $partner->agreement_original_name ?: "SHNOUP_Partner_Agreement_{$partner->partner_code}.pdf";

        return response()->download($filePath, $fileName, [
            'Content-Type' => 'application/pdf',
        ]);
    }

    /**
     * Resolve the absolute physical path of the partner agreement across disks.
     */
    protected function getAgreementFullPath($partner): ?string
    {
        if (empty($partner->agreement_path)) {
            return null;
        }

        $disks = ['local', 'public'];
        foreach ($disks as $disk) {
            if (\Illuminate\Support\Facades\Storage::disk($disk)->exists($partner->agreement_path)) {
                return \Illuminate\Support\Facades\Storage::disk($disk)->path($partner->agreement_path);
            }
        }

        $paths = [
            storage_path('app/private/' . $partner->agreement_path),
            storage_path('app/' . $partner->agreement_path),
            storage_path('app/public/' . $partner->agreement_path),
        ];

        foreach ($paths as $path) {
            if (file_exists($path)) {
                return $path;
            }
        }

        return null;
    }
}

