<?php

namespace Config;

use App\Filters\AuthFilter;
use CodeIgniter\Config\Filters as BaseFilters;
use CodeIgniter\Filters\CSRF;

class Filters extends BaseFilters
{
    public array $aliases = [
        'csrf' => CSRF::class,
        'auth' => AuthFilter::class,
    ];

    public array $globals = [
        'before' => [
            'csrf' => ['except' => ['api/session', 'api/catalog']],
        ],
    ];
}
