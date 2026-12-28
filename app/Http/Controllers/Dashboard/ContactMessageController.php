<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\ContactMessageStatusRequest;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    private const STATUSES = [
        ContactMessage::STATUS_NEW => 'New',
        ContactMessage::STATUS_READ => 'Read',
        ContactMessage::STATUS_IN_PROGRESS => 'In Progress',
        ContactMessage::STATUS_REPLIED => 'Replied',
        ContactMessage::STATUS_ARCHIVED => 'Archived',
    ];

    public function index(Request $request): View
    {
        $status = $request->query('status');

        abort_unless(
            $status === null ||
            $status === '' ||
            (is_string($status) && isset(self::STATUSES[$status])),
            422
        );

        // Calculate statistics across all messages.
        $counts = ContactMessage::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $stats = [
            'total' => (int) $counts->sum(),
            'new' => (int) $counts->get(
                ContactMessage::STATUS_NEW, 0
            ),
            'read' => (int) $counts->get(
                ContactMessage::STATUS_READ, 0
            ),
            'in_progress' => (int) $counts->get(
                ContactMessage::STATUS_IN_PROGRESS, 0
            ),
            'replied' => (int) $counts->get(
                ContactMessage::STATUS_REPLIED, 0
            ),
            'archived' => (int) $counts->get(
                ContactMessage::STATUS_ARCHIVED, 0
            ),
        ];

        // Retrieve messages according to the selected status.
        $messages = ContactMessage::query()
            ->when($status, function ($query, $status) {
                $query->byStatus($status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $statuses = self::STATUSES;

        return view('dashboard.messages.index', compact(
            'messages',
            'statuses',
            'status',
            'stats'
        ));
    }

    public function show(ContactMessage $message): View
    {
        $statuses = self::STATUSES;

        return view('dashboard.messages.show', compact(
            'message',
            'statuses'
        ));
    }

    public function update(
        ContactMessageStatusRequest $request,
        ContactMessage $message
    ): RedirectResponse {
        $message->update($request->validated());

        return redirect()
            ->route('dashboard.messages.show', $message)
            ->with('success', __('Message status updated successfully.'));
    }

    public function destroy(
        ContactMessage $message
    ): RedirectResponse {
        $message->delete();

        return redirect()
            ->route('dashboard.messages.index')
            ->with('success', __('Message deleted successfully.'));
    }
}
