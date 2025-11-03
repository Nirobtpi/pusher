<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use App\Events\UserLoggedIn;

class BroadcastUserLogin
{
    public function handle(Login $event)
    {
        broadcast(new UserLoggedIn($event->user))->toOthers();
    }
}
