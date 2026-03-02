<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategoryResource\Pages;
use App\Models\Category;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Filament\Forms\Components\FileUpload;

use Filament\Tables\Actions\BulkAction;
use Illuminate\Database\Eloquent\Collection;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->required()
                    ->live(onBlur: true) // تحديث عند مغادرة الحقل
                    ->afterStateUpdated(function (callable $set, $state) {
                        $set('slug', Str::slug($state));
                    }),
                TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true),
                Select::make('parent_id')
                    ->label('Parent Category')
                    ->relationship('parent', 'name')
                    ->placeholder('None'),
                \Filament\Forms\Components\Toggle::make('is_active')
                    ->default(true),
                \Filament\Forms\Components\TextInput::make('order')
                    ->numeric()
                    ->default(0),

                FileUpload::make('icon')
                    ->label('أيقونة التصنيف')
                    ->image()
                    ->avatar() // هذه هي الميثود الصحيحة في V3 للمعاينة الدائرية الفخمة
                    ->imageEditor() // تتيح لك قص الصورة وتعديلها قبل الحفظ
                    ->directory('categories-icons')
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\ImageColumn::make('icon')
                    ->label('الأيقونة')
                    ->circular(), // عرض دائري
                Tables\Columns\TextColumn::make('name'),
                // Tables\Columns\TextColumn::make('parent.name')->label('Parent'),
                // Tables\Columns\IconColumn::make('is_active')->boolean(),
                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('تفعيل/تعطيل'),

                Tables\Columns\TextColumn::make('parent.name')
                    ->label('التصنيف الرئيسي'),
            ])
            ->recordUrl(null)
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // 1. إجراء تعطيل التصنيفات المختارة
                    Tables\Actions\BulkAction::make('set_active_status')
                        ->label('تغيير حالة التفعيل')
                        ->icon('heroicon-o-check-circle')
                        ->form([
                            \Filament\Forms\Components\Select::make('status')
                                ->label('الحالة الجديدة')
                                ->options([
                                    1 => 'تفعيل',
                                    0 => 'تعطيل',
                                ])
                                ->required(),
                        ])
                        ->action(function (\Illuminate\Database\Eloquent\Collection $records, array $data): void {
                            $records->each->update(['is_active' => $data['status']]);
                        })
                        ->deselectRecordsAfterCompletion(),

                    // 2. إجراء تغيير التصنيف الرئيسي للمختارين مرة واحدة
                    BulkAction::make('changeParent')
                        ->label('تغيير التصنيف الرئيسي')
                        ->icon('heroicon-o-folder-plus')
                        ->form([
                            Select::make('parent_id')
                                ->label('اختر التصنيف الرئيسي الجديد')
                                ->relationship('parent', 'name')
                                ->placeholder('None (سيصبح تصنيف أساسي)'),
                        ])
                        ->action(function (Collection $records, array $data): void {
                            $records->each->update(['parent_id' => $data['parent_id']]);
                        })
                        ->deselectRecordsAfterCompletion(), // إلغاء التحديد بعد الانتهاء
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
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
            'index' => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategory::route('/create'),
            'edit' => Pages\EditCategory::route('/{record}/edit'),
        ];
    }
}
