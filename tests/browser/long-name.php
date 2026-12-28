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
    'daily' => collect([[
        'habit' => $habit, 'done' => false, 'locked' => false, 'date' => '2026-01-01',
        'frequency' => new Frequency(Frequency::EVERY_DAY), 'streaks' => new Streaks(1234, 1234),
    ]]),
    'monthly' => collect(),
    'hasHabits' => true,
    'today' => '2026-01-01',
    'timezone' => 'Europe/Madrid',
])->render();

// Cada hoja en su sitio, porque la página se abre como un fichero suelto.
echo preg_replace_callback(
    '#<link rel="stylesheet" href="/(css/[a-z]+\.css)">#',
    fn (array $link) => '<style>'.file_get_contents(public_path($link[1])).'</style>',
    $html,
);
