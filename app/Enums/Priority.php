<?php

namespace App\Enums;

/**
 * Enum que tipa de forma estricta los niveles de prioridad de un deseo.
 */
enum Priority: string
{
    case High = 'high';
    case Medium = 'medium';
    case Low = 'low';

    /**
     * Devuelve la etiqueta amigable con emojis para el usuario.
     */
    public function label(): string
    {
        return match ($this) {
            self::High => '❤️❤️❤️ ¡Me encanta!',
            self::Medium => '⭐⭐ Mucho',
            self::Low => '⭐ Por si acaso',
        };
    }

    /**
     * Devuelve clases de Tailwind para los badges de prioridad.
     */
    public function badgeClass(): string
    {
        return match ($this) {
            self::High => 'bg-rose-500 text-white',
            self::Medium => 'bg-amber-400 text-amber-950',
            self::Low => 'bg-emerald-500 text-white',
        };
    }
}
