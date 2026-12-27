<?php

namespace Database\Seeders;

use App\Domain\Frequency;
use App\Models\Completion;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * La cuenta de demostración y la de medida del rendimiento. Solo en local; una cuenta que ya
 * existe no se toca.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->isLocal()) {
            throw new RuntimeException('The demo data is only for the local environment.');
        }

        // Las dos se comprueban antes de crear nada.
        $demoPassword = $this->password('demo.password', 'DEMO_PASSWORD');
        $perfPassword = $this->password('demo.perf_password', 'PERF_PASSWORD');

        $daily = Frequency::EVERY_DAY;
        $this->account('demo@example.com', $demoPassword, months: 6, habits: [
            // [nombre, días, porcentaje de cumplimiento, días seguidos hasta ayer]
            ['Read 20 pages', $daily, 85, 12],
            ['Morning walk', $daily, 75, 4],
            ['Gym', [1, 3, 5], 80, 0],
            ['Meditate', $daily, 60, 0],
            ['Plan the week', [7], 90, 0],
        ]);

        $this->account('perf@example.com', $perfPassword, months: 36, habits: array_map(
            fn (int $number) => [sprintf('Habit %02d', $number), $daily, 85, 0],
            range(1, 20),
        ));
    }

    private function password(string $key, string $variable): string
    {
        $password = config($key);
        if (! is_string($password) || $password === '') {
            throw new RuntimeException("Set $variable in .env before seeding.");
        }

        return $password;
    }

    /**
     * @param  list<array{string, list<int>, int, int}>  $habits
     */
    private function account(string $email, string $password, int $months, array $habits): void
    {
        if (User::where('email', $email)->exists()) {
            $this->command->info("$email already exists: left as it is.");

            return;
        }

        DB::transaction(function () use ($email, $password, $months, $habits) {
            $user = User::forceCreate([
                'email' => $email,
                'password' => $password,
                'timezone' => 'Europe/Madrid',
                'email_verified_at' => now(),
            ]);
            $today = CarbonImmutable::parse($user->today(), 'UTC');
            $start = $today->subMonthsNoOverflow($months)->toDateString();
            $yesterday = $today->subDay()->toDateString();
            $completions = [];

            foreach ($habits as [$name, $days, $rate, $run]) {
                $habit = $user->addHabit($name, new Frequency($days), $start);

                // Hasta ayer: hoy queda por marcar.
                foreach ($habit->timeline()->dueDates($yesterday) as $date) {
                    $ago = (int) CarbonImmutable::parse($date, 'UTC')->diffInDays($today);
                    // Un reparto fijo, no aleatorio: los mismos datos cada vez.
                    if ($ago <= $run || crc32("$name $ago") % 100 < $rate) {
                        $completions[] = ['habit_id' => $habit->id, 'date' => $date];
                    }
                }
            }

            foreach (array_chunk($completions, 1000) as $chunk) {
                Completion::insert($chunk);
            }
        });

        $this->command->info("$email created.");
    }
}
