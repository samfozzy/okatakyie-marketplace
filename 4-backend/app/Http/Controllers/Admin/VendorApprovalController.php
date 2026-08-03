<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use App\Models\VendorProfile;
use Illuminate\Http\Request;

class VendorApprovalController extends Controller
{
    public function index()
    {
        return view('admin.vendors.pending', [
            'profiles' => VendorProfile::where('status', 'pending_kyc')->with('user')->oldest('updated_at')->paginate(20),
        ]);
    }

    public function approve(Request $request, VendorProfile $profile)
    {
        abort_unless($profile->status === 'pending_kyc', 400);
        abort_if(is_null($profile->registration_paid_at), 400, 'GH₵300 registration fee not confirmed yet.');
        abort_if($profile->nationality === 'ghanaian' && ! $profile->ghana_card_path, 400, 'Ghana Card missing.');
        abort_if($profile->nationality === 'foreign' && ! $profile->passport_path, 400, 'Certified passport missing.');

        $profile->update(['status' => 'approved', 'approved_at' => now()]);
        $profile->user->update(['role' => 'vendor']);

        $this->audit($request->user(), 'vendor.approved', $profile);
        // event(new VendorApproved($profile)) -> "Akwaaba, your shop is live" email

        return back()->with('status', "{$profile->shop_name} approved and live.");
    }

    public function reject(Request $request, VendorProfile $profile)
    {
        $request->validate(['reason' => 'required|string|max:500']);
        $profile->update(['status' => 'suspended']);
        $this->audit($request->user(), 'vendor.rejected', $profile, ['reason' => $request->reason]);

        return back()->with('status', 'Vendor rejected — reason sent by email.');
    }

    private function audit(User $admin, string $action, VendorProfile $profile, array $meta = []): void
    {
        AuditLog::create([
            'user_id' => $admin->id, 'action' => $action,
            'subject_type' => VendorProfile::class, 'subject_id' => $profile->id,
            'meta' => $meta, 'ip' => request()->ip(), 'created_at' => now(),
        ]);
    }
}
