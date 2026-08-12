<?php

return [
    'stateful' => explode(',', env(
        'SANCTUM_STATEFUL_DOMAINS',
        'localhost,localhost:3000,127.0.0.1,127.0.0.1:8000,::1'
    )),

    'guard' => ['web'],

    // null = tokens never expire; set a number of minutes if you want auto-expiry
    'expiration' => null,

    // This API is consumed via Bearer tokens (createToken), not Sanctum's
    // SPA cookie mode, so no custom csrf/cookie middleware overrides needed.
    'middleware' => [],
];
