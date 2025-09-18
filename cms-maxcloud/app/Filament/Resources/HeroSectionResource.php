<?php

namespace App\Filament\Resources;

    use App\Filament\Resources\HeroSectionResource\Pages;
    use App\Models\HeroSection;
    use Filament\Forms;
    use Filament\Forms\Form;
    use Filament\Resources\Resource;
    use Filament\Tables;
    use Filament\Tables\Table;

    class HeroSectionResource extends Resource
    {
        protected static ?string $model = HeroSection::class;

        protected static ?string $navigationIcon = 'heroicon-o-photo';
        protected static ?string $navigationGroup = 'Menu Utama';
        protected static ?string $navigationLabel = 'Hero Section';

        public static function form(Form $form): Form
        {
            return $form
                ->schema([
                    Forms\Components\Section::make('Konten Utama')
                        ->columns(2)
                        ->schema([
                            Forms\Components\TextInput::make('tag')
                                ->label('Tag Kecil (Opsional)')
                                ->placeholder('#1 Cloud Hosting Indonesia'),
                            Forms\Components\Toggle::make('is_active')
                                ->label('Jadikan Aktif?')
                                ->helperText('Hanya satu hero section yang boleh aktif dalam satu waktu.')
                                ->required(),
                            Forms\Components\TextInput::make('title')
                                ->label('Judul Utama')
                                ->required()
                                ->columnSpanFull(),
                            Forms\Components\Textarea::make('subtitle')
                                ->label('Sub Judul / Deskripsi')
                                ->required()
                                ->columnSpanFull(),
                        ]),
                    Forms\Components\Section::make('Tombol Aksi')
                        ->columns(2)
                        ->schema([
                            Forms\Components\TextInput::make('button_text_1')
                                ->label('Teks Tombol Utama'),
                            Forms\Components\TextInput::make('button_link_1')
                                ->label('Link Tombol Utama (e.g., /harga)'),
                            Forms\Components\TextInput::make('button_text_2')
                                ->label('Teks Tombol Sekunder'),
                            Forms\Components\TextInput::make('button_link_2')
                                ->label('Link Tombol Sekunder (e.g., #)'),
                        ]),
                    Forms\Components\Section::make('Media')
                        ->schema([
                            Forms\Components\FileUpload::make('image_path')
                                ->label('Gambar Ilustrasi')
                                ->image()
                                ->directory('hero-images')
                                ->required(),
                        ]),
                ]);
        }

        public static function table(Table $table): Table
        {
            return $table
                ->columns([
                    Tables\Columns\TextColumn::make('title')->searchable(),
                    Tables\Columns\IconColumn::make('is_active')->boolean(),
                    Tables\Columns\TextColumn::make('created_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
                ])
                ->filters([
                    //
                ])
                ->actions([
                    Tables\Actions\EditAction::make(),
                ])
                ->bulkActions([
                    Tables\Actions\BulkActionGroup::make([
                        Tables\Actions\DeleteBulkAction::make(),
                    ]),
                ]);
        }

        public static function getPages(): array
        {
            return [
                'index' => Pages\ListHeroSections::route('/'),
                'create' => Pages\CreateHeroSection::route('/create'),
                'edit' => Pages\EditHeroSection::route('/{record}/edit'),
            ];
        }
    }
    
