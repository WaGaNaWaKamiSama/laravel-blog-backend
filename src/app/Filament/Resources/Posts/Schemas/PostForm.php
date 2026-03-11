<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, callable $set) => $set('slug', \Illuminate\Support\Str::slug($state))),
                
                TextInput::make('slug')
                    ->required()
                    ->disabled()
                    ->dehydrated()
                    ->unique(ignoreRecord: true),

                \Filament\Forms\Components\Select::make('category_id')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload()
                    ->createOptionForm([
                        TextInput::make('name')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, callable $set) => $set('slug', \Illuminate\Support\Str::slug($state))),
                        TextInput::make('slug')->required()->unique('categories', 'slug'),
                    ]),

                \Filament\Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required()
                    ->searchable()
                    ->default(auth()->id()),

                \Filament\Forms\Components\FileUpload::make('image')
                    ->image()
                    ->directory('posts'),

                \Filament\Forms\Components\Select::make('status')
                    ->options([
                        \App\Enums\PostStatus::DRAFT->value => 'Draft',
                        \App\Enums\PostStatus::PENDING_REVIEW->value => 'Pending Review',
                        \App\Enums\PostStatus::PUBLISHED->value => 'Published',
                        \App\Enums\PostStatus::ARCHIVED->value => 'Archived',
                    ])
                    ->default(\App\Enums\PostStatus::PENDING_REVIEW->value)
                    ->required(),

                \Filament\Forms\Components\Toggle::make('is_featured'),

                Textarea::make('content')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }
}
