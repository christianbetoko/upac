<?php

namespace App\Filament\Resources\Diplomas;

use App\Filament\Resources\Diplomas\Pages\CreateDiploma;
use App\Filament\Resources\Diplomas\Pages\EditDiploma;
use App\Filament\Resources\Diplomas\Pages\ListDiplomas;
use App\Filament\Support\LookupField;
use App\Models\Diploma;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;
use UnitEnum;

/** Registre des diplômes et attestations : chaque document reçoit un code et un QR code de vérification. */
class DiplomaResource extends Resource
{
    protected static ?string $model = Diploma::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-shield-check';

    protected static string|UnitEnum|null $navigationGroup = 'Scolarité';

    protected static ?string $navigationLabel = 'Diplômes & attestations';

    protected static ?string $modelLabel = 'document';

    protected static ?string $pluralModelLabel = 'Diplômes et attestations vérifiables';

    protected static ?string $recordTitleAttribute = 'holder_name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Document')->columns(2)->schema([
                LookupField::select('document_type', 'document_type')->label('Type de document')->required(),
                Forms\Components\TextInput::make('code')->label('Code de vérification')
                    ->helperText('Généré automatiquement à l\'enregistrement. À imprimer sur le document avec le QR code.')
                    ->disabled()->dehydrated(false)->visibleOn('edit'),
                Forms\Components\TextInput::make('holder_name')->label('Nom complet du titulaire')->required()->maxLength(160),
                Forms\Components\TextInput::make('student_number')->label('Matricule (facultatif)')->maxLength(60),
                LookupField::select('degree', 'program_degree')->label('Niveau (facultatif)'),
                Forms\Components\TextInput::make('program_title')->label('Intitulé exact (tel qu\'imprimé)')
                    ->placeholder('Licence en Génie Informatique')->required()->maxLength(200),
                Forms\Components\Select::make('department_id')->label('Filière')->relationship('department', 'name')->searchable()->preload(),
                Forms\Components\TextInput::make('mention')->label('Mention / grade (facultatif)')->placeholder('Distinction')->maxLength(120),
                Forms\Components\TextInput::make('academic_year')->label('Année académique')->placeholder('2024-2025')->maxLength(20),
                Forms\Components\DatePicker::make('issued_at')->label('Date de délivrance')->required()->native(false)->displayFormat('d/m/Y'),
            ]),
            Section::make('Statut')->columns(2)->schema([
                Forms\Components\Select::make('status')->label('Statut')->options(Diploma::STATUSES)->default('valid')->required()->native(false)->live(),
                Forms\Components\TextInput::make('revoked_reason')->label('Motif de l\'annulation')
                    ->visible(fn (Get $get) => $get('status') === 'revoked')->required(fn (Get $get) => $get('status') === 'revoked')->maxLength(255),
                Forms\Components\Textarea::make('notes')->label('Notes internes (jamais affichées sur le site)')->rows(2)->columnSpanFull(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('code')->label('Code')->fontFamily(\Filament\Support\Enums\FontFamily::Mono)->copyable()->searchable(),
                Tables\Columns\TextColumn::make('holder_name')->label('Titulaire')->searchable()->weight('bold')
                    ->description(fn (Diploma $r) => $r->student_number),
                Tables\Columns\TextColumn::make('program_title')->label('Intitulé')->searchable()->wrap()
                    ->description(fn (Diploma $r) => $r->typeLabel()),
                Tables\Columns\TextColumn::make('issued_at')->label('Délivré le')->date('d/m/Y')->sortable(),
                Tables\Columns\TextColumn::make('status')->label('Statut')->badge()
                    ->formatStateUsing(fn (string $state) => Diploma::STATUSES[$state] ?? $state)
                    ->color(fn (string $state) => $state === 'valid' ? 'success' : 'danger'),
                Tables\Columns\TextColumn::make('checks_count')->label('Vérifications')->sortable()
                    ->description(fn (Diploma $r) => $r->last_checked_at?->diffForHumans()),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')->label('Statut')->options(Diploma::STATUSES),
                LookupField::filter('document_type', 'document_type')->label('Type'),
                Tables\Filters\SelectFilter::make('department_id')->label('Filière')->relationship('department', 'name'),
            ])
            ->recordActions([
                Action::make('qr')->label('QR code')->icon('heroicon-o-qr-code')->color('gray')
                    ->modalHeading(fn (Diploma $r) => 'QR code de vérification : ' . $r->code)
                    ->modalContent(fn (Diploma $r) => new HtmlString(
                        '<div style="text-align:center">' . $r->qrSvg(240)
                        . '<p style="margin-top:12px;font-family:monospace;font-size:18px;font-weight:700">' . e($r->code) . '</p>'
                        . '<p style="font-size:13px;opacity:.7;word-break:break-all">' . e($r->verificationUrl()) . '</p>'
                        . '<p style="font-size:13px;opacity:.7;margin-top:8px">À imprimer sur le document : le QR code et le code permettent à tout employeur de vérifier son authenticité.</p></div>'
                    ))
                    ->modalSubmitActionLabel('Télécharger le QR code (SVG)')
                    ->action(fn (Diploma $r) => response()->streamDownload(fn () => print ($r->qrSvg(600)), 'qr-' . $r->code . '.svg', ['Content-Type' => 'image/svg+xml'])),
                EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDiplomas::route('/'),
            'create' => CreateDiploma::route('/create'),
            'edit' => EditDiploma::route('/{record}/edit'),
        ];
    }
}
