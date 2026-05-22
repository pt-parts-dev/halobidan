<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EducationArticleResource\Pages;
use App\Models\EducationArticle;
use App\Models\User;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class EducationArticleResource extends Resource
{
    protected static ?string $model = EducationArticle::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationGroup = 'Pelayanan Kebidanan';

    protected static ?string $navigationLabel = 'Edukasi Kehamilan';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Artikel')
                    ->columns(2)
                    ->schema([
                        Select::make('bidan_id')
                            ->label('Penulis')
                            ->options(User::query()->midwives()->pluck('name', 'id'))
                            ->default(fn () => auth()->id())
                            ->required(),
                        Select::make('status')
                            ->options(['draft' => 'Draft', 'published' => 'Published'])
                            ->required()
                            ->default('draft'),
                        TextInput::make('judul')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug((string) $state)))
                            ->columnSpanFull(),
                        TextInput::make('slug')->required()->columnSpanFull(),
                        Select::make('kategori')
                            ->options([
                                'nutrisi ibu hamil' => 'Nutrisi ibu hamil',
                                'tanda bahaya kehamilan' => 'Tanda bahaya kehamilan',
                                'ANC' => 'ANC',
                                'persiapan persalinan' => 'Persiapan persalinan',
                                'tablet Fe' => 'Tablet Fe',
                                'gaya hidup sehat' => 'Gaya hidup sehat',
                                'perawatan kehamilan' => 'Perawatan kehamilan',
                            ])
                            ->required(),
                        DateTimePicker::make('published_at')->native(false),
                        TextInput::make('thumbnail')->maxLength(255)->columnSpanFull(),
                        Textarea::make('ringkasan')->required()->rows(3)->columnSpanFull(),
                        RichEditor::make('isi')->required()->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('judul')->searchable()->limit(40)->weight('medium'),
                TextColumn::make('kategori')->badge()->searchable(),
                TextColumn::make('bidan.name')->label('Bidan'),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'published' ? 'success' : 'gray'),
                TextColumn::make('published_at')->dateTime('d M Y H:i')->placeholder('-'),
            ])
            ->filters([
                SelectFilter::make('status')->options(['draft' => 'Draft', 'published' => 'Published']),
                SelectFilter::make('kategori')
                    ->options(EducationArticle::query()->whereNotNull('kategori')->distinct()->pluck('kategori', 'kategori')->all()),
            ])
            ->actions([
                EditAction::make(),
            ])
            ->defaultSort('published_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEducationArticles::route('/'),
            'create' => Pages\CreateEducationArticle::route('/create'),
            'edit' => Pages\EditEducationArticle::route('/{record}/edit'),
        ];
    }
}
