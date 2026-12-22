<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\GrowthPartner;
use App\Models\PartnerCommission;
use App\Models\PartnerPayout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminPartnerController extends Controller
{
    public function index(Request $request)
    {
        $query = GrowthPartner::with(['user', 'businesses', 'commissions']);

        // Search
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('partner_code', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%")
                         ->orWhere('phone', 'like', "%{$search}%");
                  });
            });
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $partners = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        // High-level KPI aggregates
        $allPartners = GrowthPartner::all();
        $totalPartners = $allPartners->count();
        $totalActivePartners = $allPartners->where('status', 'active')->count();
        $totalRevenueGenerated = (float) PartnerCommission::sum('subscription_amount_ex_vat');
        $totalCommissionEarned = (float) PartnerCommission::sum('commission_amount');
        $totalCommissionPaid   = (float) PartnerPayout::sum('amount');
        $totalOutstanding      = max(0.0, round($totalCommissionEarned - $totalCommissionPaid, 2));
        $totalReferredSellers  = User::whereNotNull('referred_by_partner_id')->count();

        return view('admin.partners.index', compact(
            'partners',
            'totalPartners',
            'totalActivePartners',
            'totalRevenueGenerated',
            'totalCommissionEarned',
            'totalCommissionPaid',
            'totalOutstanding',
            'totalReferredSellers'
        ));
    }

    public function create()
    {
        $defaultCommission = \App\Models\Setting::get('default_growth_partner_commission_percentage', '50.00');
        return view('admin.partners.create', compact('defaultCommission'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|string|email|max:255|unique:users,email',
            'phone'                 => 'nullable|string|max:30',
            'password'              => 'required|string|min:8|confirmed',
            'partner_code'          => 'required|string|alpha_dash|max:50|unique:growth_partners,partner_code',
            'commission_percentage' => 'required|numeric|min:0|max:100',
            'status'                => 'required|in:active,disabled',
            'notes'                 => 'nullable|string|max:1000',
            'agreement_file'        => 'nullable|file|mimes:pdf|max:25600',
        ]);

        DB::beginTransaction();
        try {
            $user = User::create([
                'name'               => $validated['name'],
                'email'              => $validated['email'],
                'phone'              => $validated['phone'] ?? null,
                'password'           => Hash::make($validated['password']),
                'role'               => 'partner',
                'pw_user_status'     => 'approved',
                'registration_stage' => 1,
            ]);

            try {
                $user->assignRole('partner');
            } catch (\Throwable $e) {
                // Role may not exist in spatie roles table; fallback is user.role column
            }

            $partner = GrowthPartner::create([
                'user_id'               => $user->id,
                'partner_code'          => strtoupper(trim($validated['partner_code'])),
                'commission_percentage' => $validated['commission_percentage'],
                'status'                => $validated['status'],
                'notes'                 => $validated['notes'] ?? null,
            ]);

            if ($request->hasFile('agreement_file')) {
                $file = $request->file('agreement_file');
                $originalName = $file->getClientOriginalName();
                $storedFileName = 'agreement_' . $partner->id . '_' . time() . '_' . substr(md5(uniqid()), 0, 8) . '.pdf';
                $storedPath = $file->storeAs('agreements/partner_' . $partner->id, $storedFileName, 'local');

                $partner->update([
                    'agreement_path'          => $storedPath,
                    'agreement_original_name' => $originalName,
                    'agreement_file_size'     => $file->getSize(),
                    'agreement_mime_type'     => $file->getMimeType() ?: 'application/pdf',
                    'agreement_uploaded_at'   => now(),
                ]);
            }

            DB::commit();

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => "Growth Partner {$validated['name']} ({$partner->partner_code}) created successfully.",
                    'redirect' => route('admin.partners.show', $partner->id)
                ]);
            }

            return redirect()->route('admin.partners.show', $partner->id)
                ->with('success', "Growth Partner {$validated['name']} ({$partner->partner_code}) created successfully.");
        } catch (\Throwable $e) {
            DB::rollBack();
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Error creating Growth Partner: ' . $e->getMessage()], 500);
            }
            return back()->withInput()->with('error', 'Error creating Growth Partner: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $partner = GrowthPartner::findOrFail($id);

        // Auto-reconcile and backfill any missing commissions for attributed businesses
        try {
            \App\Services\PartnerCommissionService::reconcilePartnerCommissions($partner);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error("AdminPartnerController@show reconcile error: " . $e->getMessage());
        }

        $partner->load([
            'user',
            'businesses' => function ($q) {
                $q->orderBy('created_at', 'desc');
            },
            'commissions.order',
            'commissions.business',
            'payouts.admin'
        ]);

        $allSellers = User::where('role', 'seller')
            ->orderBy('name', 'asc')
            ->get(['id', 'name', 'email', 'dokan_store_name', 'referred_by_partner_id']);

        return view('admin.partners.show', compact('partner', 'allSellers'));
    }

    public function edit($id)
    {
        $partner = GrowthPartner::with('user')->findOrFail($id);
        return view('admin.partners.edit', compact('partner'));
    }

    public function update(Request $request, $id)
    {
        $partner = GrowthPartner::with('user')->findOrFail($id);
        $user = $partner->user;

        $validated = $request->validate([
            'name'                  => 'required|string|max:255',
            'email'                 => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'phone'                 => 'nullable|string|max:30',
            'password'              => 'nullable|string|min:8|confirmed',
            'partner_code'          => [
                'required',
                'string',
                'alpha_dash',
                'max:50',
                Rule::unique('growth_partners')->ignore($partner->id),
            ],
            'commission_percentage' => 'required|numeric|min:0|max:100',
            'status'                => 'required|in:active,disabled',
            'notes'                 => 'nullable|string|max:1000',
            'agreement_file'        => 'nullable|file|mimes:pdf|max:25600',
        ]);

        DB::beginTransaction();
        try {
            $userUpdates = [
                'name'  => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
            ];

            if (!empty($validated['password'])) {
                $userUpdates['password'] = Hash::make($validated['password']);
            }

            $user->update($userUpdates);

            $partner->update([
                'partner_code'          => strtoupper(trim($validated['partner_code'])),
                'commission_percentage' => $validated['commission_percentage'],
                'status'                => $validated['status'],
                'notes'                 => $validated['notes'] ?? null,
            ]);

            if ($request->hasFile('agreement_file')) {
                $file = $request->file('agreement_file');
                if (!empty($partner->agreement_path)) {
                    $existingPath = $this->getAgreementFullPath($partner);
                    if ($existingPath && file_exists($existingPath)) {
                        @unlink($existingPath);
                    }
                    \Illuminate\Support\Facades\Storage::disk('local')->delete($partner->agreement_path);
                }
                $originalName = $file->getClientOriginalName();
                $storedFileName = 'agreement_' . $partner->id . '_' . time() . '_' . substr(md5(uniqid()), 0, 8) . '.pdf';
                $storedPath = $file->storeAs('agreements/partner_' . $partner->id, $storedFileName, 'local');

                $partner->update([
                    'agreement_path'          => $storedPath,
                    'agreement_original_name' => $originalName,
                    'agreement_file_size'     => $file->getSize(),
                    'agreement_mime_type'     => $file->getMimeType() ?: 'application/pdf',
                    'agreement_uploaded_at'   => now(),
                ]);
            }

            DB::commit();

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Partner updated successfully.',
                    'redirect' => route('admin.partners.show', $partner->id)
                ]);
            }

            return redirect()->route('admin.partners.show', $partner->id)
                ->with('success', 'Partner updated successfully. Future transactions will apply ' . $partner->commission_percentage . '% commission.');
        } catch (\Throwable $e) {
            DB::rollBack();
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Error updating partner: ' . $e->getMessage()], 500);
            }
            return back()->withInput()->with('error', 'Error updating partner: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $partner = GrowthPartner::findOrFail($id);
        $name = $partner->user ? $partner->user->name : $partner->partner_code;

        $partner->update(['status' => 'disabled']);

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Growth Partner {$name} disabled successfully."
            ]);
        }

        return redirect()->route('admin.partners.index')
            ->with('success', "Growth Partner {$name} disabled successfully.");
    }

    /**
     * Manually attribute or reassign a business to a Growth Partner.
     */
    public function reassignBusiness(Request $request)
    {
        $validated = $request->validate([
            'seller_id'  => 'required|exists:users,id',
            'partner_id' => 'nullable|exists:growth_partners,id',
        ]);

        $seller = User::findOrFail($validated['seller_id']);

        if (!empty($validated['partner_id'])) {
            $partner = GrowthPartner::findOrFail($validated['partner_id']);
            $seller->update([
                'referred_by_partner_id' => $partner->id,
                'partner_referral_code'  => $partner->partner_code,
            ]);

            try {
                \App\Services\PartnerCommissionService::reconcilePartnerCommissions($partner);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error("AdminPartnerController@reassignBusiness reconcile error: " . $e->getMessage());
            }

            $msg = "Business {$seller->name} successfully attributed to {$partner->partner_code}.";
        } else {
            $seller->update([
                'referred_by_partner_id' => null,
                'partner_referral_code'  => null,
            ]);
            $msg = "Attribution removed from {$seller->name}.";
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => $msg]);
        }

        return back()->with('success', $msg);
    }

    /**
     * Record a payout / mark commission as paid.
     */
    public function recordPayout(Request $request, $id)
    {
        $partner = GrowthPartner::findOrFail($id);

        $validated = $request->validate([
            'amount'            => 'required|numeric|min:0.01',
            'invoice_reference' => 'nullable|string|max:100',
            'paid_at'           => 'required|date',
            'notes'             => 'nullable|string|max:1000',
        ]);

        DB::beginTransaction();
        try {
            $payout = PartnerPayout::create([
                'partner_id'        => $partner->id,
                'amount'            => $validated['amount'],
                'invoice_reference' => $validated['invoice_reference'] ?? null,
                'paid_at'           => $validated['paid_at'],
                'admin_id'          => auth()->id(),
                'notes'             => $validated['notes'] ?? null,
            ]);

            // Allocate paid amount to pending commissions oldest first
            $pendingCommissions = $partner->commissions()
                ->where('status', 'pending')
                ->orderBy('created_at', 'asc')
                ->get();

            $remainingAmount = (float) $validated['amount'];

            foreach ($pendingCommissions as $commission) {
                if ($remainingAmount <= 0) {
                    break;
                }

                $commissionAmount = (float) $commission->commission_amount;
                if ($remainingAmount >= $commissionAmount) {
                    $commission->update([
                        'status'    => 'paid',
                        'paid_at'   => $validated['paid_at'],
                        'payout_id' => $payout->id,
                    ]);
                    $remainingAmount -= $commissionAmount;
                } else {
                    // Partial coverage - still link to payout and mark paid
                    $commission->update([
                        'status'    => 'paid',
                        'paid_at'   => $validated['paid_at'],
                        'payout_id' => $payout->id,
                    ]);
                    $remainingAmount = 0;
                }
            }

            DB::commit();

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => "Payout of £" . number_format($validated['amount'], 2) . " logged successfully."
                ]);
            }

            return redirect()->route('admin.partners.show', $partner->id)
                ->with('success', "Payout of £" . number_format($validated['amount'], 2) . " logged successfully.");
        } catch (\Throwable $e) {
            DB::rollBack();
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Error recording payout: ' . $e->getMessage()], 500);
            }
            return back()->with('error', 'Error recording payout: ' . $e->getMessage());
        }
    }

    /**
     * Delete a payout record and revert associated commissions.
     */
    public function deletePayout($id)
    {
        $payout = PartnerPayout::findOrFail($id);
        $partnerId = $payout->partner_id;

        DB::beginTransaction();
        try {
            // Revert associated commissions to pending status
            PartnerCommission::where('payout_id', $payout->id)->update([
                'status' => 'pending',
                'paid_at' => null,
                'payout_id' => null
            ]);

            $payout->delete();

            DB::commit();

            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => "Payout record deleted successfully."
                ]);
            }

            return redirect()->route('admin.partners.show', $partnerId)
                ->with('success', "Payout record deleted successfully.");
        } catch (\Throwable $e) {
            DB::rollBack();
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Error deleting payout: ' . $e->getMessage()], 500);
            }
            return back()->with('error', 'Error deleting payout: ' . $e->getMessage());
        }
    }

    /**
     * Upload or replace a signed agreement PDF for a Growth Partner.
     */
    public function uploadAgreement(Request $request, $id)
    {
        $partner = GrowthPartner::findOrFail($id);

        $validated = $request->validate([
            'agreement_file' => 'required|file|mimes:pdf|max:25600', // max 25MB PDF
        ], [
            'agreement_file.required' => 'Please select a PDF file to upload.',
            'agreement_file.mimes'    => 'The agreement must be a valid PDF document (.pdf).',
            'agreement_file.max'      => 'The agreement PDF must not exceed 25MB.',
        ]);

        $file = $request->file('agreement_file');

        // Delete existing agreement file if present
        if (!empty($partner->agreement_path)) {
            $existingPath = $this->getAgreementFullPath($partner);
            if ($existingPath && file_exists($existingPath)) {
                @unlink($existingPath);
            }
            \Illuminate\Support\Facades\Storage::disk('local')->delete($partner->agreement_path);
        }

        // Store new PDF safely
        $originalName = $file->getClientOriginalName();
        $storedFileName = 'agreement_' . $partner->id . '_' . time() . '_' . substr(md5(uniqid()), 0, 8) . '.pdf';
        $storedPath = $file->storeAs('agreements/partner_' . $partner->id, $storedFileName, 'local');

        $partner->update([
            'agreement_path'          => $storedPath,
            'agreement_original_name' => $originalName,
            'agreement_file_size'     => $file->getSize(),
            'agreement_mime_type'     => $file->getMimeType() ?: 'application/pdf',
            'agreement_uploaded_at'   => now(),
        ]);

        $msg = "Signed agreement ({$originalName}) uploaded successfully for Partner {$partner->partner_code}.";

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $msg,
                'file_name' => $originalName,
                'file_size' => $partner->formatted_agreement_size,
                'uploaded_at' => $partner->agreement_uploaded_at ? $partner->agreement_uploaded_at->format('M d, Y H:i') : null,
            ]);
        }

        return redirect()->route('admin.partners.show', $partner->id)->with('success', $msg);
    }

    /**
     * View the agreement PDF inline in the browser (Admin view).
     */
    public function viewAgreement($id)
    {
        $partner = GrowthPartner::findOrFail($id);

        $filePath = $this->getAgreementFullPath($partner);
        if (!$filePath || !file_exists($filePath)) {
            return redirect()->route('admin.partners.show', $partner->id)
                ->with('error', 'The agreement file could not be found on the server.');
        }

        $fileName = $partner->agreement_original_name ?: "Agreement_{$partner->partner_code}.pdf";

        return response()->file($filePath, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . addslashes($fileName) . '"',
        ]);
    }

    /**
     * Download the agreement PDF directly (Admin download).
     */
    public function downloadAgreement($id)
    {
        $partner = GrowthPartner::findOrFail($id);

        $filePath = $this->getAgreementFullPath($partner);
        if (!$filePath || !file_exists($filePath)) {
            return redirect()->route('admin.partners.show', $partner->id)
                ->with('error', 'The agreement file could not be found on the server.');
        }

        $fileName = $partner->agreement_original_name ?: "Agreement_{$partner->partner_code}.pdf";

        return response()->download($filePath, $fileName, [
            'Content-Type' => 'application/pdf',
        ]);
    }

    /**
     * Delete the uploaded agreement PDF for a Growth Partner.
     */
    public function deleteAgreement($id)
    {
        $partner = GrowthPartner::findOrFail($id);

        if (!empty($partner->agreement_path)) {
            $existingPath = $this->getAgreementFullPath($partner);
            if ($existingPath && file_exists($existingPath)) {
                @unlink($existingPath);
            }
            \Illuminate\Support\Facades\Storage::disk('local')->delete($partner->agreement_path);
        }

        $partner->update([
            'agreement_path'          => null,
            'agreement_original_name' => null,
            'agreement_file_size'     => null,
            'agreement_mime_type'     => null,
            'agreement_uploaded_at'   => null,
        ]);

        $msg = "Agreement file removed successfully for Partner {$partner->partner_code}.";

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $msg,
            ]);
        }

        return redirect()->route('admin.partners.show', $partner->id)->with('success', $msg);
    }

    /**
     * Resolve the absolute physical path of the partner agreement across disks.
     */
    protected function getAgreementFullPath(GrowthPartner $partner): ?string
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

        // Direct path fallbacks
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

