<?php

namespace App\Http\Controllers;

use App\Services\TimeService;
use Illuminate\Http\Response;

class TimeRfcController extends Controller
{
    public function getTime(TimeService $timeService){
        $time = $timeService->getTime();
        $message = "Aktuálny čas je: " . $time['current_time'];
        return response($message, Response::HTTP_OK);
    }
}
