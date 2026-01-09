<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms;
use Filament\Actions;
use App\Models\Student;
use App\Models\Attendance;
use Illuminate\Support\Facades\DB;

class BulkAttendance extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static string $view = 'filament.pages.bulk-attendance';

    protected static ?string $title = 'Bulk Attendance';

    protected static ?string $navigationLabel = 'Bulk Attendance';

    public ?string $selectedDate = null;

    public ?int $selectedSection = null;

    public $students = [];

    public array $attendanceData = [];

    public function mount(): void
    {
        $this->selectedDate = today()->format('Y-m-d');
        $this->form->fill([
            'selectedDate' => $this->selectedDate,
        ]);
    }

    protected function getFormSchema(): array
    {
        return [
            Forms\Components\DatePicker::make('selectedDate')
                ->label('Attendance Date')
                ->required()
                ->reactive()
                ->afterStateUpdated(fn () => $this->loadStudents()),

            Forms\Components\Select::make('selectedSection')
                ->label('Section')
                ->options(\App\Models\Section::pluck('name', 'id'))
                ->required()
                ->reactive()
                ->afterStateUpdated(fn () => $this->loadStudents()),
        ];
    }

    public function loadStudents(): void
    {
        $this->students = [];
        $this->attendanceData = [];

        if ($this->selectedSection && $this->selectedDate) {
            $this->students = Student::where('section_id', $this->selectedSection)->get();

            $existing = Attendance::where('section_id', $this->selectedSection)
                ->where('date', $this->selectedDate)
                ->pluck('status', 'student_id')
                ->toArray();

            foreach ($this->students as $student) {
                $this->attendanceData[$student->id] = $existing[$student->id] ?? 'present';
            }
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('save')
                ->label('Save Attendance')
                ->color('primary')
                ->action(function () {
                    DB::transaction(function () {
                        foreach ($this->students as $student) {
                            Attendance::updateOrCreate(
                                [
                                    'student_id' => $student->id,
                                    'date' => $this->selectedDate,
                                ],
                                [
                                    'academic_year_id' => $student->academicYear?->id ?? null,
                                    'section_id' => $this->selectedSection,
                                    'status' => $this->attendanceData[$student->id] ?? 'present',
                                    'note' => $this->attendanceData[$student->id]['note'] ?? null,
                                ]
                            );
                        }
                    });

                    $this->notify('success', 'Attendance saved successfully!');
                })
                ->requiresConfirmation(),
        ];
    }
}