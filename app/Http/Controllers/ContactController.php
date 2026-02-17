<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'message' => 'required',
        ]);

        try {
            Mail::html("
                <p><strong>Nombre:</strong> {$request->name}</p>
                <p><strong>Email:</strong> {$request->email}</p>
                <p><strong>Teléfono:</strong> {$request->phone}</p>
                <p><strong>Asunto:</strong> {$request->subject}</p>
                <p><strong>Mensaje:</strong> {$request->message}</p>
            ", function($message) use ($request) {
                $message->to('atencion.clientes@worldwidegames.com.mx')
                        ->subject('Formulario de Contacto worldwidegames.com.mx');
            });

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
