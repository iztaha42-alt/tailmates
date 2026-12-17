<?php

return [
    // Shown in front of vet prices (adoption is always free). Payment happens offline.
    'currency' => env('TAILMATES_CURRENCY', '$'),

    // Shown on the privacy and terms pages. Empty hides the contact lines.
    'contact_email' => env('TAILMATES_CONTACT_EMAIL'),

    // Languages the site speaks. Arabic is written right to left.
    'locales' => ['en' => 'English', 'ar' => 'العربية'],
    'rtl' => ['ar'],

    // "public" stores photos on the local public disk (Sail). "blob" uses Vercel Blob (production).
    'photos' => env('PHOTO_STORAGE', 'public'),
    'blob_token' => env('BLOB_READ_WRITE_TOKEN'),
];
