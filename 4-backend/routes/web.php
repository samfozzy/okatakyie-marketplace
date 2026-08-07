<?php

use App\Http\Controllers\Account\OrderTrackingController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HubtelCallbackController;
use App\Http\Controllers\Rider\RiderController;
use App\Http\Controllers\Vendor;
use Illuminate\Support\Facades\Route;

// ── Storefront (public, server-rendered for SEO) ─────────────────────────────
Route::get('/', [\App\Http\Controllers\StorefrontController::class, 'home'])->name('home');
Route::middleware('auth')->group(function () {
    Route::get('/delivery', [\App\Http\Controllers\CourierController::class, 'show'])->name('courier.book');
    Route::post('/delivery/quote', [\App\Http\Controllers\CourierController::class, 'quote'])->name('courier.quote');
    Route::post('/delivery', [\App\Http\Controllers\CourierController::class, 'store'])->name('courier.store');
});
Route::get('/category/{slug}', fn () => view('storefront.category'))->name('category.show');
Route::get('/product/{slug}',  [\App\Http\Controllers\StorefrontController::class, 'product'])->name('product.show');
Route::get('/page/{slug}',     fn () => view('storefront.page'))->name('page.show');

// ── Authentication ───────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/register', [\App\Http\Controllers\AuthController::class, 'register'])->middleware('throttle:5,1');
    Route::view('/forgot-password', 'auth.forgot')->name('password.request');
    Route::post('/forgot-password', [\App\Http\Controllers\AuthController::class, 'sendResetLink'])->middleware('throttle:3,1')->name('password.email');
    Route::get('/reset-password/{token}', [\App\Http\Controllers\AuthController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [\App\Http\Controllers\AuthController::class, 'resetPassword'])->name('password.update');
});
Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ── Rider onboarding (free; parallels /sell) ─────────────────────────────────
Route::middleware('auth')->prefix('ride')->name('rider.onboarding.')->group(function () {
    Route::view('/', 'rider.onboarding.start')->name('start');
    Route::post('/', [\App\Http\Controllers\Rider\OnboardingController::class, 'store'])->name('store');
    Route::view('/pending', 'rider.onboarding.pending')->name('pending');
});

// ── Cart (works for guests and logged-in customers) ───────────────────────────
Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [\App\Http\Controllers\CartController::class, 'index'])->name('index');
    Route::post('/add', [\App\Http\Controllers\CartController::class, 'add'])->name('add');
    Route::patch('/{item}', [\App\Http\Controllers\CartController::class, 'update'])->name('update');
    Route::delete('/{item}', [\App\Http\Controllers\CartController::class, 'remove'])->name('remove');
});

// ── Payments ─────────────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::post('/checkout/{uuid}/pay', [CheckoutController::class, 'pay'])->name('checkout.pay');
    Route::get('/checkout/return', [CheckoutController::class, 'return'])->name('checkout.return');
});
Route::middleware('hubtel.verify')->post('/webhooks/hubtel', HubtelCallbackController::class)
    ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class])
    ->name('webhooks.hubtel');

// ── Customer account ─────────────────────────────────────────────────────────
Route::middleware('auth')->prefix('account')->name('account.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Account\AccountController::class, 'dashboard'])->name('dashboard');
    Route::post('/addresses', [\App\Http\Controllers\Account\AccountController::class, 'storeAddress'])->name('addresses.store');
    Route::delete('/addresses/{address}', [\App\Http\Controllers\Account\AccountController::class, 'destroyAddress'])->name('addresses.destroy');
    Route::post('/addresses/{address}/default', [\App\Http\Controllers\Account\AccountController::class, 'setDefaultAddress'])->name('addresses.default');
    Route::get('/orders/{order}', [OrderTrackingController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/confirm', [OrderTrackingController::class, 'confirmReceipt'])->name('orders.confirm');
    Route::post('/orders/{order}/dispute', [OrderTrackingController::class, 'openDispute'])->name('orders.dispute');
});

// ── Vendor onboarding (any authed user) + vendor panel (role-gated) ─────────
Route::middleware('auth')->prefix('sell')->name('vendor.onboarding.')->group(function () {
    Route::get('/', [Vendor\OnboardingController::class, 'start'])->name('start');
    Route::post('/', [Vendor\OnboardingController::class, 'store'])->name('store');
    Route::get('/{profile}/pay', [Vendor\OnboardingController::class, 'pay'])->name('pay');
    Route::get('/{profile}/kyc', [Vendor\OnboardingController::class, 'kycForm'])->name('kyc.form');
    Route::post('/{profile}/kyc', [Vendor\OnboardingController::class, 'uploadKyc'])->name('kyc');
    Route::view('/pending', 'vendor.onboarding.pending')->name('pending');
});

Route::middleware(['auth', 'role:vendor'])->prefix('vendor')->name('vendor.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Vendor\VendorDashboardController::class, 'index'])->name('dashboard');
    Route::get('/products', [Vendor\ProductController::class, 'index'])->name('products.index');
    Route::post('/products', [Vendor\ProductController::class, 'store'])->name('products.store');
    Route::patch('/products/{product}', [Vendor\ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [Vendor\ProductController::class, 'destroy'])->name('products.destroy');
    Route::get('/orders', [Vendor\OrderController::class, 'index'])->name('orders.index');
    Route::post('/orders/{order}/pickup', [Vendor\OrderController::class, 'requestPickup'])->name('orders.pickup');
    Route::post('/payout-method', [Vendor\EarningsController::class, 'updatePayoutMethod'])->name('payout-method');
    Route::get('/earnings', [Vendor\EarningsController::class, 'index'])->name('earnings');
    Route::post('/earnings/withdraw', [Vendor\EarningsController::class, 'withdraw'])->name('earnings.withdraw');
});

// ── Rider (PWA JSON endpoints) ───────────────────────────────────────────────
Route::middleware(['auth', 'role:rider'])->prefix('rider')->name('rider.')->group(function () {
    Route::get('/', [RiderController::class, 'dashboard'])->name('dashboard');
    Route::post('/online', [RiderController::class, 'toggleOnline'])->name('online');
    Route::post('/location', [RiderController::class, 'updateLocation'])->name('location');
    Route::get('/jobs', [RiderController::class, 'jobFeed'])->name('jobs');
    Route::post('/jobs/{delivery}/accept', [RiderController::class, 'accept'])->name('jobs.accept');
    Route::post('/jobs/{delivery}/pickup', [RiderController::class, 'confirmPickup'])->name('jobs.pickup');
    Route::post('/jobs/{delivery}/complete', [RiderController::class, 'completeWithOtp'])->name('jobs.complete');
    Route::post('/withdraw', [RiderController::class, 'withdraw'])->name('withdraw');
});

// ── Admin ────────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:admin', '2fa'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/vendors/pending', [Admin\VendorApprovalController::class, 'index'])->name('vendors.pending');
    Route::post('/vendors/{profile}/approve', [Admin\VendorApprovalController::class, 'approve'])->name('vendors.approve');
    Route::post('/vendors/{profile}/reject', [Admin\VendorApprovalController::class, 'reject'])->name('vendors.reject');
    Route::post('/disputes/{dispute}/release', [Admin\EscrowDeskController::class, 'resolveRelease'])->name('disputes.release');
    Route::post('/disputes/{dispute}/refund', [Admin\EscrowDeskController::class, 'resolveRefund'])->name('disputes.refund');

    // ── Growth engine, intelligence layer, chat oversight - controllers existed, never routed ──
    Route::get('/growth', [Admin\GrowthController::class, 'index'])->name('growth');
    Route::post('/growth/{campaign}/approve', [Admin\GrowthController::class, 'approveCampaign'])->name('growth.approve');
    Route::post('/growth/{campaign}/launch', [Admin\GrowthController::class, 'launchCampaign'])->name('growth.launch');
    Route::get('/intelligence', [Admin\IntelligenceController::class, 'index'])->name('intelligence');
    Route::get('/chats', [Admin\ChatOversightController::class, 'index'])->name('chats.index');
    Route::get('/chats/{conversation}', [Admin\ChatOversightController::class, 'show'])->name('chats.show');
});

// ── Chat (customer + vendor + admin arbitration) ────────────────────────────
Route::middleware('auth')->prefix('chat')->name('chat.')->group(function () {
    Route::get('/', [\App\Http\Controllers\ChatController::class, 'index'])->name('index');
    Route::post('/start', [\App\Http\Controllers\ChatController::class, 'start'])->name('start');
    Route::get('/{conversation}', [\App\Http\Controllers\ChatController::class, 'show'])->name('show');
    Route::post('/{conversation}/send', [\App\Http\Controllers\ChatController::class, 'send'])->name('send');
});

// ── Reviews & marketing ──────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::post('/products/{product}/reviews', [\App\Http\Controllers\ReviewController::class, 'storeProduct'])->name('reviews.store');
});
Route::get('/unsubscribe/{user}', fn (\App\Models\User $user) =>
    tap($user->marketingPreference()->firstOrCreate([]))->update(['unsubscribed_all_at' => now()])
        ? view('marketing.unsubscribed') : abort(500)
)->name('marketing.unsubscribe')->middleware('signed');

// ── SEO & tracking ───────────────────────────────────────────────────────────
Route::get('/sitemap.xml', [\App\Http\Controllers\Seo\SitemapController::class, 'index'])->name('sitemap');
Route::post('/beacon', [\App\Http\Controllers\TrackingController::class, 'store'])->name('beacon');

// ── Currency selector (session-scoped; storefront views render prices through CurrencyService) ──
Route::post('/currency', function (\Illuminate\Http\Request $request) {
    $request->validate(['code' => 'required|in:GHS,USD,GBP,EUR,CNY']);
    session(['currency' => $request->code]);
    return back();
})->name('currency.set');

// ── Language selector (session-scoped; SetLocale middleware applies it site-wide) ──
Route::post('/language', function (\Illuminate\Http\Request $request) {
    $request->validate(['locale' => 'required|in:en,fr,es,de,zh']);
    session(['locale' => $request->locale]);
    return back();
})->name('language.set');

// ── Stories from the Makers + social sharing ─────────────────────────────────
Route::get('/stories', fn () => view('storefront.stories', [
    'stories' => \App\Models\MakerStory::where('is_published', true)
        ->with('vendorProfile:id,shop_name,slug')->orderBy('sort')->paginate(12),
]))->name('stories.index');

// WhatsApp share redirect (tracks share clicks per product before bouncing to wa.me)
Route::get('/share/whatsapp/{product:slug}', function (\App\Models\Product $product) {
    \App\Models\BrowsingEvent::create(['event' => 'share', 'product_id' => $product->id,
        'session_token' => session()->getId(), 'created_at' => now()]);
    $text = urlencode($product->name . ' — GH₵' . number_format($product->price_pesewas / 100, 2)
        . ' on Okatakyie ' . route('product.show', $product->slug));
    return redirect()->away('https://wa.me/?text=' . $text);
})->name('share.whatsapp');

// ── Live courier tracking (customer + vendor of the order; polling fallback to Pusher) ──
Route::middleware('auth')->get('/orders/{order}/courier-location', function (\App\Models\Order $order) {
    $user = request()->user();
    abort_unless(
        $user->id === $order->user_id || $user->id === $order->vendorProfile?->user_id,
        403);

    $delivery = $order->delivery;
    abort_unless($delivery && $delivery->riderProfile, 404);

    return response()->json([
        'status'     => $delivery->status,
        'lat'        => $delivery->riderProfile->latitude,
        'lng'        => $delivery->riderProfile->longitude,
        'updated_at' => $delivery->riderProfile->location_updated_at?->toIso8601String(),
        'rider'      => $delivery->riderProfile->user->name,
        'vehicle'    => $delivery->riderProfile->vehicle_type,
    ]);
})->name('orders.courier-location');

// ── Ohemaa: the platform's AI intermediary (role-aware, audited, guardrailed) ──
Route::middleware(['auth', 'throttle:30,1'])->post('/agent/chat',
    [\App\Http\Controllers\AgentController::class, 'chat'])->name('agent.chat');

// ── Two-factor (staff) ──
Route::middleware('auth')->group(function () {
    Route::get('/2fa/setup', [\App\Http\Controllers\TwoFactorController::class, 'setup'])->name('2fa.setup');
    Route::post('/2fa/confirm', [\App\Http\Controllers\TwoFactorController::class, 'confirm'])->name('2fa.confirm');
    Route::get('/2fa/challenge', [\App\Http\Controllers\TwoFactorController::class, 'challenge'])->name('2fa.challenge');
    Route::post('/2fa/verify', [\App\Http\Controllers\TwoFactorController::class, 'verify'])->name('2fa.verify');
});

// Public security policy + researcher acknowledgments
Route::view('/security-policy', 'security.policy')->name('security.policy');
Route::view('/security-acknowledgments', 'security.acknowledgments')->name('security.acknowledgments');
