<?php

namespace App\Http\Controllers\Rider;

use App\Http\Controllers\Controller;
use App\Models\RiderProfile;
use Illuminate\Http\Request;

/** Free rider registration: vehicle + documents -> admin approval -> role flips to rider. */
class OnboardingController extends Controller
{
    public function store(Request $request)
    {
        abort_if($request->user()->riderProfile()->exists(), 400, 'You already have a rider application.');

        // Identity rule: a valid driver's licence is REQUIRED for every rider, no
        // exceptions. Ghanaian riders add their Ghana National ID Card; foreign
        // nationals add a CERTIFIED copy of their passport (licence still required).
        $data = $request->validate([
            'vehicle_type'         => 'required|in:motorbike,pickup,truck',
            'vehicle_registration' => 'required|string|max:30',
            'momo_number'          => 'required|string|max:20',
            'nationality'          => 'required|in:ghanaian,foreign',
            'license'              => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'ghana_card'           => 'required_if:nationality,ghanaian|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'passport'             => 'required_if:nationality,foreign|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'vehicle_photo'        => 'required|image|max:5120',
        ]);

        RiderProfile::create([
            'user_id'              => $request->user()->id,
            'vehicle_type'         => $data['vehicle_type'],
            'vehicle_registration' => strtoupper($data['vehicle_registration']),
            'momo_number'          => $data['momo_number'],
            'nationality'          => $data['nationality'],
            'license_path'         => $request->file('license')->store('kyc', 'private'),
            'ghana_card_path'      => $request->file('ghana_card')?->store('kyc', 'private'),
            'passport_path'        => $request->file('passport')?->store('kyc', 'private'),
            'vehicle_photo_path'   => $request->file('vehicle_photo')->store('kyc', 'private'),
            'status'               => 'pending',
        ]);

        return redirect()->route('rider.onboarding.pending')
            ->with('status', 'Documents received — approval usually takes 24 hours. Registration is free, and you keep 80% of every delivery.');
    }
}
