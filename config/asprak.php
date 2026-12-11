<?php

return [
    // PIN for the hidden /no-ssh guide. Empty = the page answers 404.
    'pin' => (string) env('ASPRAK_PIN', ''),

    // How long one unlock lasts (one lab session).
    'unlock_minutes' => 240,
];
