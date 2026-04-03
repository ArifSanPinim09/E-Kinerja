<?php

namespace App\Helpers;

class MenuHelper
{
    public static function getMainNavItems()
    {
        $user = auth()->user();

        if (!$user) {
            return [];
        }

        return match ($user->role) {
            'super_admin' => self::getSuperAdminMenu(),
            'admin_sekolah' => self::getAdminSekolahMenu(),
            'atasan' => self::getAtasanMenu(),
            'guru' => self::getGuruMenu(),
            default => [],
        };
    }

    protected static function getSuperAdminMenu()
    {
        return [
            [
                'icon' => 'dashboard',
                'name' => 'Dashboard',
                'path' => '/super-admin/dashboard',
            ],
            [
                'icon' => 'settings',
                'name' => 'Manajemen',
                'subItems' => [
                    [
                        'icon' => 'building',
                        'name' => 'Yayasan',
                        'path' => '/super-admin/yayasan',
                    ],
                    [
                        'icon' => 'school',
                        'name' => 'Sekolah',
                        'path' => '/super-admin/sekolah',
                    ],
                    [
                        'icon' => 'users',
                        'name' => 'User',
                        'path' => '/super-admin/users',
                    ],
                ]
            ],
            [
                'icon' => 'clipboard',
                'name' => 'Master KPI',
                'path' => '/super-admin/kpi',
            ],
            [
                'icon' => 'chart-bar',
                'name' => 'Laporan Global',
                'path' => '/super-admin/laporan',
            ],
        ];
    }

    protected static function getAdminSekolahMenu()
    {
        return [
            [
                'icon' => 'dashboard',
                'name' => 'Dashboard',
                'path' => '/admin-sekolah/dashboard',
            ],
            [
                'icon' => 'settings',
                'name' => 'Manajemen',
                'subItems' => [
                    [
                        'icon' => 'user-group',
                        'name' => 'Data Guru',
                        'path' => '/admin-sekolah/guru',
                    ],
                    [
                        'icon' => 'users',
                        'name' => 'Data User',
                        'path' => '/admin-sekolah/users',
                    ],
                    [
                        'icon' => 'clipboard-list',
                        'name' => 'Master KPI',
                        'path' => '/admin-sekolah/kpi',
                    ],
                ]
            ],
            [
                'icon' => 'document-check',
                'name' => 'Penilaian',
                'subItems' => [
                    [
                        'icon' => 'calendar',
                        'name' => 'Periode Penilaian',
                        'path' => '/admin-sekolah/periode',
                    ],
                    [
                        'icon' => 'user-plus',
                        'name' => 'Peer Assignment',
                        'path' => '/admin-sekolah/peer-assignment',
                    ],
                    [
                        'icon' => 'eye',
                        'name' => 'Monitoring',
                        'path' => '/admin-sekolah/monitoring',
                    ],
                ]
            ],
            [
                'icon' => 'chart-bar',
                'name' => 'Laporan',
                'path' => '/admin-sekolah/laporan',
            ],
            [
                'icon' => 'activity',
                'name' => 'Activity Log',
                'path' => '/admin-sekolah/activity-log',
            ],
        ];
    }

    protected static function getAtasanMenu()
    {
        return [
            [
                'icon' => 'dashboard',
                'name' => 'Dashboard',
                'path' => '/atasan/dashboard',
            ],
            [
                'icon' => 'document-text',
                'name' => 'Penilaian Guru',
                'path' => '/atasan/penilaian',
            ],
            [
                'icon' => 'check-circle',
                'name' => 'Approval Hasil',
                'path' => '/atasan/approval',
            ],
            [
                'icon' => 'chart-bar',
                'name' => 'Laporan',
                'path' => '/atasan/laporan',
            ],
        ];
    }

    protected static function getGuruMenu()
    {
        return [
            [
                'icon' => 'dashboard',
                'name' => 'Dashboard',
                'path' => '/guru/dashboard',
            ],
            [
                'icon' => 'document-text',
                'name' => 'Penilaian Diri',
                'path' => '/guru/penilaian-diri',
            ],
            [
                'icon' => 'user-group',
                'name' => 'Penilaian Sejawat',
                'path' => '/guru/penilaian-sejawat',
            ],
            [
                'icon' => 'chart-pie',
                'name' => 'Hasil Penilaian',
                'path' => '/guru/hasil-penilaian',
            ],
        ];
    }

    public static function getOthersItems()
    {
        return [
            [
                'icon' => 'user-profile',
                'name' => 'Profil',
                'path' => '/profile',
            ],
        ];
    }

    public static function getMenuGroups()
    {
        return [
            [
                'title' => 'Menu',
                'items' => self::getMainNavItems()
            ],
            [
                'title' => 'Lainnya',
                'items' => self::getOthersItems()
            ]
        ];
    }

    public static function isActive($path)
    {
        return request()->is(ltrim($path, '/'));
    }

    public static function getIconSvg($iconName)
    {
        $icons = [
            'dashboard' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M5.5 3.25C4.25736 3.25 3.25 4.25736 3.25 5.5V8.99998C3.25 10.2426 4.25736 11.25 5.5 11.25H9C10.2426 11.25 11.25 10.2426 11.25 8.99998V5.5C11.25 4.25736 10.2426 3.25 9 3.25H5.5ZM4.75 5.5C4.75 5.08579 5.08579 4.75 5.5 4.75H9C9.41421 4.75 9.75 5.08579 9.75 5.5V8.99998C9.75 9.41419 9.41421 9.74998 9 9.74998H5.5C5.08579 9.74998 4.75 9.41419 4.75 8.99998V5.5ZM5.5 12.75C4.25736 12.75 3.25 13.7574 3.25 15V18.5C3.25 19.7426 4.25736 20.75 5.5 20.75H9C10.2426 20.75 11.25 19.7427 11.25 18.5V15C11.25 13.7574 10.2426 12.75 9 12.75H5.5ZM4.75 15C4.75 14.5858 5.08579 14.25 5.5 14.25H9C9.41421 14.25 9.75 14.5858 9.75 15V18.5C9.75 18.9142 9.41421 19.25 9 19.25H5.5C5.08579 19.25 4.75 18.9142 4.75 18.5V15ZM12.75 5.5C12.75 4.25736 13.7574 3.25 15 3.25H18.5C19.7426 3.25 20.75 4.25736 20.75 5.5V8.99998C20.75 10.2426 19.7426 11.25 18.5 11.25H15C13.7574 11.25 12.75 10.2426 12.75 8.99998V5.5ZM15 4.75C14.5858 4.75 14.25 5.08579 14.25 5.5V8.99998C14.25 9.41419 14.5858 9.74998 15 9.74998H18.5C18.9142 9.74998 19.25 9.41419 19.25 8.99998V5.5C19.25 5.08579 18.9142 4.75 18.5 4.75H15ZM15 12.75C13.7574 12.75 12.75 13.7574 12.75 15V18.5C12.75 19.7426 13.7574 20.75 15 20.75H18.5C19.7426 20.75 20.75 19.7427 20.75 18.5V15C20.75 13.7574 19.7426 12.75 18.5 12.75H15ZM14.25 15C14.25 14.5858 14.5858 14.25 15 14.25H18.5C18.9142 14.25 19.25 14.5858 19.25 15V18.5C19.25 18.9142 18.9142 19.25 18.5 19.25H15C14.5858 19.25 14.25 18.9142 14.25 18.5V15Z" fill="currentColor"></path></svg>',

            'settings' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M12 3.25C9.37665 3.25 7.25 5.37665 7.25 8C7.25 10.6234 9.37665 12.75 12 12.75C14.6234 12.75 16.75 10.6234 16.75 8C16.75 5.37665 14.6234 3.25 12 3.25ZM8.75 8C8.75 6.20507 10.2051 4.75 12 4.75C13.7949 4.75 15.25 6.20507 15.25 8C15.25 9.79493 13.7949 11.25 12 11.25C10.2051 11.25 8.75 9.79493 8.75 8Z" fill="currentColor"/><path fill-rule="evenodd" clip-rule="evenodd" d="M12 13.25C8.54822 13.25 5.75 16.0482 5.75 19.5C5.75 19.9142 6.08579 20.25 6.5 20.25H17.5C17.9142 20.25 18.25 19.9142 18.25 19.5C18.25 16.0482 15.4518 13.25 12 13.25ZM7.27924 18.75C7.61256 16.577 9.56011 14.75 12 14.75C14.4399 14.75 16.3874 16.577 16.7208 18.75H7.27924Z" fill="currentColor"/><path fill-rule="evenodd" clip-rule="evenodd" d="M19.2808 7.5C18.4253 7.5 17.728 8.19731 17.728 9.05279C17.728 9.90827 18.4253 10.6056 19.2808 10.6056C20.1363 10.6056 20.8336 9.90827 20.8336 9.05279C20.8336 8.19731 20.1363 7.5 19.2808 7.5ZM16.228 9.05279C16.228 7.36703 17.595 6 19.2808 6C20.9666 6 22.3336 7.36703 22.3336 9.05279C22.3336 10.7386 20.9666 12.1056 19.2808 12.1056C17.595 12.1056 16.228 10.7386 16.228 9.05279Z" fill="currentColor"/><path fill-rule="evenodd" clip-rule="evenodd" d="M4.7192 7.5C3.86372 7.5 3.16641 8.19731 3.16641 9.05279C3.16641 9.90827 3.86372 10.6056 4.7192 10.6056C5.57468 10.6056 6.27199 9.90827 6.27199 9.05279C6.27199 8.19731 5.57468 7.5 4.7192 7.5ZM1.66641 9.05279C1.66641 7.36703 3.03344 6 4.7192 6C6.40496 6 7.77199 7.36703 7.77199 9.05279C7.77199 10.7386 6.40496 12.1056 4.7192 12.1056C3.03344 12.1056 1.66641 10.7386 1.66641 9.05279Z" fill="currentColor"/></svg>',

            'building' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M12 3.25C10.7574 3.25 9.75 4.25736 9.75 5.5V6.75H5.5C4.25736 6.75 3.25 7.75736 3.25 9V18.5C3.25 19.7426 4.25736 20.75 5.5 20.75H18.5C19.7426 20.75 20.75 19.7426 20.75 18.5V5.5C20.75 4.25736 19.7426 3.25 18.5 3.25H12ZM11.25 6.75V5.5C11.25 5.08579 11.5858 4.75 12 4.75H18.5C18.9142 4.75 19.25 5.08579 19.25 5.5V18.5C19.25 18.9142 18.9142 19.25 18.5 19.25H5.5C5.08579 19.25 4.75 18.9142 4.75 18.5V9C4.75 8.58579 5.08579 8.25 5.5 8.25H11.25V6.75Z" fill="currentColor"/><path d="M8.5 11.5H10.5V13.5H8.5V11.5Z" fill="currentColor"/><path d="M13.5 11.5H15.5V13.5H13.5V11.5Z" fill="currentColor"/><path d="M8.5 15.5H10.5V17.5H8.5V15.5Z" fill="currentColor"/><path d="M13.5 15.5H15.5V17.5H13.5V15.5Z" fill="currentColor"/></svg>',

            'school' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M12 3.25C11.7032 3.25 11.425 3.40095 11.2621 3.65029L3.76209 15.1503C3.57068 15.4434 3.57298 15.8285 3.7682 16.1188C3.96342 16.4091 4.31598 16.5569 4.66689 16.5L7.5 16.062V19.5C7.5 19.9142 7.83579 20.25 8.25 20.25H15.75C16.1642 20.25 16.5 19.9142 16.5 19.5V16.062L19.3331 16.5C19.684 16.5569 20.0366 16.4091 20.2318 16.1188C20.427 15.8285 20.4293 15.4434 20.2379 15.1503L12.7379 3.65029C12.575 3.40095 12.2968 3.25 12 3.25ZM12 5.09582L6.36793 14.1096L8.25 13.8153V11.5C8.25 11.0858 8.58579 10.75 9 10.75H15C15.4142 10.75 15.75 11.0858 15.75 11.5V13.8153L17.6321 14.1096L12 5.09582ZM14.25 15.562V18.75H9.75V15.562L12 15.2188L14.25 15.562Z" fill="currentColor"/></svg>',

            'users' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M8 4.5C6.067 4.5 4.5 6.067 4.5 8C4.5 9.933 6.067 11.5 8 11.5C9.933 11.5 11.5 9.933 11.5 8C11.5 6.067 9.933 4.5 8 4.5ZM3 8C3 5.23858 5.23858 3 8 3C10.7614 3 13 5.23858 13 8C13 10.7614 10.7614 13 8 13C5.23858 13 3 10.7614 3 8Z" fill="currentColor"/><path fill-rule="evenodd" clip-rule="evenodd" d="M14.5 6C14.5 5.44772 14.9477 5 15.5 5C17.9853 5 20 7.01472 20 9.5C20 11.9853 17.9853 14 15.5 14C14.9477 14 14.5 13.5523 14.5 13C14.5 12.4477 14.9477 12 15.5 12C16.8807 12 18 10.8807 18 9.5C18 8.11929 16.8807 7 15.5 7C14.9477 7 14.5 6.55228 14.5 6Z" fill="currentColor"/><path fill-rule="evenodd" clip-rule="evenodd" d="M2 17C2 14.2386 4.23858 12 7 12H9C11.7614 12 14 14.2386 14 17V19C14 19.5523 13.5523 20 13 20C12.4477 20 12 19.5523 12 19V17C12 15.3431 10.6569 14 9 14H7C5.34315 14 4 15.3431 4 17V19C4 19.5523 3.55228 20 3 20C2.44772 20 2 19.5523 2 19V17Z" fill="currentColor"/><path fill-rule="evenodd" clip-rule="evenodd" d="M15.5 16C15.5 15.4477 15.9477 15 16.5 15C18.433 15 20 16.567 20 18.5V19.5C20 20.0523 19.5523 20.5 19 20.5C18.4477 20.5 18 20.0523 18 19.5V18.5C18 17.6716 17.3284 17 16.5 17C15.9477 17 15.5 16.5523 15.5 16Z" fill="currentColor"/></svg>',

            'clipboard' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M9.5 2.5C8.25736 2.5 7.25 3.50736 7.25 4.75H5.5C4.25736 4.75 3.25 5.75736 3.25 7V19C3.25 20.2426 4.25736 21.25 5.5 21.25H18.5C19.7426 21.25 20.75 20.2426 20.75 19V7C20.75 5.75736 19.7426 4.75 18.5 4.75H16.75C16.75 3.50736 15.7426 2.5 14.5 2.5H9.5ZM14.5 4C14.5 4.41421 14.1642 4.75 13.75 4.75H10.25C9.83579 4.75 9.5 4.41421 9.5 4V3.75H9.5C9.5 3.33579 9.83579 3 10.25 3H13.75C14.1642 3 14.5 3.33579 14.5 3.75V4ZM16.75 6.25H18.5C18.9142 6.25 19.25 6.58579 19.25 7V19C19.25 19.4142 18.9142 19.75 18.5 19.75H5.5C5.08579 19.75 4.75 19.4142 4.75 19V7C4.75 6.58579 5.08579 6.25 5.5 6.25H7.25V7.75C7.25 8.16421 7.58579 8.5 8 8.5H16C16.4142 8.5 16.75 8.16421 16.75 7.75V6.25Z" fill="currentColor"/></svg>',

            'chart-bar' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M3.25 3.5C3.66421 3.5 4 3.83579 4 4.25V19.5C4 19.9142 4.33579 20.25 4.75 20.25H20.5C20.9142 20.25 21.25 20.5858 21.25 21C21.25 21.4142 20.9142 21.75 20.5 21.75H4.75C3.50736 21.75 2.5 20.7426 2.5 19.5V4.25C2.5 3.83579 2.83579 3.5 3.25 3.5Z" fill="currentColor"/><path fill-rule="evenodd" clip-rule="evenodd" d="M7.5 8.75C7.5 8.05964 8.05964 7.5 8.75 7.5H10.25C10.9404 7.5 11.5 8.05964 11.5 8.75V18.25C11.5 18.9404 10.9404 19.5 10.25 19.5H8.75C8.05964 19.5 7.5 18.9404 7.5 18.25V8.75Z" fill="currentColor"/><path fill-rule="evenodd" clip-rule="evenodd" d="M12.5 12.25C12.5 11.5596 13.0596 11 13.75 11H15.25C15.9404 11 16.5 11.5596 16.5 12.25V18.25C16.5 18.9404 15.9404 19.5 15.25 19.5H13.75C13.0596 19.5 12.5 18.9404 12.5 18.25V12.25Z" fill="currentColor"/><path fill-rule="evenodd" clip-rule="evenodd" d="M17.5 4.75C17.5 4.05964 18.0596 3.5 18.75 3.5H20.25C20.9404 3.5 21.5 4.05964 21.5 4.75V18.25C21.5 18.9404 20.9404 19.5 20.25 19.5H18.75C18.0596 19.5 17.5 18.9404 17.5 18.25V4.75Z" fill="currentColor"/></svg>',

            'user-group' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M8 4.5C6.067 4.5 4.5 6.067 4.5 8C4.5 9.933 6.067 11.5 8 11.5C9.933 11.5 11.5 9.933 11.5 8C11.5 6.067 9.933 4.5 8 4.5ZM3 8C3 5.23858 5.23858 3 8 3C10.7614 3 13 5.23858 13 8C13 10.7614 10.7614 13 8 13C5.23858 13 3 10.7614 3 8Z" fill="currentColor"/><path fill-rule="evenodd" clip-rule="evenodd" d="M16 6C15.4477 6 15 6.44772 15 7C15 7.55228 15.4477 8 16 8C17.1046 8 18 8.89543 18 10C18 11.1046 17.1046 12 16 12C15.4477 12 15 12.4477 15 13C15 13.5523 15.4477 14 16 14C18.2091 14 20 12.2091 20 10C20 7.79086 18.2091 6 16 6Z" fill="currentColor"/><path fill-rule="evenodd" clip-rule="evenodd" d="M2 17C2 14.2386 4.23858 12 7 12H9C11.7614 12 14 14.2386 14 17V19C14 19.5523 13.5523 20 13 20H3C2.44772 20 2 19.5523 2 19V17ZM7 13.5C5.067 13.5 3.5 15.067 3.5 17V18.5H12.5V17C12.5 15.067 10.933 13.5 9 13.5H7Z" fill="currentColor"/><path fill-rule="evenodd" clip-rule="evenodd" d="M16 15C15.4477 15 15 15.4477 15 16C15 16.5523 15.4477 17 16 17C17.1046 17 18 17.8954 18 19V19.5C18 20.0523 18.4477 20.5 19 20.5C19.5523 20.5 20 20.0523 20 19.5V19C20 16.7909 18.2091 15 16 15Z" fill="currentColor"/></svg>',

            'clipboard-list' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M9.5 2.5C8.25736 2.5 7.25 3.50736 7.25 4.75H5.5C4.25736 4.75 3.25 5.75736 3.25 7V19C3.25 20.2426 4.25736 21.25 5.5 21.25H18.5C19.7426 21.25 20.75 20.2426 20.75 19V7C20.75 5.75736 19.7426 4.75 18.5 4.75H16.75C16.75 3.50736 15.7426 2.5 14.5 2.5H9.5ZM14.5 4C14.5 4.41421 14.1642 4.75 13.75 4.75H10.25C9.83579 4.75 9.5 4.41421 9.5 4V3.75H9.5C9.5 3.33579 9.83579 3 10.25 3H13.75C14.1642 3 14.5 3.33579 14.5 3.75V4ZM16.75 6.25H18.5C18.9142 6.25 19.25 6.58579 19.25 7V19C19.25 19.4142 18.9142 19.75 18.5 19.75H5.5C5.08579 19.75 4.75 19.4142 4.75 19V7C4.75 6.58579 5.08579 6.25 5.5 6.25H7.25V7.75C7.25 8.16421 7.58579 8.5 8 8.5H16C16.4142 8.5 16.75 8.16421 16.75 7.75V6.25Z" fill="currentColor"/><path d="M8 11.5H16V13.5H8V11.5Z" fill="currentColor"/><path d="M8 14.5H12V16.5H8V14.5Z" fill="currentColor"/></svg>',

            'document-check' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M5.5 3.25C4.25736 3.25 3.25 4.25736 3.25 5.5V18.5C3.25 19.7426 4.25736 20.75 5.5 20.75H18.5C19.7426 20.75 20.75 19.7426 20.75 18.5V5.5C20.75 4.25736 19.7426 3.25 18.5 3.25H5.5ZM4.75 5.5C4.75 5.08579 5.08579 4.75 5.5 4.75H18.5C18.9142 4.75 19.25 5.08579 19.25 5.5V18.5C19.25 18.9142 18.9142 19.25 18.5 19.25H5.5C5.08579 19.25 4.75 18.9142 4.75 18.5V5.5Z" fill="currentColor"/><path d="M16.5 9.75H7.5V8.25H16.5V9.75Z" fill="currentColor"/><path d="M16.5 13.75H7.5V12.25H16.5V13.75Z" fill="currentColor"/><path d="M13.5 17.75H7.5V16.25H13.5V17.75Z" fill="currentColor"/><path d="M17.5 14.5L15.5 16.5L14.5 15.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>',

            'calendar' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><path fill-rule="evenodd" clip-rule="evenodd" d="M8 2C8.41421 2 8.75 2.33579 8.75 2.75V3.75H15.25V2.75C15.25 2.33579 15.5858 2 16 2C16.4142 2 16.75 2.33579 16.75 2.75V3.75H18.5C19.7426 3.75 20.75 4.75736 20.75 6V9V19C20.75 20.2426 19.7426 21.25 18.5 21.25H5.5C4.25736 21.25 3.25 20.2426 3.25 19V9V6C3.25 4.75736 4.25736 3.75 5.5 3.75H7.25V2.75C7.25 2.33579 7.58579 2 8 2ZM8 5.25H5.5C5.08579 5.25 4.75 5.58579 4.75 6V8.25H19.25V6C19.25 5.58579 18.9142 5.25 18.5 5.25H16H8ZM19.25 9.75H4.75V19C4.75 19.4142 5.08579 19.75 5.5 19.75H18.5C18.9142 19.75 19.25 19.4142 19.25 19V9.75Z" fill="currentColor"></path></svg>',

            'user-plus' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M8 4.5C6.067 4.5 4.5 6.067 4.5 8C4.5 9.933 6.067 11.5 8 11.5C9.933 11.5 11.5 9.933 11.5 8C11.5 6.067 9.933 4.5 8 4.5ZM3 8C3 5.23858 5.23858 3 8 3C10.7614 3 13 5.23858 13 8C13 10.7614 10.7614 13 8 13C5.23858 13 3 10.7614 3 8Z" fill="currentColor"/><path fill-rule="evenodd" clip-rule="evenodd" d="M2 17C2 14.2386 4.23858 12 7 12H9C11.7614 12 14 14.2386 14 17V19C14 19.5523 13.5523 20 13 20H3C2.44772 20 2 19.5523 2 19V17ZM7 13.5C5.067 13.5 3.5 15.067 3.5 17V18.5H12.5V17C12.5 15.067 10.933 13.5 9 13.5H7Z" fill="currentColor"/><path fill-rule="evenodd" clip-rule="evenodd" d="M17 11C17.5523 11 18 11.4477 18 12V14H20C20.5523 14 21 14.4477 21 15C21 15.5523 20.5523 16 20 16H18V18C18 18.5523 17.5523 19 17 19C16.4477 19 16 18.5523 16 18V16H14C13.4477 16 13 15.5523 13 15C13 14.4477 13.4477 14 14 14H16V12C16 11.4477 16.4477 11 17 11Z" fill="currentColor"/></svg>',

            'eye' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M12 6.25C7.5 6.25 3.75 9.5 2.25 12C3.75 14.5 7.5 17.75 12 17.75C16.5 17.75 20.25 14.5 21.75 12C20.25 9.5 16.5 6.25 12 6.25ZM1.25 11.25C1.25 11.25 5 5.75 12 5.75C19 5.75 22.75 11.25 22.75 11.25V12.75C22.75 12.75 19 18.25 12 18.25C5 18.25 1.25 12.75 1.25 12.75V11.25Z" fill="currentColor"/><path fill-rule="evenodd" clip-rule="evenodd" d="M12 9.25C10.4812 9.25 9.25 10.4812 9.25 12C9.25 13.5188 10.4812 14.75 12 14.75C13.5188 14.75 14.75 13.5188 14.75 12C14.75 10.4812 13.5188 9.25 12 9.25ZM7.75 12C7.75 9.65279 9.65279 7.75 12 7.75C14.3472 7.75 16.25 9.65279 16.25 12C16.25 14.3472 14.3472 16.25 12 16.25C9.65279 16.25 7.75 14.3472 7.75 12Z" fill="currentColor"/></svg>',

            'activity' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M12 3.25C7.16751 3.25 3.25 7.16751 3.25 12C3.25 16.8325 7.16751 20.75 12 20.75C16.8325 20.75 20.75 16.8325 20.75 12C20.75 7.16751 16.8325 3.25 12 3.25ZM1.75 12C1.75 6.33908 6.33908 1.75 12 1.75C17.6609 1.75 22.25 6.33908 22.25 12C22.25 17.6609 17.6609 22.25 12 22.25C6.33908 22.25 1.75 17.6609 1.75 12ZM12 5.25C12.4142 5.25 12.75 5.58579 12.75 6V11.6893L15.5303 14.4697C15.8232 14.7626 15.8232 15.2374 15.5303 15.5303C15.2374 15.8232 14.7626 15.8232 14.4697 15.5303L11.4697 12.5303C11.329 12.3897 11.25 12.1989 11.25 12V6C11.25 5.58579 11.5858 5.25 12 5.25Z" fill="currentColor"/></svg>',

            'document-text' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M5.5 3.25C4.25736 3.25 3.25 4.25736 3.25 5.5V18.5C3.25 19.7426 4.25736 20.75 5.5 20.75H18.5C19.7426 20.75 20.75 19.7426 20.75 18.5V5.5C20.75 4.25736 19.7426 3.25 18.5 3.25H5.5ZM4.75 5.5C4.75 5.08579 5.08579 4.75 5.5 4.75H18.5C18.9142 4.75 19.25 5.08579 19.25 5.5V18.5C19.25 18.9142 18.9142 19.25 18.5 19.25H5.5C5.08579 19.25 4.75 18.9142 4.75 18.5V5.5Z" fill="currentColor"/><path d="M8 8.25H16V9.75H8V8.25Z" fill="currentColor"/><path d="M8 12.25H16V13.75H8V12.25Z" fill="currentColor"/><path d="M8 16.25H13V17.75H8V16.25Z" fill="currentColor"/></svg>',

            'check-circle' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M12 3.25C7.16751 3.25 3.25 7.16751 3.25 12C3.25 16.8325 7.16751 20.75 12 20.75C16.8325 20.75 20.75 16.8325 20.75 12C20.75 7.16751 16.8325 3.25 12 3.25ZM1.75 12C1.75 6.33908 6.33908 1.75 12 1.75C17.6609 1.75 22.25 6.33908 22.25 12C22.25 17.6609 17.6609 22.25 12 22.25C6.33908 22.25 1.75 17.6609 1.75 12Z" fill="currentColor"/><path fill-rule="evenodd" clip-rule="evenodd" d="M16.0303 9.46967C16.3232 9.76256 16.3232 10.2374 16.0303 10.5303L11.0303 15.5303C10.7374 15.8232 10.2626 15.8232 9.96967 15.5303L7.96967 13.5303C7.67678 13.2374 7.67678 12.7626 7.96967 12.4697C8.26256 12.1768 8.73744 12.1768 9.03033 12.4697L10.5 13.9393L14.9697 9.46967C15.2626 9.17678 15.7374 9.17678 16.0303 9.46967Z" fill="currentColor"/></svg>',

            'chart-pie' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M12 2.75C6.89137 2.75 2.75 6.89137 2.75 12C2.75 17.1086 6.89137 21.25 12 21.25C17.1086 21.25 21.25 17.1086 21.25 12C21.25 6.89137 17.1086 2.75 12 2.75ZM4.25 12C4.25 7.71979 7.71979 4.25 12 4.25V12H19.75C19.75 16.2802 16.2802 19.75 12 19.75C7.71979 19.75 4.25 16.2802 4.25 12Z" fill="currentColor"/><path d="M12 4.25V12H19.75C19.75 7.71979 16.2802 4.25 12 4.25Z" fill="currentColor" opacity="0.5"/></svg>',

            'user-profile' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M12 3.5C7.30558 3.5 3.5 7.30558 3.5 12C3.5 14.1526 4.3002 16.1184 5.61936 17.616C6.17279 15.3096 8.24852 13.5955 10.7246 13.5955H13.2746C15.7509 13.5955 17.8268 15.31 18.38 17.6167C19.6996 16.119 20.5 14.153 20.5 12C20.5 7.30558 16.6944 3.5 12 3.5ZM17.0246 18.8566V18.8455C17.0246 16.7744 15.3457 15.0955 13.2746 15.0955H10.7246C8.65354 15.0955 6.97461 16.7744 6.97461 18.8455V18.856C8.38223 19.8895 10.1198 20.5 12 20.5C13.8798 20.5 15.6171 19.8898 17.0246 18.8566ZM2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12ZM11.9991 7.25C10.8847 7.25 9.98126 8.15342 9.98126 9.26784C9.98126 10.3823 10.8847 11.2857 11.9991 11.2857C13.1135 11.2857 14.0169 10.3823 14.0169 9.26784C14.0169 8.15342 13.1135 7.25 11.9991 7.25ZM8.48126 9.26784C8.48126 7.32499 10.0563 5.75 11.9991 5.75C13.9419 5.75 15.5169 7.32499 15.5169 9.26784C15.5169 11.2107 13.9419 12.7857 11.9991 12.7857C10.0563 12.7857 8.48126 11.2107 8.48126 9.26784Z" fill="currentColor"></path></svg>',
        ];

        return $icons[$iconName] ?? '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" fill="currentColor"/></svg>';
    }
}
