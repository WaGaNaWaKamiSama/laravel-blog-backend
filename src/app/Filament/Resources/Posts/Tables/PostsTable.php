<?php

namespace App\Filament\Resources\Posts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class PostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\ImageColumn::make('image'),
                \Filament\Tables\Columns\TextColumn::make('title')->searchable()->sortable(),
                \Filament\Tables\Columns\TextColumn::make('category.name')->sortable(),
                \Filament\Tables\Columns\TextColumn::make('user.name')->label('Author')->sortable(),
                \Filament\Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn(\App\Enums\PostStatus $state): string => match ($state) {
                        \App\Enums\PostStatus::PUBLISHED => 'success',
                        \App\Enums\PostStatus::PENDING_REVIEW => 'warning',
                        \App\Enums\PostStatus::DRAFT => 'gray',
                        \App\Enums\PostStatus::ARCHIVED => 'danger',
                    }),
                \Filament\Tables\Columns\IconColumn::make('is_featured')->boolean(),
                \Filament\Tables\Columns\TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([
                TrashedFilter::make(),
                \Filament\Tables\Filters\SelectFilter::make('status')
                    ->options([
                        \App\Enums\PostStatus::DRAFT->value => 'Draft',
                        \App\Enums\PostStatus::PENDING_REVIEW->value => 'Pending Review',
                        \App\Enums\PostStatus::PUBLISHED->value => 'Published',
                        \App\Enums\PostStatus::ARCHIVED->value => 'Archived',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
