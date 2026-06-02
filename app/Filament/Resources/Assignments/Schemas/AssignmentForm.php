<?php

namespace App\Filament\Resources\Assignments\Schemas;

use App\Models\Task;
use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class AssignmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('task_id')
                    ->label('Task')
                    ->options(Task::all()->pluck('title', 'id'))
                    ->required()
                    ->searchable()
                    ->native(false),

                Select::make('user_id')
                    ->label('Employee')
                    ->options(User::role('Employee')->pluck('name', 'id'))
                    ->required()
                    ->searchable()
                    ->native(false),

                Select::make('assigned_by')
                    ->label('Assigned By')
                    ->options(User::role('Manager')->pluck('name', 'id'))
                    ->default(auth()->id())
                    ->required()
                    ->searchable()
                    ->native(false),

                Select::make('progress')
                    ->label('Progress')
                    ->options([
                        'not_started' => 'Not Started',
                        'on_progress' => 'On Progress',
                        'done'        => 'Done',
                        'revision'    => 'Revision',
                    ])
                    ->default('not_started')
                    ->required()
                    ->native(false),

                Select::make('status')
                    ->label('Status')
                    ->options([
                        'not_started'      => 'Not Started',
                        'on_progress'      => 'In Progress',
                        'waiting_revision' => 'Waiting Revision',
                        'revision'         => 'Revision',
                        'done'             => 'Done',
                    ])
                    ->default('not_started')
                    ->required()
                    ->native(false),
            ]);
    }
}