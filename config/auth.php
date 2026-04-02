<?php

return [

    'defaults' => [
        'guard'     => 'web',
        'passwords' => 'users',
    ],

    'guards' => [

        'web' => [
            'driver'   => 'session',
            'provider' => 'users',
        ],

        // ── Guard Administrateur ──────────────────
        'admin' => [
            'driver'   => 'session',
            'provider' => 'administrateurs',
        ],

        // ── Guard Employé ─────────────────────────
        'employe' => [
            'driver'   => 'session',
            'provider' => 'employes',
        ],

    ],

    'providers' => [

        'users' => [
            'driver' => 'eloquent',
            'model'  => App\Models\User::class,
        ],

        // ── Provider Administrateur ───────────────
        'administrateurs' => [
            'driver' => 'eloquent',
            'model'  => App\Models\Administrateur::class,
        ],

        // ── Provider Employé ──────────────────────
        'employes' => [
            'driver' => 'eloquent',
            'model'  => App\Models\Employe::class,
        ],

    ],

    'passwords' => [

        'users' => [
            'provider' => 'users',
            'table'    => 'password_reset_tokens',
            'expire'   => 60,
            'throttle' => 60,
        ],

        'administrateurs' => [
            'provider' => 'administrateurs',
            'table'    => 'password_reset_tokens',
            'expire'   => 60,
            'throttle' => 60,
        ],

        'employes' => [
            'provider' => 'employes',
            'table'    => 'password_reset_tokens',
            'expire'   => 60,
            'throttle' => 60,
        ],

    ],

    'password_timeout' => 10800,

];
