<?php

return [
    'rolling_queue_days' => (int) env('ILAANJU_ROLLING_QUEUE_DAYS', 30),
    'image_purge_days' => (int) env('ILAANJU_IMAGE_PURGE_DAYS', 30),
    'reservation_lead_days' => (int) env('ILAANJU_RESERVATION_LEAD_DAYS', 5),
    'cancellation_lock_days' => (int) env('ILAANJU_CANCELLATION_LOCK_DAYS', 5),
    'rush_window_days' => (int) env('ILAANJU_RUSH_WINDOW_DAYS', 2),
    'customer_active_retention_hours' => (int) env('ILAANJU_CUSTOMER_RETENTION_HOURS', 24),
    'default_max_orders_per_day' => (int) env('ILAANJU_DEFAULT_MAX_ORDERS_PER_DAY', 5),
    'purged_image_sentinel' => 'purged_to_save_space.jpg',
    'fallback_notification_email' => env('ILAANJU_NOTIFICATION_EMAIL', env('MAIL_FROM_ADDRESS', 'admin@ilaanju.local')),
    'default_contact_number' => env('ILAANJU_CONTACT_NUMBER', '0917-662-5430'),
    'default_pickup_address' => env('ILAANJU_PICKUP_ADDRESS', 'Rizal St., Brgy. Zone V, Sogod, Southern Leyte (Across Metrobank)'),
];
