<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
	protected function schedule(Schedule $schedule): void
	{
        $schedule->job(new \App\Jobs\TestJob)->everyFiveMinutes();
		// $schedule->call(function () {
		// 	\App\Jobs\TestPingJob::dispatch();
		// })->everyFiveMinutes()->name('test-ping-job');
	}

	protected function commands(): void
	{
		$this->load(__DIR__.'/Commands');
		require base_path('routes/console.php');
	}
}


