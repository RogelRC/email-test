<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Email;
use App\Jobs\SendEmailJob;

class EmailController extends Controller
{
    // Listar emails
    public function index()
    {
        $user = auth()->user();

        $emails = $user->isAdmin()
            ? Email::latest()->get()
            : $user->sentEmails()->latest()->get(); // emails que el usuario envió

        return response()->json($emails, 200);
    }

    // Crear email
    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'recipient_id' => 'required|exists:users,id', // ahora es ID
            'body' => 'required|string',
        ]);

        // Crear email con remitente y destinatario
        $email = Email::create([
            'subject' => $request->subject,
            'body' => $request->body,
            'user_id' => auth()->id(),
            'recipient_id' => $request->recipient_id,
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
