<div
    class="tadarab-sidebar-user-menu border-t border-gray-200 dark:border-white/10"
    x-data
    x-bind:class="{ 'tadarab-sidebar-user-menu--collapsed': ! $store.sidebar.isOpen }"
>
    <div
        x-bind:class="$store.sidebar.isOpen ? 'p-4' : 'p-2 flex flex-col items-center space-y-2'"
    >
        @if ($isSidebarCollapsibleOnDesktop)
            <div
                class="flex items-center justify-center"
                x-bind:class="$store.sidebar.isOpen ? 'w-full' : 'w-10'"
            >
                <button
                    type="button"
                    x-on:click="$store.sidebar.toggle()"
                    x-bind:aria-expanded="$store.sidebar.isOpen"
                    title="{{ __('Collapse') }}"
                    aria-label="{{ __('Collapse') }}"
                    class="flex items-center justify-center w-full py-2 hover:bg-gray-100 dark:hover:bg-white/5 rounded-lg transition text-gray-600 dark:text-gray-300"
                >
                    {{-- LTR --}}
                    <span class="rtl:hidden" x-show="$store.sidebar.isOpen" x-cloak>
                        <x-filament::icon icon="heroicon-o-chevron-right" class="w-5 h-5" />
                    </span>
                    <span class="rtl:hidden" x-show="! $store.sidebar.isOpen" x-cloak>
                        <x-filament::icon icon="heroicon-o-chevron-left" class="w-5 h-5" />
                    </span>

                    {{-- RTL --}}
                    <span class="hidden rtl:block" x-show="$store.sidebar.isOpen" x-cloak>
                        <x-filament::icon icon="heroicon-o-chevron-left" class="w-5 h-5" />
                    </span>
                    <span class="hidden rtl:block" x-show="! $store.sidebar.isOpen" x-cloak>
                        <x-filament::icon icon="heroicon-o-chevron-right" class="w-5 h-5" />
                    </span>
                </button>
            </div>
        @endif

        <div
            class="tadarab-sidebar-user-menu__card"
            x-bind:class="$store.sidebar.isOpen ? '' : 'justify-center'"
        >
            <div
                class="tadarab-sidebar-user-menu__identity"
                x-bind:class="$store.sidebar.isOpen ? '' : 'justify-center flex-none'"
            >
                <x-filament-panels::avatar.user
                    :user="$user"
                    loading="lazy"
                    class="tadarab-sidebar-user-menu__avatar"
                />

                <div
                    class="tadarab-sidebar-user-menu__meta"
                    x-show="$store.sidebar.isOpen"
                    x-cloak
                >
                    <p class="tadarab-sidebar-user-menu__name" title="{{ $userName }}">
                        {{ $userName }}
                    </p>

                    @if (filled($user?->email))
                        <p class="tadarab-sidebar-user-menu__email" title="{{ $user->email }}">
                            {{ $user->email }}
                        </p>
                    @endif
                </div>
            </div>

            <div
                class="tadarab-sidebar-user-menu__actions"
                x-bind:class="$store.sidebar.isOpen ? '' : 'flex-col'"
            >
                <button
                    type="button"
                    wire:click="triggerSettings"
                    wire:loading.attr="disabled"
                    wire:target="triggerSettings"
                    title="{{ __('Settings') }}"
                    aria-label="{{ __('Settings') }}"
                    class="fi-icon-btn fi-size-sm fi-color-gray relative inline-flex items-center justify-center rounded-lg p-2 text-gray-500 outline-none transition hover:bg-gray-100 focus-visible:ring-2 focus-visible:ring-primary-500/50 disabled:pointer-events-none disabled:opacity-70 dark:text-gray-400 dark:hover:bg-white/5"
                >
                    <x-filament::icon
                        icon="heroicon-o-cog-6-tooth"
                        class="h-5 w-5"
                        wire:loading.remove
                        wire:target="triggerSettings"
                    />

                    <x-filament::icon
                        icon="heroicon-o-arrow-path"
                        class="h-5 w-5 animate-spin"
                        wire:loading
                        wire:target="triggerSettings"
                    />
                </button>

                <a
                    href="/"
                    title="{{ __('العودة للبوابة / Portal') }}"
                    aria-label="{{ __('العودة للبوابة / Portal') }}"
                    class="fi-icon-btn fi-size-sm fi-color-gray relative inline-flex items-center justify-center rounded-lg p-2 text-gray-500 outline-none transition hover:bg-gray-100 focus-visible:ring-2 focus-visible:ring-primary-500/50 disabled:pointer-events-none disabled:opacity-70 dark:text-gray-400 dark:hover:bg-white/5"
                >
                    <x-filament::icon icon="heroicon-o-arrow-right-on-rectangle" class="h-5 w-5 rtl:rotate-180" />
                </a>

                <form method="POST" action="{{ $logoutUrl }}" class="contents">
                    @csrf
                    <x-filament::icon-button
                        type="submit"
                        icon="heroicon-o-arrow-left-end-on-rectangle"
                        color="gray"
                        size="sm"
                        :label="__('filament-panels::layout.actions.logout.label')"
                    />
                </form>
            </div>
        </div>
    </div>
</div>
