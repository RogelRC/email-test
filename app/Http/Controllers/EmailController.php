<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Email;
use App\Models\User;
use App\Jobs\SendEmailJob;

class EmailController extends Controller
{
    // Listar emails
    public function index()
    {
        $user = auth()->user();

        $emails = $user->isAdmin()
            ? Email::latest()->get()
            : $user->receivedEmails()->latest()->get(); // emails que el usuario recibió

        return response()->json($emails, 200);
    }

    // Crear email
    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'recipient_email' => 'required|email|exists:users,email',
            'body' => 'required|string',
        ]);

        // Buscar el usuario por email
        $recipient = User::where('email', $request->recipient_email)->firstOrFail();

        // Crear email con remitente y destinatario
        $email = Email::create([
            'subject' => $request->subject,
            'body' => $request->body,
            'user_id' => auth()->id(),
            'recipient_id' => $recipient->id,
            'status' => 'pending'
        ]);

        // Enviar a la cola
        SendEmailJob::dispatch($email);

        return response()->json([
            'message' => 'Email agregado a la cola de envío',
            'email' => $email
        ], 201);
    }

    // Bandeja de entrada
    public function inbox()
    {
        $user = auth()->user();
        $emails = $user->receivedEmails()->latest()->get();

        return response()->json($emails, 200);
    }
}
