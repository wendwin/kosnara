<?php

namespace App\Helpers;

class MenuHelper
{
    public static function getMainNavItems()
    {
        return [
            [
                'icon' => 'dashboard',
                'name' => 'Dashboard',
                'path' => '/dashboard',
            ],
            [
                'icon' => 'management',
                'name' => 'Manajemen',
                'subItems' => [
                    ['icon' => 'tenants', 'name' => 'Penghuni', 'path' => '/tenants'],
                    ['icon' => 'rooms', 'name' => 'Kamar', 'path' => '/rooms'],
                ],
            ],

            [
                'icon' => 'transactions',
                'name' => 'Transaksi',
                'subItems' => [
                    ['icon' => 'rentals', 'name' => 'Sewa', 'path' => '/sewa'],
                    ['icon' => 'bills', 'name' => 'Tagihan', 'path' => '/tagihan'],
                    ['icon' => 'payments', 'name' => 'Pembayaran', 'path' => '/pembayaran'],
                ],
            ],

            [
                'icon' => 'operations',
                'name' => 'Operasional',
                'subItems' => [
                    ['icon' => 'maintenance', 'name' => 'Perawatan', 'path' => '/perawatan'],
                    ['icon' => 'expenses', 'name' => 'Pengeluaran', 'path' => '/pengeluaran'],
                ],
            ],

            [
                'icon' => 'finance',
                'name' => 'Laporan',
                'path' => '/laporan',
            ],
        ];
    }

    public static function getOthersItems()
    {
        return [
            [
                'icon' => 'users',
                'name' => 'Pengguna',
                'path' => '/pengguna',
            ],
            [
                'icon' => 'logs',
                'name' => 'Log',
                'path' => '/logs',
            ],
            [
                'icon' => 'logout',
                'name' => 'Logout',
                'action' => 'logout',
            ],
            // [
            //     'icon' => 'ui-elements',
            //     'name' => 'UI Elements',
            //     'subItems' => [
            //         ['name' => 'Alerts', 'path' => '/alerts', 'pro' => false],
            //         ['name' => 'Avatar', 'path' => '/avatars', 'pro' => false],
            //         ['name' => 'Badge', 'path' => '/badge', 'pro' => false],
            //         ['name' => 'Buttons', 'path' => '/buttons', 'pro' => false],
            //         ['name' => 'Images', 'path' => '/image', 'pro' => false],
            //         ['name' => 'Videos', 'path' => '/videos', 'pro' => false],
            //     ],
            // ],
            // [
            //     'icon' => 'authentication',
            //     'name' => 'Authentication',
            //     'subItems' => [
            //         ['name' => 'Sign In', 'path' => '/signin', 'pro' => false],
            //         ['name' => 'Sign Up', 'path' => '/signup', 'pro' => false],
            //     ],
            // ],
        ];
    }

    public static function getMenuGroups()
    {
        return [
            [
                'title' => 'Menu',
                'items' => self::getMainNavItems(),
            ],
            [
                'title' => 'Others',
                'items' => self::getOthersItems(),
            ],
        ];
    }

    public static function isActive($path)
    {
        return request()->is(ltrim($path, '/'));
    }

    public static function getIconSvg($iconName): string
    {
        $icons = [
            'dashboard' => '<rect x="3" y="3" width="7" height="7" rx="1.5" /><rect x="14" y="3" width="7" height="7" rx="1.5" /><rect x="3" y="14" width="7" height="7" rx="1.5" /><rect x="14" y="14" width="7" height="7" rx="1.5" />',
            'management' => '<rect x="4" y="3" width="16" height="18" rx="2" /><path d="M9 21v-4h6v4M8 7h1m6 0h1M8 11h1m6 0h1" />',
            'transactions' => '<path d="M3 7h18l-4-4M21 17H3l4 4M21 7l-4 4M3 17l4-4" />',
            'operations' => '<path d="M4 7h3m4 0h9M4 17h10m4 0h2" /><rect x="7" y="4" width="4" height="6" rx="1" /><rect x="14" y="14" width="4" height="6" rx="1" />',
            'tenants' => '<circle cx="9" cy="8" r="3" /><path d="M3 21v-3a6 6 0 0 1 12 0v3M16 5a3 3 0 0 1 0 6M18 15a5 5 0 0 1 3 4v2" />',
            'room-types' => '<path d="m12 3 10 5-10 5L2 8Zm-10 9 10 5 10-5M2 16l10 5 10-5" />',
            'rooms' => '<path d="M3 21h18M6 21V4l12-2v19M14 12h.01" /><path d="M18 5h3v16" />',
            'rentals' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Zm0 0v6h6M8 12h8M8 16h5M8 19h3" />',
            'bills' => '<path d="M6 3h12v18l-3-2-3 2-3-2-3 2ZM9 7h6M9 11h6M9 15h3" />',
            'payments' => '<rect x="2" y="5" width="20" height="14" rx="2" /><path d="M2 10h20M6 15h3" />',
            'maintenance' => '<path d="M14 6a5 5 0 0 0-6 6l-5 5a2.8 2.8 0 0 0 4 4l5-5a5 5 0 0 0 6-6l-3 3-4-4 3-3Z" />',
            'expenses' => '<rect x="3" y="4" width="18" height="16" rx="2" /><path d="M3 8h18M8 14h8m-3-3 3 3-3 3" />',
            'income' => '<path d="M3 3v18h18M7 14l5-5 4 4 5-7M17 6h4v4" />',
            'expense-report' => '<path d="M3 3v18h18M7 7l5 5 4-4 5 7M17 15h4v-4" />',
            'arrears' => '<circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" />',
            'finance' => '<path d="M13 3v8h8A8 8 0 0 0 13 3Z" /><path d="M9 4a9 9 0 1 0 11 11H9Z" />',
            'users' => '<circle cx="9" cy="7" r="3" /><path d="M3 20v-2a6 6 0 0 1 9-5" /><circle cx="17" cy="17" r="3" /><path d="M17 12v2m0 6v2m-5-5h2m6 0h2" />',
            'logs' => '<path d="M3 11a9 9 0 1 1 2 7M3 5v6h6M12 7v5l3 2" />',
            'logout' => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M9 12h12m-4-4 4 4-4 4" />',
        ];

        $shapes = $icons[$iconName] ?? '<circle cx="12" cy="12" r="9" />';

        return '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$shapes.'</svg>';
    }
}
