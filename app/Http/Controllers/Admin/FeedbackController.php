<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function index()
    {
        $feedbacks = Feedback::with('user')
            ->latest()
            ->get();

        return view('admin.feedback.index', compact('feedbacks'));
    }

    public function markAsRead($id)
    {
        $feedback = Feedback::findOrFail($id);

        $feedback->status = 'dibaca';
        $feedback->save();

        return redirect()->back()->with('success', 'Feedback ditandai sudah dibaca');
    }

    public function replyForm($id)
    {
        $feedback = Feedback::findOrFail($id);

        return view('admin.feedback.reply', compact('feedback'));
    }

    public function replyStore(Request $request, $id)
    {
        $request->validate([
            'reply' => 'required|string'
        ]);

        $feedback = Feedback::findOrFail($id);

        $feedback->reply = $request->reply;
        $feedback->replied_at = now();
        $feedback->status = 'dibalas'; // ✅ pakai lowercase biar konsisten

        $feedback->save();

        return redirect()->route('admin.feedback.index')
            ->with('success', 'Balasan berhasil dikirim!');
    }

    public function destroy($id)
    {
        $feedback = Feedback::findOrFail($id);
        $feedback->delete();

        return redirect()->back()->with('success', 'Feedback berhasil dihapus');
    }
}