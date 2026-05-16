<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('event.{eventId}.leaderboard', function ($user, $eventId) {
    return true;
});

Broadcast::channel('event.{eventId}.scoring', function ($user, $eventId) {
    return true;
});
