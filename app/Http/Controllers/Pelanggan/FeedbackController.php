<?php

namespace App\Http\Controllers\Pelanggan;

use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

class FeedbackController extends Controller
{
    public function index()
    {
        $feedbacks = \App\Models\Feedback::where('user_id', auth()->id())->latest()->get();

        return view('pelanggan.feedback.index', compact('feedbacks'));
    }

    // FORM USER
    public function create()
    {
        return view('pelanggan.feedback.create');
    }

    // SIMPAN FEEDBACK
    public function store(Request $request)
    {
        $request->validate([
            'message' => 'required',
            'rating' => 'required|integer|min:1|max:5'
        ]);

        Feedback::create([
            'user_id' => Auth::id(),
            'message' => $request->message,
            'rating' => $request->rating,
            'status' => 'unread'
        ]);

        return back()->with('success', 'Feedback berhasil dikirim!');
    }

    public function destroy($id)
    {
        $feedback = Feedback::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $feedback->delete();

        return redirect()->back()->with('success', 'Feedback berhasil dihapus');
    }
}
