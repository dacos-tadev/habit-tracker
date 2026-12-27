<?php

/**
 * Pinta Today con la plantilla y el CSS reales y un hábito de nombre largo sin espacios.
 * No lee ni escribe en la base de datos. Lo usa long-name.sh.
 */

use App\Domain\Frequency;
use App\Domain\Streaks;
use App\Models\Habit;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\ViewErrorBag;

require __DIR__.'/../../vendor/autoload.php';

$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

view()->share('errors', new ViewErrorBag);

$habit = (new Habit)->forceFill(['id' => 1, 'name' => str_repeat('W', 100)]);

$html = view('today', [
    'cards' => collect([['habit' => $habit, 'done' => false, 'frequency' => new Frequency(Frequency::EVERY_DAY), 'streaks' => new Streaks(1234, 1234)]]),
    'hasHabits' => true,
    'today' => '2026-01-01',
    'timezone' => 'Europe/Madrid',
])->render();

$css = (string) file_get_contents(public_path('css/app.css'));

echo str_replace('<link rel="stylesheet" href="/css/app.css">', "<style>{$css}</style>", $html);
