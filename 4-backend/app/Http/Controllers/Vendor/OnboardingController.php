<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\VendorProfile;
use App\Services\Hubtel\HubtelClient;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Vendor onboarding: register shop -> pay GH₵300 -> upload KYC -> admin approval.
 */
class OnboardingController extends Controller
{
    public function start()
    {
        $foundingLimit = (int) config('marketplace.founding_vendor_limit');
        $takenSlots = VendorProfile::whereIn('status', ['pending_kyc', 'approved'])->count();

        return view('vendor.onboarding.start', [
            'foundingLimit' => $foundingLimit,
            'foundingRemaining' => max(0, $foundingLimit - $takenSlots),
            'registrationFeeCedis' => config('marketplace.vendor_registration_fee_pesewas') / 100,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'shop_name' => 'required|string|max:120|unique:vendor_profiles,shop_name',
            'region'    => 'required|string|max:60',
            'story'     => 'nullable|string|max:2000',
            'latitude'  => 'required|numeric|between:-90,90',   // shop GPS pin from the map widget
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        // Founding-vendor programme: the first N vendors register free.
        // The GH₵300 fee reinstates automatically once the cohort is full.
        $foundingLimit = (int) config('marketplace.founding_vendor_limit');
        // Only vendors who progressed to KYC (or approval) consume waiver slots —
        // abandoned pending_payment registrations can't squat the founding cohort.
        $isFounding = VendorProfile::whereIn('status', ['pending_kyc', 'approved'])->count() < $foundingLimit;

        $profile = VendorProfile::create([
            ...$data,
            'user_id'      => $request->user()->id,
            'slug'         => Str::slug($data['shop_name']),
            'is_founding'  => $isFounding,
            'status'       => $isFounding ? 'pending_kyc' : 'pending_payment',
            'registration_fee_pesewas' => $isFounding ? 0 : config('marketplace.vendor_registration_fee_pesewas'),
            'registration_paid_at'     => $isFounding ? now() : null, // waived counts as settled
        ]);

        return $isFounding
            ? redirect()->route('vendor.onboarding.kyc.form', $profile)
                ->with('status', 'Akwaaba, founding vendor! Your registration fee is waived — upload your documents to go live.')
            : redirect()->route('vendor.onboarding.pay', $profile);
    }

    /** GH₵300 registration fee via Hubtel checkout. */
    public function pay(Request $request, VendorProfile $profile, HubtelClient $hubtel)
    {
        abort_unless($profile->user_id === $request->user()->id, 403);
        abort_unless($profile->status === 'pending_payment', 400);
        abort_if($profile->is_founding, 400, 'Founding vendors register free — no payment needed.');

        $reference = 'VREG-' . Str::uuid();

        Payment::create([
            'user_id'        => $request->user()->id,
            'purpose'        => 'vendor_registration',
            'amount_pesewas' => $profile->registration_fee_pesewas,
            'status'         => 'pending',
            'hubtel_checkout_id' => $reference, // clientReference; resolved in the webhook
        ]);

        $checkout = $hubtel->createCheckout(
            clientReference: $reference,
            amountPesewas:   $profile->registration_fee_pesewas,
            description:     "Okatakyie vendor registration — {$profile->shop_name}",
        );

        return redirect()->away($checkout['checkoutUrl']);
    }

    /**
     * Show the KYC upload form. Route::view() cannot pass the {profile} route
     * parameter into a Blade view, so this needs a real controller method -
     * the form otherwise has no way to know which profile it's for, or to
     * build the correct submit URL.
     */
    public function kycForm(Request $request, VendorProfile $profile)
    {
        abort_unless($profile->user_id === $request->user()->id, 403);

        return view('vendor.onboarding.kyc', ['profile' => $profile]);
    }

    /**
     * KYC documents, stored encrypted on a private disk.
     * Identity rule: Ghanaian vendors verify with their Ghana National ID Card;
     * foreign nationals verify with a CERTIFIED copy of their passport.
     */
    public function uploadKyc(Request $request, VendorProfile $profile)
    {
        abort_unless($profile->user_id === $request->user()->id, 403);

        $request->validate([
            'nationality'   => 'required|in:ghanaian,foreign',
            'ghana_card'    => 'required_if:nationality,ghanaian|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'passport'      => 'required_if:nationality,foreign|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'business_cert' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $profile->update([
            'nationality'        => $request->nationality,
            'ghana_card_path'    => $request->file('ghana_card')?->store('kyc', 'private'),
            'passport_path'      => $request->file('passport')?->store('kyc', 'private'),
            'business_cert_path' => $request->file('business_cert')?->store('kyc', 'private'),
            'status'             => 'pending_kyc',
        ]);

        return redirect()->route('vendor.onboarding.pending')
            ->with('status', 'Documents received — our team reviews within 24 hours.');
    }
}
