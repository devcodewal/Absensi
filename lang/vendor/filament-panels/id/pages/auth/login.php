<?php

return [
    'title' => 'Masuk',
    'heading' => 'Masuk ke akun Anda',
    'actions' => [
        'register' => [
            'before' => 'atau',
            'label' => 'daftar akun baru',
        ],
        'request_password_reset' => [
            'label' => 'Lupa password?',
        ],
    ],
    'form' => [
        'email' => [
            'label' => 'Email',
        ],
        'password' => [
            'label' => 'Password',
        ],
        'remember' => [
            'label' => 'Ingat saya',
        ],
        'actions' => [
            'authenticate' => [
                'label' => 'Masuk',
            ],
        ],
    ],
    'messages' => [
        'failed' => 'Email atau password salah.',
    ],
    'notifications' => [
        'throttled' => [
            'title' => 'Terlalu banyak percobaan',
            'body' => 'Silakan coba lagi dalam :seconds detik.',
        ],
    ],
];
