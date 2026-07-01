<?php

namespace App\Models;
use Illuminate\Support\Facades\Log;

class Logger{
    public function log($level,$message){
        Log::channel('borderaux_log')->$level($message);
    }
}