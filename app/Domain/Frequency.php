<?php

namespace App\Domain;

use InvalidArgumentException;

/**
 * Cuándo toca un hábito: unos días de la semana, del 1 (lunes) al 7 (domingo), o una vez al mes,
 * cualquier día. Por dentro y en la base es un número con un bit por día, que solo se escribe y se
 * lee aquí; la mensual es la que no tiene días (ADR 0012).
 */
final readonly class Frequency
{
    public const EVERY_DAY = [1, 2, 3, 4, 5, 6, 7];

    private ?int $bits;

    /**
     * @param  ?array<int>  $days  null es mensual: se construye con monthly().
     */
    public function __construct(?array $days)
    {
        if ($days !== null && ($days === [] || array_diff($days, self::EVERY_DAY) !== [])) {
            throw new InvalidArgumentException('A weekly frequency needs days from 1 to 7.');
        }

        $this->bits = $days === null ? null : array_reduce($days, fn (int $bits, int $day) => $bits | self::bit($day), 0);
    }

    public static function monthly(): self
    {
        return new self(null);
    }

    public static function fromBits(?int $bits): self
    {
        return $bits === null
            ? self::monthly()
            : new self(array_filter(self::EVERY_DAY, fn (int $day) => ($bits & self::bit($day)) !== 0));
    }

    public function bits(): ?int
    {
        return $this->bits;
    }

    public function isMonthly(): bool
    {
        return $this->bits === null;
    }

    /**
     * Si se puede hacer ese día de la semana: la mensual, cualquiera.
     *
     * @param  int  $isoWeekday  1 es lunes y 7, domingo.
     */
    public function includes(int $isoWeekday): bool
    {
        return $this->bits === null || ($this->bits & self::bit($isoWeekday)) !== 0;
    }

    /**
     * Los días elegidos; la mensual no tiene.
     *
     * @return list<int>
     */
    public function days(): array
    {
        return $this->isMonthly() ? [] : array_values(array_filter(self::EVERY_DAY, $this->includes(...)));
    }

    /**
     * La frecuencia escrita como texto, para que un formulario recuerde con cuál se cargó.
     */
    public function code(): string
    {
        return $this->isMonthly() ? 'monthly' : implode(',', $this->days());
    }

    public function equals(self $other): bool
    {
        return $this->bits === $other->bits;
    }

    private static function bit(int $day): int
    {
        return 1 << ($day - 1);
    }
}
