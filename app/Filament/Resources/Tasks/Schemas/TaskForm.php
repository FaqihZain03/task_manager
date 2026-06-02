<?php

namespace App\Filament\Resources\Tasks\Schemas;

use App\Models\User;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class TaskForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Judul Task')
                    ->required()
                    ->maxLength(150),

                Textarea::make('description')
                    ->label('Deskripsi')
                    ->rows(4)
                    ->columnSpanFull(),

                DatePicker::make('due_date')
                    ->label('Tanggal Deadline')
                    ->required(),

                Select::make('status')
                    ->label('Status')
                    ->options([
                        'pending'     => 'Pending',
                        'in_progress' => 'In Progress',
                        'completed'   => 'Completed',
                        'cancelled'   => 'Cancelled',
                    ])
                    ->default('pending')
                    ->required()
                    ->native(false),

                Select::make('created_by')
                    ->label('Dibuat Oleh')
                    ->options(User::all()->pluck('name', 'id'))
                    ->default(auth()->id())
                    ->required()
                    ->native(false)
                    ->searchable(),
            ]);
    }
}