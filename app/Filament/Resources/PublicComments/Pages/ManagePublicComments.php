<?php

namespace App\Filament\Resources\PublicComments\Pages;

use App\Filament\Resources\PublicComments\PublicCommentResource;
use Filament\Resources\Pages\ManageRecords;

class ManagePublicComments extends ManageRecords
{
    protected static string $resource = PublicCommentResource::class;

    protected ?string $subheading = 'Les commentaires envoyés par les visiteurs n\'apparaissent sur le site qu\'après avoir été publiés ici. Vous pouvez corriger un commentaire, y répondre au nom de l\'UPAC ou le refuser. L\'email de l\'auteur n\'est jamais affiché.';
}
