<?php

return [
    'heading' => 'Verifikasi email Anda',
    'actions' => [
        'resend_notification' => [
            'label' => 'Kirim ulang',
        ],
    ],
    'messages' => [
        'notification_not_received' => 'Tidak menerima email?',
        'notification_sent' => 'Kami telah mengirim email ke :email berisi tautan untuk memverifikasi email Anda.',
    ],
    'notifications' => [
        'notification_resent' => [
            'title' => 'Kami telah mengirim ulang email.',
        ],
        'notification_resend_throttled' => [
            'title' => 'Terlalu banyak percobaan pengiriman ulang',
            'body' => 'Silakan coba lagi dalam :seconds detik.',
        ],
    ],
];
