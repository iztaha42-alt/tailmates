<?php

return [
    // Shown in front of adoption fees and vet prices. Payment happens offline.
    'currency' => env('TAILMATES_CURRENCY', '$'),

    // "public" stores photos on the local public disk (Sail). "blob" uses Vercel Blob (production).
    'photos' => env('PHOTO_STORAGE', 'public'),
    'blob_token' => env('BLOB_READ_WRITE_TOKEN'),
];
