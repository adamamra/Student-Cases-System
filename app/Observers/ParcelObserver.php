<?php

namespace App\Observers;

use App\Models\Parcel;

class ParcelObserver
{
    /**
     * Handle the Parcel "updated" event.
     */
    public function updated(Parcel $parcel): void
    {
        // لا نحذف القضايا - نحتفظ بها مع حالة "delivered"
        // لتتمكن الدائرة من رؤيتها في قائمة الطلبات المنجزة
    }
}
