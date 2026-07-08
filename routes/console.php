<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('demo:about', function (): void {
    $this->info('Batch Quantity Adjustments API demo');
})->purpose('Show demo application information');
