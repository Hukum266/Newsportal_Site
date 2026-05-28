<?php

namespace App\Filament\Resources\Articles\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('General')
                    ->columnSpanFull()
                    ->columns('2')
                    ->schema([
                        Select::make("catagories")
                            ->multiple()
                            ->relationship('categories', 'title')
                            ->preload()
                            ->createOptionForm([
                                TextInput::make('title')
                                    ->required(),
                                Textarea::make('slug')
                                    ->required()
                                    ->columnSpanFull(),
                                Section::make('SEO')
                                    ->columnSpanFull()
                                    ->collapsed()
                                    ->schema([
                                        Textarea::make('meta_title')
                                            ->default(null)
                                            ->columnSpanFull(),
                                        Textarea::make('meta_keywords')
                                            ->default(null)
                                            ->columnSpanFull(),
                                        Textarea::make('meta_description')
                                            ->default(null)
                                            ->columnSpanFull(),
                                    ])
                            ]),
                        TextInput::make('title')
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn(Set $set, ?string $state) => $set('slug', Str::slug($state)))
                            ->required(),
                        TextInput::make('slug')
                            ->required(),
                        TextInput::make('writer')
                            ->required(),
                        RichEditor::make('content')
                            ->required()
                            ->columnSpanFull(),
                        FileUpload::make('image')
                            ->image()
                            ->required(),
                    ]),
                Section::make('SEO')
                    ->columnSpanFull()
                    ->collapsed()
                    ->schema([
                        Textarea::make('meta_title')
                            ->default(null)
                            ->columnSpanFull(),
                        Textarea::make('meta_keywords')
                            ->default(null)
                            ->columnSpanFull(),
                        Textarea::make('meta_description')
                            ->default(null)
                            ->columnSpanFull(),
                    ])
            ]);
    }
}
