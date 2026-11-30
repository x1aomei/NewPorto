<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\ContactMessageReceived;
use App\Models\Message;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use RuntimeException;

class MessageController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => ['nullable', 'string', 'max:150'],
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $recipients = config('mail.contact_recipients', []);
        if ($recipients === []) {
            throw new RuntimeException('CONTACT_RECIPIENTS is not configured.');
        }

        $message = Message::query()->create($validated);
        Mail::to($recipients)->send(new ContactMessageReceived($message));

        return response()->json(['message' => 'Pesan berhasil dikirim.'], 201);
    }
}
