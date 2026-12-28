<?php

namespace App\Domain;

use InvalidArgumentException;

/**
 * Cuándo toca un hábito. Se construye con sus días, del 1 (lunes) al 7 (domingo). Por dentro y en la
 * base es un número con un bit por día, que solo se escribe y se lee aquí. La mensual, sin días
 * (ADR 0012), llega con el ticket 13.
 */
final readonly class Frequency
{
    public const EVERY_DAY = [1, 2, 3, 4, 5, 6, 7];

    private int $bits;

    /**
     * @param  array<int>  $days
     */
    public function __construct(array $days)
    {
        if ($days === [] || array_diff($days, self::EVERY_DAY) !== []) {
            throw new InvalidArgumentException('A weekly frequency needs days from 1 to 7.');
        }

        $this->bits = array_reduce($days, fn (int $bits, int $day) => $bits | self::bit($day), 0);
    }

    public static function fromBits(int $bits): self
    {
        return new self(array_filter(self::EVERY_DAY, fn (int $day) => ($bits & self::bit($day)) !== 0));
    }

    public function bits(): int
    {
        return $this->bits;
    }

    /**
     * @return list<int>
     */
    public function days(): array
    {
        return array_values(array_filter(self::EVERY_DAY, $this->includes(...)));
    }

    /**
     * La frecuencia escrita como texto, para que un formulario recuerde con cuál se cargó.
     */
    public function code(): string
    {
        return implode(',', $this->days());
    }

    public function equals(self $other): bool
    {
        return $this->bits === $other->bits;
    }

    /**
     * @param  int  $isoWeekday  1 es lunes y 7, domingo.
     */
    public function includes(int $isoWeekday): bool
    {
        return ($this->bits & self::bit($isoWeekday)) !== 0;
    }

    private static function bit(int $day): int
    {
        return 1 << ($day - 1);
    }
}
