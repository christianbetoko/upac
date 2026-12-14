<?php

namespace App\Filament\Resources\Newsletters;

use App\Filament\Resources\Newsletters\Pages\CreateNewsletter;
use App\Filament\Resources\Newsletters\Pages\EditNewsletter;
use App\Filament\Resources\Newsletters\Pages\ListNewsletters;
use App\Mail\NewsletterMail;
use App\Models\Newsletter;
use App\Models\NewsletterSubscriber;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\HtmlString;
use UnitEnum;

class NewsletterResource extends Resource
{
    protected static ?string $model = Newsletter::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-envelope-open';

    protected static ?string $pluralModelLabel = 'Lettres d\'information';
    protected static ?string $modelLabel = 'Lettre d\'information';
    protected static string | UnitEnum | null $navigationGroup = 'Newsletter';
    protected static ?int $navigationSort = 1;
    protected static ?string $recordTitleAttribute = 'subject';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Contenu de la lettre')
                ->description(fn () => 'Elle sera envoyée aux ' . NewsletterSubscriber::confirmed()->count() . ' abonné(s) confirmé(s).')
                ->schema([
                    Forms\Components\TextInput::make('subject')
                        ->label('Objet de l\'email')
                        ->placeholder('Ex : Rentrée 2026-2027 : tout ce qu\'il faut savoir')
                        ->required()
                        ->maxLength(150),
                    Forms\Components\TextInput::make('preheader')
                        ->label('Texte d\'aperçu (facultatif)')
                        ->helperText('Court texte affiché après l\'objet dans la boîte de réception.')
                        ->maxLength(150),
                    Forms\Components\RichEditor::make('content')
                        ->label('Message')
                        ->required()
                        ->toolbarButtons(['bold', 'italic', 'underline', 'link', 'h2', 'h3', 'bulletList', 'orderedList', 'blockquote', 'undo', 'redo'])
                        ->columnSpanFull(),
                    Forms\Components\Toggle::make('include_latest')
                        ->label('Ajouter automatiquement les derniers articles, événements à venir et communiqués')
                        ->default(true),
                ])
                ->disabled(fn (?Newsletter $record) => $record && ! $record->isDraft()),
        ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('subject')
                    ->label('Objet')
                    ->searchable()
                    ->wrap()
                    ->description(fn (Newsletter $record) => $record->preheader),
                Tables\Columns\TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'sent' => 'success',
                        'sending' => 'warning',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state) => Newsletter::STATUSES[$state] ?? $state),
                Tables\Columns\TextColumn::make('recipients_count')
                    ->label('Destinataires')
                    ->numeric(),
                Tables\Columns\TextColumn::make('sent_at')
                    ->label('Envoyée le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->placeholder('—'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Créée le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                static::previewAction(),
                static::testAction(),
                static::sendAction(),
                Action::make('duplicate')
                    ->label('Dupliquer')
                    ->icon('heroicon-o-document-duplicate')
                    ->color('gray')
                    ->visible(fn (Newsletter $record) => ! $record->isDraft())
                    ->action(function (Newsletter $record) {
                        $copy = $record->replicate(['status', 'recipients_count', 'sent_at']);
                        $copy->fill(['status' => 'draft', 'recipients_count' => 0, 'user_id' => auth()->id()])->save();

                        return redirect(static::getUrl('edit', ['record' => $copy]));
                    }),
                EditAction::make()->visible(fn (Newsletter $record) => $record->isDraft()),
                DeleteAction::make(),
            ]);
    }

    /** Aperçu de l'email tel que le recevront les abonnés. */
    public static function previewAction(): Action
    {
        return Action::make('preview')
            ->label('Aperçu')
            ->icon('heroicon-o-eye')
            ->color('gray')
            ->modalHeading(fn (Newsletter $record) => 'Aperçu : ' . $record->subject)
            ->modalWidth('4xl')
            ->modalSubmitAction(false)
            ->modalCancelActionLabel('Fermer')
            ->modalContent(fn (Newsletter $record) => new HtmlString(
                '<iframe srcdoc="' . e((new NewsletterMail($record))->render()) . '" style="width:100%;height:70vh;border:0;border-radius:12px;background:#F6F4EE"></iframe>'
            ));
    }

    /** Envoi d'un exemplaire de test (immédiat, sans passer par la file d'attente). */
    public static function testAction(): Action
    {
        return Action::make('test')
            ->label('Envoyer un test')
            ->icon('heroicon-o-beaker')
            ->color('info')
            ->schema([
                Forms\Components\TextInput::make('email')
                    ->label('Adresse de test')
                    ->email()
                    ->required()
                    ->default(fn () => auth()->user()?->email),
            ])
            ->action(function (Newsletter $record, array $data) {
                try {
                    Mail::to($data['email'])->sendNow(new NewsletterMail($record));
                    Notification::make()->title('Email de test envoyé à ' . $data['email'])->success()->send();
                } catch (\Throwable $e) {
                    Notification::make()->title('Échec de l\'envoi du test')->body($e->getMessage())->danger()->send();
                }
            });
    }

    /** Envoi à tous les abonnés confirmés. */
    public static function sendAction(): Action
    {
        return Action::make('send')
            ->label('Envoyer aux abonnés')
            ->icon('heroicon-o-paper-airplane')
            ->color('success')
            ->visible(fn (Newsletter $record) => $record->isDraft())
            ->requiresConfirmation()
            ->modalHeading('Envoyer cette lettre ?')
            ->modalDescription(fn () => 'Elle partira vers ' . NewsletterSubscriber::confirmed()->count() . ' abonné(s) confirmé(s). Cette action est définitive.')
            ->modalSubmitActionLabel('Oui, envoyer')
            ->action(function (Newsletter $record) {
                if (NewsletterSubscriber::confirmed()->doesntExist()) {
                    Notification::make()->title('Aucun abonné confirmé pour le moment')->warning()->send();

                    return;
                }

                $count = $record->sendToSubscribers();
                Notification::make()
                    ->title("Envoi lancé vers {$count} abonné(s)")
                    ->body('Les emails partent progressivement en arrière-plan.')
                    ->success()
                    ->send();
            });
    }

    public static function getPages(): array
    {
        return [
            'index' => ListNewsletters::route('/'),
            'create' => CreateNewsletter::route('/create'),
            'edit' => EditNewsletter::route('/{record}/edit'),
        ];
    }
}
