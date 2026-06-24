<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Vite Asset URL
    |--------------------------------------------------------------------------
    |
    | This value is used by the Laravel Vite plugin to generate absolute URLs
    | for compiled assets. By deriving it from APP_URL, we ensure that assets
    | are always served over the same scheme (HTTP or HTTPS) as the app itself,
    | preventing mixed-content errors when APP_URL is set to https://.
    |
    */

    'asset_url' => env('ASSET_URL', env('APP_URL')),

];
