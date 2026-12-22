<?php

namespace App\Http\Controllers\Api\Partner;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PartnerApiController extends Controller
{
    /**
     * Authenticate a Growth Partner and issue a personal access token.
     */
    public function login(Request $request)
    {
        $username = $request->input('email') ?: $request->input('username');
        $password = $request->input('password', '');

        if (empty($username) || empty($password)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'missing_credentials',
                'message' => 'Email and password are required.',
            ], 400);
        }

        $user = User::where('email', $username)->first();

        if (!$user || !Hash::check($password, $user->password)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'invalid_credentials',
                'message' => 'Invalid email address or password.',
            ], 401);
        }

        $partner = $user->growthPartner;

        if (!$partner) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'not_a_partner',
                'message' => 'Access denied. Your account is not registered as a Growth Partner.',
            ], 403);
        }

        if ($partner->status !== 'active') {
            return response()->json([
                'status'  => 'error',
                'code'    => 'partner_inactive',
                'message' => 'Your Growth Partner account has been deactivated. Please contact administration.',
            ], 403);
        }

        // Save FCM token if provided (mobile app support)
        if ($request->filled('fcm_token')) {
            $user->update(['fcm_token' => $request->input('fcm_token')]);
        }

        $token = $user->createToken('Growth Partner Access Token')->accessToken;
        $refLink = url('/register?ref=' . $partner->partner_code);

        return response()->json([
            'status'  => 'success',
            'message' => 'Partner login successful.',
            'data'    => [
                'partner_id'            => $partner->id,
                'partner_code'          => $partner->partner_code,
                'name'                  => $user->name,
                'email'                 => $user->email,
                'phone'                 => $user->phone,
                'commission_percentage' => (float) $partner->commission_percentage,
                'referral_link'         => $refLink,
                'access_token'          => $token,
                'token_type'            => 'Bearer',
            ],
        ], 200);
    }

    /**
     * Get dashboard KPIs and overview for the authenticated partner.
     */
    public function dashboard(Request $request)
    {
        $user = Auth::user();
        $partner = $user->growthPartner;

        if (!$partner) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'not_a_partner',
                'message' => 'No active Growth Partner profile found.',
            ], 403);
        }
        
        // Auto-reconcile and backfill any missing commissions for attributed businesses
        try {
            \App\Services\PartnerCommissionService::reconcilePartnerCommissions($partner);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error("PartnerApiController@dashboard reconcile error: " . $e->getMessage());
        }

        $businessesIntroduced    = $partner->businesses()->count();
        $activePaidBusinesses    = $partner->businesses()->whereIn('vendor_subscription_active', ['active', 'yes'])->count();
        $newPaidSignups          = $partner->businesses()
            ->whereIn('vendor_subscription_active', ['active', 'yes'])
            ->where('created_at', '>=', now()->startOfMonth())
            ->count();
        $cancelledBusinesses     = $partner->businesses()->where('vendor_subscription_active', 'cancelled')->count();
        $totalSubscriptionRev    = (float) $partner->total_revenue;
        $currentCommissionRate   = (float) $partner->commission_percentage;
        $totalCommissionEarned   = (float) $partner->total_commission_earned;
        $commissionPaid          = (float) $partner->total_commission_paid;
        $commissionOutstanding   = (float) $partner->outstanding_commission;
        $consumerRegistrations   = User::where('referred_by_partner_id', $partner->id)
            ->where('role', '!=', 'seller')
            ->count();

        $refLink = url('/register?ref=' . $partner->partner_code);

        return response()->json([
            'status' => 'success',
            'data'   => [
                'partner' => [
                    'id'                    => $partner->id,
                    'partner_code'          => $partner->partner_code,
                    'name'                  => $user->name,
                    'email'                 => $user->email,
                    'commission_percentage' => $currentCommissionRate,
                    'referral_link'         => $refLink,
                ],
                'kpis' => [
                    'businesses_introduced'                => $businessesIntroduced,
                    'active_paid_businesses'               => $activePaidBusinesses,
                    'new_paid_signups'                     => $newPaidSignups,
                    'cancelled_businesses'                 => $cancelledBusinesses,
                    'total_subscription_revenue_generated' => $totalSubscriptionRev,
                    'current_commission_percentage'        => $currentCommissionRate,
                    'total_commission_earned'              => $totalCommissionEarned,
                    'commission_paid'                      => $commissionPaid,
                    'commission_outstanding'               => $commissionOutstanding,
                    'consumer_registrations'               => $consumerRegistrations,
                ],
            ],
        ], 200);
    }

    /**
     * Get paginated list of introduced businesses for the authenticated partner.
     */
    public function businesses(Request $request)
    {
        $partner = Auth::user()->growthPartner;

        if (!$partner) {
            return response()->json(['status' => 'error', 'message' => 'Partner profile not found.'], 403);
        }

        $query = $partner->businesses();

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('dokan_store_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $status = $request->input('status');
            if ($status === 'active') {
                $query->whereIn('vendor_subscription_active', ['active', 'yes']);
            } elseif ($status === 'cancelled') {
                $query->where('vendor_subscription_active', 'cancelled');
            } elseif ($status === 'inactive') {
                $query->whereNotIn('vendor_subscription_active', ['active', 'yes', 'cancelled']);
            }
        }

        $perPage = (int) $request->input('per_page', 15);
        $paginated = $query->orderBy('created_at', 'desc')->paginate($perPage);

        // Preload revenues
        $bizIds = $paginated->pluck('id')->toArray();
        $revenues = $partner->commissions()
            ->whereIn('business_user_id', $bizIds)
            ->select('business_user_id', DB::raw('SUM(subscription_amount_ex_vat) as total_rev'))
            ->groupBy('business_user_id')
            ->pluck('total_rev', 'business_user_id');

        $data = $paginated->getCollection()->map(function ($biz) use ($revenues) {
            $subActive = in_array($biz->vendor_subscription_active, ['active', 'yes']);
            $status = $subActive ? 'active' : ($biz->vendor_subscription_active === 'cancelled' ? 'cancelled' : 'inactive');

            return [
                'id'                  => $biz->id,
                'name'                => $biz->name,
                'store_name'          => $biz->dokan_store_name ?: $biz->name,
                'email'               => $biz->email,
                'phone'               => $biz->phone,
                'signup_date'         => $biz->created_at ? $biz->created_at->format('Y-m-d H:i:s') : null,
                'subscription_plan'   => $biz->vendor_subscription_plan ?: 'None',
                'subscription_status' => $status,
                'revenue_generated'   => (float) ($revenues[$biz->id] ?? 0.0),
            ];
        });

        return response()->json([
            'status'     => 'success',
            'data'       => $data,
            'pagination' => [
                'current_page' => $paginated->currentPage(),
                'last_page'    => $paginated->lastPage(),
                'per_page'     => $paginated->perPage(),
                'total'        => $paginated->total(),
            ],
        ], 200);
    }

    /**
     * Get paginated commission breakdown logs for the authenticated partner.
     */
    public function commissions(Request $request)
    {
        $partner = Auth::user()->growthPartner;

        if (!$partner) {
            return response()->json(['status' => 'error', 'message' => 'Partner profile not found.'], 403);
        }

        $query = $partner->commissions()->with(['business', 'payout']);

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $perPage = (int) $request->input('per_page', 15);
        $paginated = $query->orderBy('created_at', 'desc')->paginate($perPage);

        $data = $paginated->getCollection()->map(function ($comm) {
            return [
                'id'                         => $comm->id,
                'order_id'                   => $comm->order_id,
                'order_date'                 => $comm->created_at ? $comm->created_at->format('Y-m-d H:i:s') : null,
                'business_id'                => $comm->business_user_id,
                'business_name'              => $comm->business ? ($comm->business->dokan_store_name ?: $comm->business->name) : 'N/A',
                'subscription_plan'          => $comm->business ? ($comm->business->vendor_subscription_plan ?: 'Annual Plan') : 'Annual Plan',
                'subscription_amount_ex_vat' => (float) $comm->subscription_amount_ex_vat,
                'commission_percentage'      => (float) $comm->commission_percentage,
                'commission_amount'          => (float) $comm->commission_amount,
                'status'                     => $comm->status,
                'paid_at'                    => $comm->paid_at ? $comm->paid_at->format('Y-m-d H:i:s') : null,
                'invoice_reference'          => $comm->payout ? $comm->payout->invoice_reference : null,
            ];
        });

        return response()->json([
            'status'     => 'success',
            'data'       => $data,
            'pagination' => [
                'current_page' => $paginated->currentPage(),
                'last_page'    => $paginated->lastPage(),
                'per_page'     => $paginated->perPage(),
                'total'        => $paginated->total(),
            ],
        ], 200);
    }

    /**
     * Get authenticated partner profile.
     */
    public function profile(Request $request)
    {
        $user = Auth::user();
        $partner = $user->growthPartner;

        return response()->json([
            'status' => 'success',
            'data'   => [
                'user_id'               => $user->id,
                'partner_id'            => $partner->id,
                'name'                  => $user->name,
                'email'                 => $user->email,
                'phone'                 => $user->phone,
                'partner_code'          => $partner->partner_code,
                'commission_percentage' => (float) $partner->commission_percentage,
                'referral_link'         => url('/register?ref=' . $partner->partner_code),
                'status'                => $partner->status,
                'member_since'          => $partner->created_at ? $partner->created_at->format('Y-m-d') : null,
                'agreement'             => [
                    'has_agreement'  => $partner->hasAgreement(),
                    'file_name'      => $partner->hasAgreement() ? $partner->agreement_original_name : null,
                    'file_size'      => $partner->hasAgreement() ? $partner->agreement_file_size : null,
                    'formatted_size' => $partner->hasAgreement() ? $partner->formatted_agreement_size : null,
                    'uploaded_at'    => $partner->hasAgreement() && $partner->agreement_uploaded_at ? $partner->agreement_uploaded_at->format('Y-m-d H:i:s') : null,
                    'view_url'       => $partner->hasAgreement() ? route('partner.agreement.view') : null,
                    'download_url'   => $partner->hasAgreement() ? route('partner.agreement.download') : null,
                ],
            ],
        ], 200);
    }

    /**
     * Get agreement status & metadata for the authenticated partner.
     */
    public function agreement(Request $request)
    {
        $partner = Auth::user()->growthPartner;

        if (!$partner) {
            return response()->json(['status' => 'error', 'message' => 'Partner profile not found.'], 403);
        }

        return response()->json([
            'status' => 'success',
            'data'   => [
                'has_agreement'  => $partner->hasAgreement(),
                'file_name'      => $partner->hasAgreement() ? $partner->agreement_original_name : null,
                'file_size'      => $partner->hasAgreement() ? $partner->agreement_file_size : null,
                'formatted_size' => $partner->hasAgreement() ? $partner->formatted_agreement_size : null,
                'uploaded_at'    => $partner->hasAgreement() && $partner->agreement_uploaded_at ? $partner->agreement_uploaded_at->format('Y-m-d H:i:s') : null,
                'view_url'       => $partner->hasAgreement() ? route('partner.agreement.view') : null,
                'download_url'   => $partner->hasAgreement() ? route('partner.agreement.download') : null,
            ],
        ], 200);
    }

    /**
     * Download the agreement document for authenticated partner via API.
     */
    public function downloadAgreement(Request $request)
    {
        $partner = Auth::user()->growthPartner;

        if (!$partner || !$partner->hasAgreement()) {
            return response()->json(['status' => 'error', 'message' => 'No agreement found for your account.'], 404);
        }

        $filePath = null;
        $disks = ['local', 'public'];
        foreach ($disks as $disk) {
            if (\Illuminate\Support\Facades\Storage::disk($disk)->exists($partner->agreement_path)) {
                $filePath = \Illuminate\Support\Facades\Storage::disk($disk)->path($partner->agreement_path);
                break;
            }
        }

        if (!$filePath) {
            $paths = [
                storage_path('app/private/' . $partner->agreement_path),
                storage_path('app/' . $partner->agreement_path),
                storage_path('app/public/' . $partner->agreement_path),
            ];
            foreach ($paths as $path) {
                if (file_exists($path)) {
                    $filePath = $path;
                    break;
                }
            }
        }

        if (!$filePath || !file_exists($filePath)) {
            return response()->json(['status' => 'error', 'message' => 'Agreement file not found on disk.'], 404);
        }

        $fileName = $partner->agreement_original_name ?: "Agreement_{$partner->partner_code}.pdf";

        return response()->download($filePath, $fileName, [
            'Content-Type' => 'application/pdf',
        ]);
    }

    /**
     * Revoke current API token.
     */
    public function logout(Request $request)
    {
        if ($request->user() && $request->user()->token()) {
            $request->user()->token()->revoke();
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Successfully logged out.',
        ], 200);
    }
}
