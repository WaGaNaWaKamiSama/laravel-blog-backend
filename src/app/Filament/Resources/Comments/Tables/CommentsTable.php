<?php

namespace App\Filament\Resources\Comments\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;

class CommentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('post.title')->searchable()->sortable(),
                \Filament\Tables\Columns\TextColumn::make('user.name')->searchable()->sortable(),
                \Filament\Tables\Columns\TextColumn::make('content')->limit(50),
                \Filament\Tables\Columns\IconColumn::make('is_approved')->boolean(),
                \Filament\Tables\Columns\TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([
                \Filament\Tables\Filters\Filter::make('is_approved')
                    ->label('Approved Only')
                    ->query(fn($query) => $query->where('is_approved', true)),
                \Filament\Tables\Filters\Filter::make('pending')
                    ->label('Pending Only')
                    ->query(fn($query) => $query->where('is_approved', false)),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
