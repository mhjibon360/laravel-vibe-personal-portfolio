<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Mail\UserMessageReplyMail;
use App\Models\UserMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class UserMessageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $userMessages = UserMessage::query()
            ->latest()
            ->paginate(10);

        return view('backend.pages.user-message.index', compact('userMessages'));
    }

    /**
     * Display the specified resource.
     */
    public function show(UserMessage $userMessage): View
    {
        if (! $userMessage->status) {
            $userMessage->update(['status' => true]);
        }

        return view('backend.pages.user-message.show', compact('userMessage'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(UserMessage $userMessage): RedirectResponse
    {
        $userMessage->delete();

        return redirect()->route('user-messages.index')->with('toastr', [
            'type' => 'warning',
            'title' => 'Warning',
            'message' => 'Message deleted successfully.',
        ]);
    }

    /**
     * Reply to a user message via email.
     */
    public function reply(Request $request, UserMessage $userMessage): RedirectResponse
    {
        $validated = $request->validate([
            'reply_subject' => ['required', 'string', 'max:255'],
            'reply_message' => ['required', 'string'],
        ]);

        Mail::to($userMessage->email)->send(new UserMessageReplyMail(
            $validated['reply_subject'],
            $validated['reply_message'],
            $userMessage
        ));

        return redirect()->back()->with('toastr', [
            'type' => 'success',
            'title' => 'Success',
            'message' => 'Reply sent successfully.',
        ]);
    }

    /**
     * Bulk delete selected messages.
     */
    public function bulkDestroy(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->idsValidationRules());

        UserMessage::whereIn('id', $validated['ids'])->delete();

        return redirect()->route('user-messages.index')->with('toastr', [
            'type' => 'warning',
            'title' => 'Warning',
            'message' => 'Selected messages deleted successfully.',
        ]);
    }

    /**
     * Mark selected messages as read.
     */
    public function bulkMarkRead(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->idsValidationRules());

        UserMessage::whereIn('id', $validated['ids'])->update(['status' => true]);

        return redirect()->route('user-messages.index')->with('toastr', [
            'type' => 'info',
            'title' => 'Info',
            'message' => 'Selected messages marked as read.',
        ]);
    }

    /**
     * @return array{ids: array<int, string>, 'ids.*': array<int, string>}
     */
    private function idsValidationRules(): array
    {
        return [
            'ids' => ['required', 'array'],
            'ids.*' => ['integer', 'exists:user_messages,id'],
        ];
    }
}
