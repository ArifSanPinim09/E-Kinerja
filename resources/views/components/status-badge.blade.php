@props(['status', 'type' => 'default'])

@php
$colors = [
    'draft' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300',
    'submitted' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300',
    'approved' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300',
    'rejected' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300',
    'aktif' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300',
    'nonaktif' => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
    'pending' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300',
    'success' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300',
    'danger' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300',
    'warning' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300',
    'info' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300',
    'default' => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
];

$colorClass = $colors[$status] ?? $colors[$type] ?? $colors['default'];

$labels = [
    'draft' => 'Draft',
    'submitted' => 'Submitted',
    'approved' => 'Disetujui',
    'rejected' => 'Ditolak',
    'aktif' => 'Aktif',
    'nonaktif' => 'Nonaktif',
    'pending' => 'Pending',
];

$label = $labels[$status] ?? ucfirst($status);
@endphp

<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $colorClass }}">
    {{ $label }}
</span>
