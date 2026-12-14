<?php

namespace App\Services;

use App\Models\Notification;

class NotificationService extends BaseService
{
    public function __construct(Notification $notification)
    {
        parent::__construct($notification);
    }

    public function getAll()
    {
        return Notification::with('client')->get();
    }
}