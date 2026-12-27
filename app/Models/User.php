<?php

namespace App\Models;

use App\Domain\Frequency;
use Database\Factories\UserFactory;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

#[Fillable(['email', 'password', 'timezone'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * @return HasMany<Habit, $this>
     */
    public function habits(): HasMany
    {
        return $this->hasMany(Habit::class);
    }

    /**
     * El único sitio donde se calcula "hoy": en la zona horaria de la cuenta, sin hora.
     */
    public function today(): string
    {
        return now($this->timezone)->toDateString();
    }

    /**
     * Un hábito nuevo toca todos los días desde hoy; los datos de ejemplo eligen otra cosa.
     */
    public function addHabit(string $name, Frequency $frequency = new Frequency(Frequency::EVERY_DAY), ?string $from = null): Habit
    {
        return DB::transaction(function () use ($name, $frequency, $from) {
            $habit = $this->habits()->create(['name' => $name]);
            $habit->frequencies()->create(['effective_from' => $from ?? $this->today(), 'weekdays' => $frequency->bits()]);

            return $habit;
        });
    }

    /**
     * Con el servidor de correo caído, la cuenta ya existe: en lugar de un error 500,
     * la pantalla de verificación avisa hasta que un correo salga.
     */
    public function sendEmailVerificationNotification(): void
    {
        try {
            $this->notify(new VerifyEmail);
            session()->forget('verification-email-failed');
        } catch (TransportExceptionInterface $e) {
            report($e);
            session()->put('verification-email-failed', true);
        }
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
