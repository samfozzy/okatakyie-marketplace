<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Services\Chat\ChatService;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function __construct(private ChatService $chat) {}

    public function index(Request $request)
    {
        $user = $request->user();

        $conversations = Conversation::query()
            ->when($user->isVendor(),
                fn ($q) => $q->where('vendor_profile_id', $user->vendorProfile->id),
                fn ($q) => $q->where('customer_id', $user->id))
            ->with(['product:id,name,price_pesewas', 'order:id,number,status'])
            ->withCount(['messages as unread_count' => fn ($q) => $q->whereNull('read_at')->where('sender_id', '!=', $user->id)])
            ->orderByDesc('last_message_at')
            ->paginate(20);

        return view('chat.index', compact('conversations'));
    }

    public function show(Request $request, Conversation $conversation)
    {
        $this->authorizeAccess($request, $conversation);

        $conversation->messages()
            ->whereNull('read_at')->where('sender_id', '!=', $request->user()->id)
            ->update(['read_at' => now()]);

        return view('chat.show', [
            'conversation' => $conversation->load(['product.images', 'order', 'messages.sender:id,name']),
        ]);
    }

    /** Start a thread from a product page ("Chat with Vendor"). */
    public function start(Request $request)
    {
        $data = $request->validate([
            'vendor_profile_id' => 'required|exists:vendor_profiles,id',
            'product_id'        => 'nullable|exists:products,id',
            'order_id'          => 'nullable|exists:orders,id',
        ]);

        $conversation = $this->chat->open($request->user(),
            $data['vendor_profile_id'], $data['product_id'] ?? null, $data['order_id'] ?? null);

        return redirect()->route('chat.show', $conversation);
    }

    public function send(Request $request, Conversation $conversation)
    {
        $this->authorizeAccess($request, $conversation);

        $data = $request->validate(['body' => 'required|string|max:4000']);

        $message = $this->chat->send($conversation, $request->user(), $data['body']);

        return response()->json(['message' => $message]);
    }

    private function authorizeAccess(Request $request, Conversation $conversation): void
    {
        $user = $request->user();
        $allowed = $conversation->customer_id === $user->id
            || ($user->isVendor() && $conversation->vendor_profile_id === $user->vendorProfile?->id)
            || $user->isAdmin(); // dispute arbitration (disclosed in the privacy policy)

        abort_unless($allowed, 403);
    }
}
