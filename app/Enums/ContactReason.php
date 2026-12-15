<?php

namespace App\Enums;

/**
 * Motivo del mensaje de contacto. Se guarda el valor (columna reason)
 * y en la vista se muestra la etiqueta.
 */
enum ContactReason: string
{
    case Empleo = 'empleo';
    case Freelance = 'freelance';
    case OpenSource = 'open_source';
    case Colaboracion = 'colaboracion';
    case Otro = 'otro';

    public function label(): string
    {
        return match ($this) {
            self::Empleo => 'Oferta de trabajo',
            self::Freelance => 'Proyecto o encargo freelance',
            self::OpenSource => 'Colaborar en un proyecto open-source',
            self::Colaboracion => 'Otra colaboración o charla técnica',
            self::Otro => 'Otro',
        };
    }
}
