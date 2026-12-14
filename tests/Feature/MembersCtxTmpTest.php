<?php

namespace Tests\Feature;

use App\Filament\Resources\StaticPages\Pages\EditStaticPage;
use App\Models\Member;
use App\Models\Page;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

class MembersCtxTmpTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        DB::beginTransaction();
        Filament::setCurrentPanel(Filament::getPanel('backoffice'));
        $this->actingAs(User::first());
    }

    protected function tearDown(): void { DB::rollBack(); parent::tearDown(); }

    public function test_members_in_context(): void
    {
        foreach (Page::pluck('slug') as $slug) {
            $this->get(route('page', $slug))->assertOk();
        }

        // Président : fiche sous la photo + signature + équipe cliquable
        $this->get(route('page', 'mot-du-president'))
            ->assertSee('class="upac-pg-facts upac-reveal is-under-portrait', false)
            ->assertSee('origine de la vision panafricaine', false)
            ->assertSee('class="upac-pg-signature', false)
            ->assertSee("L'équipe de direction qui l'accompagne")
            ->assertSee('Voir la fiche de C.T Jules NAMULI MUGARUKA', false);

        // Historique : bloc portrait du Promoteur
        $this->get(route('page', 'historique'))->assertSee('upac-pg-profile', false)->assertSee('MAKIALA MATOMA William');

        // Une modification de la fiche du membre se répercute partout
        Member::where('slug', 'william-makiala')->update(['country' => 'RD Congo', 'headline' => 'Accroche de test PCA']);
        foreach (['mot-du-president', 'historique', 'a-propos', 'organisation-administrative'] as $slug) {
            $this->get(route('page', $slug))->assertSee('Accroche de test PCA');
        }
        $this->get(route('page', 'mot-du-president'))->assertSee('RD Congo');

        // Options du bloc message : sans fiche ni signature
        $page = Page::where('slug', 'mot-du-recteur')->first();
        $sections = $page->sections;
        $sections[0]['data']['show_profile'] = false;
        $sections[0]['data']['signature'] = false;
        $page->update(['sections' => $sections]);
        $html = $this->get(route('page', 'mot-du-recteur'))->getContent();
        $this->assertStringNotContainsString('class="upac-pg-facts upac-reveal is-under-portrait', $html);
        $this->assertStringNotContainsString('class="upac-pg-signature', $html);

        // L'éditeur charge et enregistre les pages avec les nouveaux blocs
        foreach (['historique', 'mot-du-president'] as $slug) {
            $record = Page::where('slug', $slug)->first();
            $edit = Livewire::test(EditStaticPage::class, ['record' => $record->getRouteKey()])->assertOk();
            $types = collect($edit->get('data.sections'))->pluck('type')->all();
            $this->assertContains($slug === 'historique' ? 'profile' : 'people', $types);
            $edit->call('save')->assertHasNoFormErrors();
        }
        $this->get(route('page', 'historique'))->assertOk()->assertSee('upac-pg-profile', false);
    }
}
