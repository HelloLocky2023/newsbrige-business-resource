<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Request $request): View
    {
        $q = ContactMessage::query();
        if ($request->filled('q')) {
            $term = '%'.$request->q.'%';
            $q->where(fn ($s) => $s->where('name', 'like', $term)->orWhere('email', 'like', $term)
                ->orWhere('subject', 'like', $term)->orWhere('message', 'like', $term));
        }
        if ($request->filled('status')) { $q->where('status', $request->status); }
        $items = $q->orderByDesc('id')->paginate(15)->withQueryString();
        $counts = [
            'UNREAD' => ContactMessage::where('status', 'UNREAD')->count(),
            'READ' => ContactMessage::where('status', 'READ')->count(),
            'REPLIED' => ContactMessage::where('status', 'REPLIED')->count(),
            'CLOSED' => ContactMessage::where('status', 'CLOSED')->count(),
        ];
        return view('admin.messages.index', compact('items', 'counts'));
    }

    public function show(ContactMessage $message): View
    {
        if ($message->status === 'UNREAD') { $message->update(['status' => 'READ']); }
        return view('admin.messages.show', compact('message'));
    }

    public function status(Request $request, ContactMessage $message): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', 'in:UNREAD,READ,REPLIED,CLOSED']]);
        $message->update(['status' => $data['status']]);
        return back()->with('success', 'Status updated.');
    }

    public function destroy(ContactMessage $message): RedirectResponse
    {
        $message->delete();
        return redirect()->route('admin.messages.index')->with('success', 'Message deleted.');
    }
}
