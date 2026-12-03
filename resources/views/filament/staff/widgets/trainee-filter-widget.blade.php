<x-filament-widgets::widget>
    <x-filament::section>
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:gap-4">
            <label for="selectedTraineeId" class="fi-fo-field-wrp-label text-sm font-medium text-gray-950 dark:text-white whitespace-nowrap">
                {{ __('Select Trainee') }}
            </label>

            <div class="w-full sm:max-w-sm">
                <x-filament::input.wrapper>
                    <x-filament::input.select id="selectedTraineeId" wire:model.live.debounce.500ms="selectedTraineeId">
                        <option value="">{{ __('Please select a Trainee.') }}</option>

                        @foreach ($this->getTraineeOptions() as $id => $label)
                            <option value="{{ $id }}">{{ $label }}</option>
                        @endforeach
                    </x-filament::input.select>
                </x-filament::input.wrapper>
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
