<?php

return [
    // PIN for the hidden /no-ssh guide. Empty = the page answers 404.
    'pin' => (string) env('ASPRAK_PIN', ''),

    // Guide views (guide.blade.php, script.blade.php) live outside git. Missing folder = the page answers 404.
    'guide_path' => env('ASPRAK_GUIDE_PATH', storage_path('app/no-ssh')),

    // How long one unlock lasts (one lab session).
    'unlock_minutes' => 240,
];
