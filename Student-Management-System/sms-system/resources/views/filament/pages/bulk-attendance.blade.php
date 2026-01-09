<x-filament::page>
    <div class="space-y-6">
        {{ $this->form }}

        @if (count($students) > 0)
            <div class="filament-tables-container shadow ring-1 ring-black/5 rounded-xl overflow-hidden">
                <table class="filament-tables-table w-full">
                    <thead class="bg-gray-50 dark:bg-gray-800">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Student</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Note</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-900 divide-y divide-gray-200 dark:divide-gray-800">
                        @foreach ($students as $student)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    {{ $student['first_name'] }} {{ $student['last_name'] }} ({{ $student['admission_number'] }})
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <x-filament-forms::field-wrapper>
                                        <x-filament-forms::select
                                            wire:model.live="attendanceData.{{ $student['id'] }}.status"
                                            :options="[
                                                'present' => 'Present',
                                                'absent' => 'Absent',
                                                'late' => 'Late',
                                                'excused' => 'Excused',
                                            ]"
                                        />
                                    </x-filament-forms::field-wrapper>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <x-filament-forms::field-wrapper>
                                        <x-filament-forms::textarea
                                            wire:model.live="attendanceData.{{ $student['id'] }}.note"
                                            placeholder="Optional note"
                                            rows="2"
                                        />
                                    </x-filament-forms::field-wrapper>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-gray-500 dark:text-gray-400">Select a date and section to load students.</p>
        @endif
    </div>
</x-filament::page>