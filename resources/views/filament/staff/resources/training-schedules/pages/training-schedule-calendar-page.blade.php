<x-filament-panels::page>
    @if (! $this->hasTraineeSelected())
        <x-filament::section>
            <div class="flex flex-col items-center justify-center py-16 text-center">
                <x-filament::icon
                    icon="heroicon-o-user"
                    class="mb-3 h-12 w-12 text-gray-400 dark:text-gray-500"
                />
                <p class="font-medium text-gray-900 dark:text-white">
                    {{ __('Please select a Trainee.') }}
                </p>
            </div>
        </x-filament::section>
    @else
        <div class="mb-4 flex flex-wrap items-center gap-4 text-sm font-medium text-gray-900 dark:text-gray-100">
            <span class="flex items-center gap-2">
                <span class="h-3 w-3 rounded-sm bg-[#C49A6C]"></span>
                {{ __('Rotations') }}
            </span>
            <span class="flex items-center gap-2">
                <span class="h-3 w-3 rounded-sm bg-[#005952]"></span>
                {{ __('Sessions') }}
            </span>
        </div>
    @endif
</x-filament-panels::page>
