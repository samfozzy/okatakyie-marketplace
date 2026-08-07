<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Order;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function dashboard(Request $request)
    {
        $user = $request->user();

        // Sub-orders (one per vendor) belong to the customer directly via user_id,
        // same pattern already used for the vendor-side equivalent query.
        $orders = Order::where('user_id', $user->id)
            ->whereNotNull('parent_id')
            ->with(['vendorProfile', 'items'])
            ->latest()
            ->paginate(10);

        return view('account.dashboard', [
            'user' => $user,
            'orders' => $orders,
            'addresses' => $user->addresses()->orderByDesc('is_default')->get(),
        ]);
    }

    /**
     * No address-creation route existed anywhere in the app before this - a real
     * gap, since checkout requires an address to exist and disables the place-order
     * button without one. Added here since the account dashboard is the natural
     * home for it.
     */
    public function storeAddress(Request $request)
    {
        $data = $request->validate([
            'label'           => 'nullable|string|max:40',
            'recipient_name'  => 'required|string|max:120',
            'recipient_phone' => 'required|string|max:20',
            'line1'           => 'required|string|max:255',
            'city'            => 'required|string|max:80',
            'region'          => 'required|string|max:60',
            'latitude'        => 'nullable|numeric|between:-90,90',
            'longitude'       => 'nullable|numeric|between:-180,180',
        ]);

        $isFirst = ! $request->user()->addresses()->exists();

        $request->user()->addresses()->create([
            ...$data,
            'label' => $data['label'] ?: 'Home',
            'is_default' => $isFirst, // first address a customer adds becomes their default automatically
        ]);

        return back()->with('status', 'Address added.');
    }

    public function destroyAddress(Request $request, Address $address)
    {
        abort_unless($address->user_id === $request->user()->id, 403);
        $address->delete();

        return back()->with('status', 'Address removed.');
    }

    public function setDefaultAddress(Request $request, Address $address)
    {
        abort_unless($address->user_id === $request->user()->id, 403);
        $request->user()->addresses()->update(['is_default' => false]);
        $address->update(['is_default' => true]);

        return back()->with('status', 'Default address updated.');
    }
}
