@extends('layouts.admin')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    <h2 class="text-xl font-bold">Balas Feedback</h2>

    <div class="bg-white p-4 rounded-xl border">
        <p class="text-sm text-gray-500">Pesan pelanggan:</p>
        <p class="font-medium">{{ $feedback->message }}</p>
    </div>

    <form action="{{ route('admin.feedback.reply.store', $feedback->id) }}" method="POST">
        @csrf

        <textarea name="reply" rows="4"
            class="w-full border rounded-xl p-3"
            placeholder="Tulis balasan..."></textarea>

        <button class="mt-3 bg-green-600 text-white px-4 py-2 rounded-xl">
            Kirim Balasan
        </button>
    </form>

</div>
@endsection