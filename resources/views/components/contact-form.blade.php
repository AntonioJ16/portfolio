@php
    use App\Enums\ContactReason;

    $campo = 'mt-1.5 block w-full rounded-lg border border-line bg-surface px-3 py-2.5 text-ink placeholder:text-muted/70 transition focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/30 aria-invalid:border-pink';
    $etiqueta = 'block text-sm font-medium';
    $error = 'mt-1.5 text-sm font-medium text-pink';
@endphp

@if (session('contacto_enviado'))
    <p role="status" class="mt-6 flex items-start gap-3 rounded-xl border border-teal/40 bg-teal/10 p-4 font-medium">
        <i class="fa-solid fa-circle-check mt-1 text-teal" aria-hidden="true"></i>
        ¡Gracias! He recibido tu mensaje y te responderé al email que me has dejado.
    </p>
@endif

@error('contacto')
    <p role="alert" class="mt-6 rounded-xl border border-pink/40 bg-pink/10 p-4 font-medium">{{ $message }}</p>
@enderror

<form method="POST" action="{{ route('contacto.store') }}" class="mt-6 space-y-5" novalidate>
    @csrf

    {{-- Honeypot: oculto para personas y lectores de pantalla. Si un bot lo rellena, no se guarda nada. --}}
    <div class="absolute -left-[9999px] h-px w-px overflow-hidden" aria-hidden="true">
        <label for="website">No rellenes este campo</label>
        <input type="text" id="website" name="website" value="" tabindex="-1" autocomplete="off">
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="name" class="{{ $etiqueta }}">Nombre</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required maxlength="100" autocomplete="name"
                class="{{ $campo }}" @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
            @error('name')<p id="name-error" class="{{ $error }}">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="email" class="{{ $etiqueta }}">Email <span class="font-normal text-muted">(para responderte)</span></label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required maxlength="255" autocomplete="email"
                class="{{ $campo }}" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            @error('email')<p id="email-error" class="{{ $error }}">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="reason" class="{{ $etiqueta }}">Motivo</label>
            <select id="reason" name="reason" required
                class="{{ $campo }}" @error('reason') aria-invalid="true" aria-describedby="reason-error" @enderror>
                <option value="" disabled @selected(! old('reason'))>Elige un motivo</option>
                @foreach (ContactReason::cases() as $motivo)
                    <option value="{{ $motivo->value }}" @selected(old('reason') === $motivo->value)>{{ $motivo->label() }}</option>
                @endforeach
            </select>
            @error('reason')<p id="reason-error" class="{{ $error }}">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="company" class="{{ $etiqueta }}">Empresa <span class="font-normal text-muted">(opcional)</span></label>
            <input type="text" id="company" name="company" value="{{ old('company') }}" maxlength="150" autocomplete="organization"
                class="{{ $campo }}" @error('company') aria-invalid="true" aria-describedby="company-error" @enderror>
            @error('company')<p id="company-error" class="{{ $error }}">{{ $message }}</p>@enderror
        </div>
    </div>

    <div>
        <label for="message" class="{{ $etiqueta }}">Mensaje</label>
        <textarea id="message" name="message" rows="5" required minlength="20" maxlength="3000"
            class="{{ $campo }}" @error('message') aria-invalid="true" aria-describedby="message-error" @enderror>{{ old('message') }}</textarea>
        @error('message')<p id="message-error" class="{{ $error }}">{{ $message }}</p>@enderror
    </div>

    <div>
        <div class="flex items-start gap-3">
            <input type="checkbox" id="privacy" name="privacy" value="1" required @checked(old('privacy'))
                class="mt-1 h-4 w-4 shrink-0 accent-accent" @error('privacy') aria-invalid="true" aria-describedby="privacy-error" @enderror>
            <label for="privacy" class="text-sm text-muted">
                He leído la <a href="{{ route('privacidad') }}" class="font-medium text-accent underline-offset-2 hover:underline">política de privacidad</a>
                y acepto que se guarden mis datos para responderme.
            </label>
        </div>
        @error('privacy')<p id="privacy-error" class="{{ $error }}">{{ $message }}</p>@enderror
    </div>

    <button type="submit"
        class="inline-flex items-center gap-2 rounded-lg bg-linear-to-r from-accent to-violet px-6 py-3 font-medium text-on-accent shadow-lg shadow-accent/30 transition hover:-translate-y-0.5 hover:opacity-90">
        <i class="fa-solid fa-paper-plane" aria-hidden="true"></i> Enviar mensaje
    </button>
</form>
