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
            : $user->emails()->latest()->get();

        return response()->json($emails, 200);
    }

    // Crear email
    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'recipient' => 'required|string|max:255', // interno
            'body' => 'required|string',
        ]);

        $email = auth()->user()->emails()->create($request->only('subject', 'recipient', 'body'));

        // Enviar a la cola
        SendEmailJob::dispatch($email);

        return response()->json([
            'message' => 'Email agregado a la cola de envío',
            'email' => $email
        ], 201);
    }
}
