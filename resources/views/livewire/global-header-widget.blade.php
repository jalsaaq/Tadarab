<div class="tadarab-global-header flex items-center gap-4 me-2">
    <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-300 min-w-0">
        <x-filament::icon
            icon="heroicon-o-calendar-days"
            class="h-5 w-5 shrink-0 text-primary-600 dark:text-primary-400"
        />

        <span class="font-semibold text-gray-900 dark:text-white truncate" dir="auto">
            {{ $gregorianDate }}
        </span>
    </div>

    <x-filament-actions::modals />
</div>
