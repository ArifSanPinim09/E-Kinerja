@props(['type' => 'card', 'rows' => 3])

@if($type === 'card')
    <div class="skeleton-card bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700">
        <div class="skeleton-title mb-4"></div>
        @for($i = 0; $i < $rows; $i++)
            <div class="skeleton-text mb-3" style="width: {{ 100 - ($i * 10) }}%"></div>
        @endfor
    </div>
@elseif($type === 'table')
    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-4">
        @for($i = 0; $i < $rows; $i++)
            <div class="skeleton-table-row">
                <div class="skeleton-text flex-1"></div>
                <div class="skeleton-text flex-1"></div>
                <div class="skeleton-text flex-1"></div>
            </div>
        @endfor
    </div>
@elseif($type === 'text')
    @for($i = 0; $i < $rows; $i++)
        <div class="skeleton-text mb-2"></div>
    @endfor
@endif
