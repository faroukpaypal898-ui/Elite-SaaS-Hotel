<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// Secure Channel Authorization for Multi-Tenancy
Broadcast::channel('hotel.{hotelId}.*', function ($user, $hotelId) {
    // Only allow users belonging to the specific hotel
    return $user->hotel_id === (int) $hotelId;
});
