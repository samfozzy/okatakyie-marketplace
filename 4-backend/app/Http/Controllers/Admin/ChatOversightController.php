<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use Illuminate\Http\Request;

/**
 * Dispute rectification: admins can read any vendor<->customer conversation,
 * searchable by order number or participant. Read-only — admins observe, they
 * never write into the thread (system messages come through ChatService).
 * Access is logged; users are told in the Privacy Policy that conversations
 * may be reviewed for dispute resolution and safety.
 */
class ChatOversightController extends Controller
{
    public function index(Request $request)
    {
        $conversations = Conversation::query()
            ->when($request->q, fn ($query, $q) => $query
                ->whereHas('order', fn ($o) => $o->where('number', 'like', "%{$q}%"))
                ->orWhereHas('customer', fn ($c) => $c->where('name', 'like', "%{$q}%"))
                ->orWhereHas('vendorProfile', fn ($v) => $v->where('shop_name', 'like', "%{$q}%")))
            ->with(['order:id,number,status', 'customer:id,name', 'vendorProfile:id,shop_name'])
            ->withCount('messages')
            ->latest('updated_at')
            ->paginate(25);

        return view('admin.chats.index', ['conversations' => $conversations, 'q' => $request->q]);
    }

    public function show(Request $request, Conversation $conversation)
    {
        activity_log('admin.chat.viewed', ['conversation_id' => $conversation->id,
            'admin_id' => $request->user()->id]); // oversight itself is audited

        return view('admin.chats.show', [
            'conversation' => $conversation->load(['order.dispute', 'customer:id,name', 'vendorProfile:id,shop_name']),
            'messages'     => $conversation->messages()->with('sender:id,name,role')->oldest()->get(),
        ]);
    }
}
