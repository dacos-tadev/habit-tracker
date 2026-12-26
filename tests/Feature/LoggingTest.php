<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class LoggingTest extends TestCase
{
    public function test_the_log_file_stays_writable_for_the_web_server(): void
    {
        // Los tests y artisan corren como root; Apache, como www-data, y escribe en el mismo fichero.
        $path = sys_get_temp_dir().'/habit-tracker-'.bin2hex(random_bytes(4)).'.log';
        config(['logging.channels.single.path' => $path]);

        Log::channel('single')->error('boom');

        $this->assertSame(0666, fileperms($path) & 0777);
        unlink($path);
    }
}
