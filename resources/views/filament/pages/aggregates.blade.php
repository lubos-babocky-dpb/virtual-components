<x-filament-panels::page>
    @vite('packages/dpb/virtual-components/resources/js/index.js')
    <div x-data="aggregatesTableComponent">
        <div class="fi-ta-ctn flex flex-col grow border border-gray-200 rounded-xl shadow-sm bg-white dark:bg-blue-900 overflow-hidden">
            <table class="flex flex-col w-full text-left h-full">
                <thead class="bg-gray-50 dark:bg-blue-900 border-b block shrink-0">
                    <tr class="block w-full border-b dark:border-blue-800">
                        <td class="px-4 py-2 block w-full">
                            <div class="flex justify-between items-center">
                                <div>
                                    <h1 class="text-sm font-semibold uppercase tracking-wider">Agregáty</h1>
                                </div>
                                <div class="p-2 text-sm bg-blue-50 text-blue-700 rounded dark:bg-blue-950 dark:text-blue-300" x-text="statusMessage"></div>
                                <div class="flex gap-2 items-center">
                                    <x-filament::button @click="changePage(-1)" size="sm" icon="heroicon-o-chevron-double-left"></x-filament::button>
                                    <div class="p-1 text-sm">
                                        Strana
                                        <span class="font-medium" x-text="pagination.page"></span>
                                        z
                                        <span x-text="pagination.totalPages"></span>
                                    </div>
                                    <x-filament::button @click="changePage(1)" size="sm" icon="heroicon-o-chevron-double-right"></x-filament::button>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr class="flex w-full align-middle border-b border-blue-800 dark:border-blue-800">
                        <th class="px-4 py-2 w-16 shrink-0 flex items-center justify-center"></th>
                        <th class="px-4 py-2 text-xs font-semibold uppercase flex-1">Sériové číslo</th>
                        <th class="px-4 py-2 text-xs font-semibold uppercase flex-1">Typ vozidla</th>
                        <th class="px-4 py-2 text-xs font-semibold uppercase flex-1">Typ agregátu</th>
                        <th class="px-4 py-2 text-xs font-semibold uppercase flex-1">Vozidlo</th>
                        <th class="px-4 py-2 text-xs font-semibold uppercase flex-1">Podzákazka</th>
                        <th class="px-4 py-2 w-16 shrink-0"></th>
                    </tr>

                    <tr class="flex w-full items-center bg-gray-100/50 dark:bg-blue-950/30 py-1.5 border-b border-blue-800 dark:border-blue-800">
                        <th class="w-16 shrink-0 flex items-center justify-center text-gray-400 dark:text-gray-500">
                            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 0 1-.659 1.591l-5.432 5.432a2.25 2.25 0 0 0-.659 1.591v2.927a2.25 2.25 0 0 1-1.24 2.013L9.75 21v-6.568a2.25 2.25 0 0 0-.659-1.591L3.659 7.409A2.25 2.25 0 0 1 3 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0 1 12 3Z" />
                            </svg>
                        </th>
                        
                        <th class="px-4 flex-1">
                            <input type="text" 
                                   placeholder="Filter..." 
                                   x-model="filters.serial_number.value"
                                   class="w-full text-xs px-3 py-1.5 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 shadow-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition duration-75">
                        </th>

                        <th class="px-4 flex-1 relative" x-on:click.outside="filters.vehicle_model_title.combobox.closeMenu()">
                            <div class="relative">
                                <input type="text" 
                                       placeholder="Vybrať typ..." 
                                       x-model="filters.vehicle_model_title.combobox.search"
                                       @focus="filters.vehicle_model_title.combobox.openMenu()"
                                       @input="filters.vehicle_model_title.combobox.openMenu()"
                                       class="w-full text-xs px-3 py-1.5 pr-8 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 shadow-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition duration-75">
                                
                                <div class="absolute inset-y-0 right-0 flex items-center pr-2.5">
                                    <button x-show="filters.vehicle_model_title.combobox.search" @click="filters.vehicle_model_title.clear()" type="button" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                    <svg x-show="!filters.vehicle_model_title.combobox.search" class="w-3.5 h-3.5 text-gray-400 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                                </div>
                            </div>

                            <div x-show="filters.vehicle_model_title.combobox.open" 
                                 x-transition:enter="transition ease-out duration-100"
                                 x-transition:enter-start="opacity-0 scale-95"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 class="absolute z-50 left-4 right-4 mt-1 max-h-56 overflow-auto rounded-lg bg-white dark:bg-gray-800 py-1 text-xs shadow-lg ring-1 ring-black/5 dark:ring-white/10 focus:outline-none"
                                 style="display: none;">
                                
                                <div x-show="filters.vehicle_model_title.filteredModels.length === 0" class="px-3 py-2 text-gray-500 dark:text-gray-400 italic">
                                    Nenašli sa žiadne výsledky
                                </div>

                                <template x-for="model in filters.vehicle_model_title.filteredModels" :key="model">
                                    <button type="button"
                                            @click="filters.vehicle_model_title.select(model)"
                                            class="w-full text-left px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-900 dark:text-gray-100"
                                            x-text="model">
                                    </button>
                                </template>
                            </div>
                        </th>

                        <th class="px-4 flex-1">
                            <select x-model="filters.component_type_title.value"
                                    class="w-full text-xs px-3 py-1.5 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 shadow-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition duration-75">
                                <option value="">Všetky typy</option>
                                <template x-for="type in filters.component_type_title.items" :key="type">
                                    <option :value="type" x-text="type"></option>
                                </template>
                            </select>
                        </th>

                        <th class="px-4 flex-1">
                            <input type="text" 
                                   placeholder="Filter..." 
                                   x-model="filters.vehicle_code.value"
                                   class="w-full text-xs px-3 py-1.5 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 shadow-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition duration-75">
                        </th>

                        <th class="px-4 flex-1">
                            <input type="text" 
                                   placeholder="Filter..." 
                                   x-model="filters.task_item_id.value"
                                   class="w-full text-xs px-3 py-1.5 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 shadow-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition duration-75">
                        </th>
                        
                        <th class="w-16 shrink-0"></th>
                    </tr>
                </thead>

                <tbody class="divide-y text-sm block grow overflow-y-auto min-h-0 dark:divide-blue-800 divide-blue-400">
                    <template x-for="item in items" :key="item.serial_number">
                        <tr
                            @click="selection.toggle(item.serial_number)"
                            class="flex w-full hover:bg-gray-100 dark:hover:bg-amber-300 align-middle"
                            :class="selection.isSelected(item.serial_number) ? 'bg-amber-100 dark:bg-amber-800' : ''"
                        >
                            <td class="px-4 py-2 w-16 shrink-0 flex items-center justify-center align-middle">
                                <input
                                    type="checkbox"
                                    :value="item.serial_number"
                                    x-model="selection.selected"
                                    class="rounded border-gray-300 text-primary-600 shadow-sm focus:ring-primary-500">
                            </td>
                            <td class="px-4 py-2 flex-1 align-middle truncate" x-text="item.serial_number ?? ''"></td>
                            <td class="px-4 py-2 flex-1 align-middle truncate" x-text="item.vehicle_model_title ?? ''"></td>
                            <td class="px-4 py-2 flex-1 align-middle truncate" x-text="item.component_type_title ?? ''"></td>
                            <td class="px-4 py-2 flex-1 align-middle truncate" x-text="item.vehicle_code ?? ''"></td>
                            <td class="px-4 py-2 flex-1 align-middle truncate" x-text="item.task_item_id ?? ''"></td>
                            <td class="px-4 py-2 w-16 shrink-0 align-middle"></td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>
</x-filament-panels::page>