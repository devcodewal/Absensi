<x-filament-panels::page>
    <div class="space-y-6">
        {{-- Info Stats (untuk siswa) --}}
        @if(auth()->user()->role === 'siswa' && auth()->user()->student)
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div
                    class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4 text-center">
                    <div class="text-2xl font-bold text-green-600 dark:text-green-400">
                        {{ \App\Models\Attendance::where('student_id', auth()->user()->student->id)->where('status', 'hadir')->count() }}
                    </div>
                    <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">Hadir</div>
                </div>
                <div
                    class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4 text-center">
                    <div class="text-2xl font-bold text-yellow-600 dark:text-yellow-400">
                        {{ \App\Models\Attendance::where('student_id', auth()->user()->student->id)->where('status', 'sakit')->count() }}
                    </div>
                    <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">Sakit</div>
                </div>
                <div
                    class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4 text-center">
                    <div class="text-2xl font-bold text-blue-600 dark:text-blue-400">
                        {{ \App\Models\Attendance::where('student_id', auth()->user()->student->id)->where('status', 'izin')->count() }}
                    </div>
                    <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">Izin</div>
                </div>
                <div
                    class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4 text-center">
                    <div class="text-2xl font-bold text-red-600 dark:text-red-400">
                        {{ \App\Models\Attendance::where('student_id', auth()->user()->student->id)->where('status', 'alpha')->count() }}
                    </div>
                    <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">Alpha</div>
                </div>
            </div>
        @endif

        {{-- Settings Form --}}
        <x-filament-panels::form wire:submit="save">
            {{ $this->form }}

            <div class="mt-6">
                <x-filament-panels::form.actions :actions="$this->getCachedFormActions()"
                    :full-width="$this->hasFullWidthFormActions()" />
            </div>
        </x-filament-panels::form>
    </div>
</x-filament-panels::page>