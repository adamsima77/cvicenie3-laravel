<?php

namespace App\Services;

class TimeService
{
    public function getTime()
    {
        $time = date('Y-m-d H:i:s');
        return ['current_time' => $time];
    }
}
