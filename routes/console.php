<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('mkonekt:hello', function () {
    $this->comment('M-Konekt backend is ready.');
})->purpose('Show M-Konekt backend status');
