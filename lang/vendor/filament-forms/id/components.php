<?php

return [
    'components' => [
        'actions' => [
            'file_upload' => [
                'editor' => [
                    'actions' => [
                        'cancel' => [
                            'label' => 'Batal',
                        ],
                        'done' => [
                            'label' => 'Selesai',
                        ],
                        'drag_crop' => [
                            'label' => 'Mode potong',
                        ],
                        'drag_move' => [
                            'label' => 'Mode geser',
                        ],
                        'flip_horizontal' => [
                            'label' => 'Balik horizontal',
                        ],
                        'flip_vertical' => [
                            'label' => 'Balik vertikal',
                        ],
                        'move_down' => [
                            'label' => 'Geser ke bawah',
                        ],
                        'move_left' => [
                            'label' => 'Geser ke kiri',
                        ],
                        'move_right' => [
                            'label' => 'Geser ke kanan',
                        ],
                        'move_up' => [
                            'label' => 'Geser ke atas',
                        ],
                        'rotate_left' => [
                            'label' => 'Putar ke kiri',
                        ],
                        'rotate_right' => [
                            'label' => 'Putar ke kanan',
                        ],
                        'set_aspect_ratio' => [
                            'label' => 'Atur rasio aspek ke :ratio',
                        ],
                        'zoom_100' => [
                            'label' => 'Zoom 100%',
                        ],
                        'zoom_in' => [
                            'label' => 'Perbesar',
                        ],
                        'zoom_out' => [
                            'label' => 'Perkecil',
                        ],
                    ],
                ],
            ],
        ],
        'builder' => [
            'actions' => [
                'add' => [
                    'label' => 'Tambah ke :label',
                ],
                'add_between' => [
                    'label' => 'Sisipkan di antara',
                ],
                'clone' => [
                    'label' => 'Duplikat',
                ],
                'collapse' => [
                    'label' => 'Ciutkan',
                ],
                'collapse_all' => [
                    'label' => 'Ciutkan semua',
                ],
                'delete' => [
                    'label' => 'Hapus',
                ],
                'expand' => [
                    'label' => 'Perluas',
                ],
                'expand_all' => [
                    'label' => 'Perluas semua',
                ],
                'move_down' => [
                    'label' => 'Pindah ke bawah',
                ],
                'move_up' => [
                    'label' => 'Pindah ke atas',
                ],
                'reorder' => [
                    'label' => 'Pindahkan',
                ],
            ],
        ],
        'checkbox_list' => [
            'actions' => [
                'deselect_all' => [
                    'label' => 'Batalkan semua pilihan',
                ],
                'select_all' => [
                    'label' => 'Pilih semua',
                ],
            ],
        ],
        'file_upload' => [
            'filepond' => [
                'label_idle' => 'Seret & lepas file Anda atau <span class="filepond--label-action">Jelajahi</span>',
            ],
        ],
        'key_value' => [
            'actions' => [
                'add' => [
                    'label' => 'Tambah baris',
                ],
                'delete' => [
                    'label' => 'Hapus baris',
                ],
                'reorder' => [
                    'label' => 'Urutkan ulang baris',
                ],
            ],
            'fields' => [
                'key' => [
                    'label' => 'Kunci',
                ],
                'value' => [
                    'label' => 'Nilai',
                ],
            ],
        ],
        'markdown_editor' => [
            'toolbar_buttons' => [
                'attach_files' => 'Lampirkan file',
                'blockquote' => 'Kutipan',
                'bold' => 'Tebal',
                'bullet_list' => 'Daftar poin',
                'code_block' => 'Blok kode',
                'heading' => 'Judul',
                'italic' => 'Miring',
                'link' => 'Tautan',
                'ordered_list' => 'Daftar nomor',
                'preview' => 'Pratinjau',
                'strike' => 'Coret',
                'table' => 'Tabel',
                'undo' => 'Urungkan',
                'redo' => 'Ulangi',
                'write' => 'Tulis',
            ],
        ],
        'repeater' => [
            'actions' => [
                'add' => [
                    'label' => 'Tambah ke :label',
                ],
                'add_between' => [
                    'label' => 'Sisipkan di antara',
                ],
                'clone' => [
                    'label' => 'Duplikat',
                ],
                'collapse' => [
                    'label' => 'Ciutkan',
                ],
                'collapse_all' => [
                    'label' => 'Ciutkan semua',
                ],
                'delete' => [
                    'label' => 'Hapus',
                ],
                'expand' => [
                    'label' => 'Perluas',
                ],
                'expand_all' => [
                    'label' => 'Perluas semua',
                ],
                'move_down' => [
                    'label' => 'Pindah ke bawah',
                ],
                'move_up' => [
                    'label' => 'Pindah ke atas',
                ],
                'reorder' => [
                    'label' => 'Pindahkan',
                ],
            ],
        ],
        'rich_editor' => [
            'toolbar_buttons' => [
                'attach_files' => 'Lampirkan file',
                'blockquote' => 'Kutipan',
                'bold' => 'Tebal',
                'bullet_list' => 'Daftar poin',
                'code_block' => 'Blok kode',
                'h1' => 'Judul 1',
                'h2' => 'Judul 2',
                'h3' => 'Judul 3',
                'italic' => 'Miring',
                'link' => 'Tautan',
                'ordered_list' => 'Daftar nomor',
                'redo' => 'Ulangi',
                'strike' => 'Coret',
                'underline' => 'Garis bawah',
                'undo' => 'Urungkan',
            ],
        ],
        'select' => [
            'actions' => [
                'create_option' => [
                    'label' => 'Buat',
                    'modal' => [
                        'heading' => 'Buat',
                        'actions' => [
                            'create' => [
                                'label' => 'Buat',
                            ],
                            'create_another' => [
                                'label' => 'Buat & buat lainnya',
                            ],
                        ],
                    ],
                ],
                'edit_option' => [
                    'label' => 'Edit',
                    'modal' => [
                        'heading' => 'Edit',
                        'actions' => [
                            'save' => [
                                'label' => 'Simpan',
                            ],
                        ],
                    ],
                ],
            ],
            'boolean' => [
                'true' => 'Ya',
                'false' => 'Tidak',
            ],
            'loading_message' => 'Memuat...',
            'max_items_message' => 'Hanya :count yang dapat dipilih.',
            'no_search_results_message' => 'Tidak ada pilihan yang cocok dengan pencarian Anda.',
            'placeholder' => 'Pilih salah satu',
            'searching_message' => 'Mencari...',
            'search_prompt' => 'Mulai mengetik untuk mencari...',
        ],
        'tags_input' => [
            'placeholder' => 'Tag baru',
        ],
        'wizard' => [
            'actions' => [
                'next_step' => [
                    'label' => 'Selanjutnya',
                ],
                'previous_step' => [
                    'label' => 'Sebelumnya',
                ],
            ],
        ],
    ],
];
