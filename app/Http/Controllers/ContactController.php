<?php

namespace App\Http\Controllers;

use App\Enums\ContactReason;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ContactController extends Controller
{
    /** Envíos guardados que se permiten por IP en cada ventana. */
    private const MAX_ENVIOS = 3;

    /** Duración de la ventana del límite, en segundos (10 minutos). */
    private const VENTANA = 600;

    /**
     * Guarda un mensaje del formulario de contacto. El token CSRF lo comprueba
     * el middleware web de Laravel antes de llegar aquí.
     */
    public function store(Request $request): RedirectResponse
    {
        // Honeypot: una persona no ve el campo "website". Si llega relleno es un bot:
        // se responde como si todo fuera bien, pero no se guarda nada.
        if (filled($request->input('website'))) {
            return $this->enviado();
        }

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'reason' => ['required', Rule::enum(ContactReason::class)],
            'company' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:20', 'max:3000'],
            'privacy' => ['accepted'],
        ], [
            'required' => 'Este campo es obligatorio.',
            'string' => 'Este campo no es válido.',
            'email' => 'Escribe un email válido para poder responderte.',
            'max' => 'Como máximo :max caracteres.',
            'message.min' => 'Cuéntame un poco más: al menos :min caracteres.',
            'reason.enum' => 'Elige uno de los motivos de la lista.',
            'privacy.accepted' => 'Necesito que aceptes la política de privacidad para guardar tu mensaje.',
        ]);

        if ($validator->fails()) {
            return $this->volverAlFormulario()->withErrors($validator)->withInput();
        }

        // Límite de envíos por IP. La IP solo vive en la caché del limitador, no en la BD.
        $clave = 'contacto:'.$request->ip();

        if (RateLimiter::tooManyAttempts($clave, self::MAX_ENVIOS)) {
            $minutos = (int) ceil(RateLimiter::availableIn($clave) / 60);

            return $this->volverAlFormulario()
                ->withErrors(['contacto' => "Has enviado varios mensajes seguidos. Prueba de nuevo en {$minutos} min."])
                ->withInput();
        }

        RateLimiter::hit($clave, self::VENTANA);

        $datos = $validator->validated();

        ContactMessage::create([
            'name' => $datos['name'],
            'email' => $datos['email'],
            'reason' => $datos['reason'],
            'company' => $datos['company'] ?? null,
            'message' => $datos['message'],
            'consented_at' => now(),
        ]);

        return $this->enviado();
    }

    private function enviado(): RedirectResponse
    {
        return $this->volverAlFormulario()->with('contacto_enviado', true);
    }

    private function volverAlFormulario(): RedirectResponse
    {
        return redirect()->to(route('home').'#contacto');
    }
}
