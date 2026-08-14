<x-filament-panels::page>
    <div class="space-y-6">

        {{-- Buscador de proveedor Speede --}}
        <x-filament::section>
            <x-slot name="heading">1. Elige el proveedor en Speede</x-slot>

            <div class="flex gap-2 max-w-xl p-10">
                <x-filament::input.wrapper class="flex-1">
                    <x-filament::input
                        type="text"
                        wire:model="vendorSearch"
                        wire:keydown.enter="searchVendors"
                        placeholder="Buscar por empresa, NIT o ID..."
                    />
                </x-filament::input.wrapper>
                <x-filament::button wire:click="searchVendors">Buscar</x-filament::button>
            </div>

            @if (count($vendorResults))
                <ul class="mt-3 divide-y divide-gray-100 dark:divide-gray-700 border rounded-lg border-gray-100 dark:border-gray-700">
                    @foreach ($vendorResults as $result)
                        <li class="p-3 flex items-center justify-between hover:bg-gray-50 dark:hover:bg-gray-800 cursor-pointer"
                            wire:click="selectVendor({{ $result['VENDORID'] }})">
                            <div>
                                <p class="font-medium text-sm">{{ $result['COMPANY'] }}</p>
                                <p class="text-xs text-gray-500">NIT: {{ $result['NIT'] ?: '—' }} · ID: {{ $result['VENDORID'] }}</p>
                            </div>
                            <x-filament::icon icon="heroicon-o-chevron-right" class="w-4 h-4 text-gray-400" />
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-filament::section>

        @if ($vendor)
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                {{-- Card Speede --}}
                <x-filament::section>
                    <x-slot name="heading">Speede — {{ $vendor->COMPANY }}</x-slot>
                    <x-slot name="description">ID {{ $vendor->VENDORID }}</x-slot>

                    <dl class="space-y-2 text-sm">
                        <div class="flex justify-between"><dt class="text-gray-500">NIT actual</dt><dd class="font-mono">{{ $vendor->NIT ?: '—' }}</dd></div>
                        <div class="flex justify-between"><dt class="text-gray-500">AD_VENDOR10 actual</dt><dd class="font-mono">{{ $vendor->AD_VENDOR10 ?: '—' }}</dd></div>
                        <div class="flex justify-between"><dt class="text-gray-500">Alias</dt><dd>{{ $vendor->Alias ?: '—' }}</dd></div>
                        <div class="flex justify-between"><dt class="text-gray-500">Email</dt><dd>{{ $vendor->EMAIL ?: '—' }}</dd></div>
                        <div class="flex justify-between"><dt class="text-gray-500">Teléfono</dt><dd>{{ $vendor->PHONE1 ?: '—' }}</dd></div>
                    </dl>
                </x-filament::section>

                {{-- Card Fenix --}}
                <x-filament::section>
                    <x-slot name="heading">
                        <div class="flex items-center gap-2">
                            Fenix
                            @if ($fenixAccount)
                                @if ($this->nitMatches())
                                    <x-filament::badge color="success">NIT coincide</x-filament::badge>
                                @else
                                    <x-filament::badge color="warning">NIT distinto</x-filament::badge>
                                @endif
                            @else
                                <x-filament::badge color="gray">Sin coincidencia automática</x-filament::badge>
                            @endif
                        </div>
                    </x-slot>

                    @if ($fenixAccount)
                        <dl class="space-y-2 text-sm">
                            <div class="flex justify-between"><dt class="text-gray-500">Cuenta</dt><dd>{{ $fenixAccount->accountName }}</dd></div>
                            <div class="flex justify-between"><dt class="text-gray-500">Account ID</dt><dd class="font-mono">{{ $fenixAccount->account_Id }}</dd></div>
                            <div class="flex justify-between"><dt class="text-gray-500">Identificación</dt><dd class="font-mono">{{ $fenixAccount->identificationValue }}</dd></div>
                            <div class="flex justify-between"><dt class="text-gray-500">Alias</dt><dd>{{ $fenixAccount->alias ?: '—' }}</dd></div>
                            <div class="flex justify-between"><dt class="text-gray-500">Teléfono</dt><dd>{{ $fenixAccount->telephone ?: '—' }}</dd></div>
                        </dl>

                        <div class="mt-3">
                            <x-filament::button size="sm" color="gray" wire:click="clearFenixMatch">
                                No es esta cuenta, buscar otra
                            </x-filament::button>
                        </div>
                    @else
                        <p class="text-sm text-gray-500 mb-3">No se encontró ninguna cuenta en Fenix con este NIT. Busca manualmente:</p>

                        <div class="flex gap-2">
                            <x-filament::input.wrapper class="flex-1">
                                <x-filament::input
                                    type="text"
                                    wire:model="fenixSearch"
                                    wire:keydown.enter="searchFenix"
                                    placeholder="Buscar por nombre o NIT en Fenix..."
                                />
                            </x-filament::input.wrapper>
                            <x-filament::button wire:click="searchFenix">Buscar</x-filament::button>
                        </div>

                        @if (count($fenixResults))
                            <ul class="mt-3 divide-y divide-gray-100 dark:divide-gray-700 border rounded-lg border-gray-100 dark:border-gray-700">
                                @foreach ($fenixResults as $result)
                                    <li class="p-3 flex items-center justify-between hover:bg-gray-50 dark:hover:bg-gray-800 cursor-pointer"
                                        wire:click="pickFenixAccount({{ $result['account_Id'] }})">
                                        <div>
                                            <p class="font-medium text-sm">{{ $result['accountName'] }}</p>
                                            <p class="text-xs text-gray-500">NIT: {{ $result['identificationValue'] }} · ID: {{ $result['account_Id'] }}</p>
                                        </div>
                                        <x-filament::icon icon="heroicon-o-chevron-right" class="w-4 h-4 text-gray-400" />
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    @endif
                </x-filament::section>
            </div>

            {{-- Panel de guardado --}}
            <x-filament::section>
                <x-slot name="heading">2. Confirma y guarda en Speede</x-slot>
                <x-slot name="description">Los valores vienen precargados de Fenix. Edítalos si no son correctos.</x-slot>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 max-w-2xl">
                    <x-filament::input.wrapper label="NIT">
                        <x-filament::input type="text" wire:model="newNit" />
                    </x-filament::input.wrapper>

                    <x-filament::input.wrapper label="AD_VENDOR10">
                        <x-filament::input type="text" wire:model="newAdVendor10" />
                    </x-filament::input.wrapper>
                </div>

                <div class="mt-4">
                    <x-filament::button wire:click="save" color="primary" icon="heroicon-o-check">
                        Guardar cambios en Speede
                    </x-filament::button>
                </div>
            </x-filament::section>
        @endif
    </div>
</x-filament-panels::page>