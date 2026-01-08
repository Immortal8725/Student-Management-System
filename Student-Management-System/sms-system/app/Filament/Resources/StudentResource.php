<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StudentResource\Pages;
use App\Filament\Resources\StudentResource\RelationManagers;
use App\Models\Student;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class StudentResource extends Resource
{
    protected static ?string $model = Student::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
{
    return $form
        ->schema([
            Forms\Components\Section::make('Personal Details')
                ->schema([
                    Forms\Components\TextInput::make('admission_number')
                        ->required()
                        ->unique(ignoreRecord: true),
                    Forms\Components\TextInput::make('first_name')
                        ->required(),
                    Forms\Components\TextInput::make('last_name'),
                    Forms\Components\DatePicker::make('date_of_birth')
                        ->native(false),
                    Forms\Components\Select::make('gender')
                        ->options([
                            'male' => 'Male',
                            'female' => 'Female',
                            'other' => 'Other',
                        ]),
                    Forms\Components\Toggle::make('is_active')
                        ->default(true),
                ])
                ->columns(2),

            Forms\Components\Section::make('Academic Placement')
                ->schema([
                    Forms\Components\Select::make('academic_year_id')
                        ->relationship('academicYear', 'name')
                        ->required()
                        ->searchable(),
                    Forms\Components\Select::make('section_id')
                        ->relationship('section', 'name')
                        ->required()
                        ->searchable(),
                ]),
        ]);
}

    public static function table(Table $table): Table
{
    return $table
      ->columns([
    Tables\Columns\TextColumn::make('admission_number')
        ->searchable()
        ->sortable(),
    Tables\Columns\TextColumn::make('first_name')
        ->searchable(),
    Tables\Columns\TextColumn::make('last_name')
        ->searchable(),
    Tables\Columns\TextColumn::make('full_name')
        ->getStateUsing(fn ($record) => $record->first_name . ' ' . $record->last_name)
        ->searchable(),
    Tables\Columns\TextColumn::make('date_of_birth')
        ->date()
        ->sortable(),
    Tables\Columns\IconColumn::make('gender'),
    Tables\Columns\IconColumn::make('is_active')
        ->boolean(),
    Tables\Columns\TextColumn::make('academicYear.name')
        ->label('Year')
        ->sortable(),
    Tables\Columns\TextColumn::make('section.name')
        ->label('Section')
        ->sortable(),
])
        ->filters([
            // Add more later if needed
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ])
        ->bulkActions([
            Tables\Actions\DeleteBulkAction::make(),
        ]);
}

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStudents::route('/'),
            'create' => Pages\CreateStudent::route('/create'),
            'edit' => Pages\EditStudent::route('/{record}/edit'),
        ];
    }
}
