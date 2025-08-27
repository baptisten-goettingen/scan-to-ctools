<?php
return [
    'in_dir'      => env('SCAN_IN', '/srv/scans/incoming'),
    'in_dir_reciepts'      => env('SCAN_IN_RECIEPTS', ''),
    'allowed_ext' => array_filter(array_map('trim', explode(',', env('ALLOWED_EXT', '')))),
    'min_stable'  => (int) env('MIN_STABLE_SEC', 3),
];