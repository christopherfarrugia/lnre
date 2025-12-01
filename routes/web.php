<?php

use Illuminate\Support\Facades\Route;

Route::fallback(function () {
    $code = trim(parse_url(request()->url(), PHP_URL_PATH), '/');

    // Root visit
    if ($code === '') {
        return redirect('https://listingnaples.com', 301);
    }

    // Only allow numeric property IDs
    if (!ctype_digit($code)) {
        abort(404);
    }

    return redirect("https://listingnaples.com/property/{$code}", 301);
});
