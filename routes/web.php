<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\HomePage;
use App\Livewire\BlogPage;
use App\Livewire\ContactPage;
use App\Livewire\FaqPage;
use App\Livewire\AdmissionPage;
use App\Livewire\SinglePostPage;
use App\Livewire\EventPage;
use App\Livewire\EventDetailsPage;
use App\Livewire\CommuniquePage;
use App\Livewire\CommuniqueDetailsPage;
use App\Http\Controllers\CommuniqueController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ProgramController;
use App\Livewire\FilierePage;
use App\Livewire\StaticPage;
use App\Http\Controllers\FlexPayController;


Route::get('/', HomePage::class)->name('home');
//Route::redirect('/', 'https://upac.ac.cd',301)->name('home');
Route::get('/blog', BlogPage::class)->name('blog');
Route::get('/contact', ContactPage::class)->name('contact');
Route::get('/faq', FaqPage::class)->name('faq');
Route::get('/orientation', \App\Livewire\OrientationPage::class)->name('orientation');
Route::get('/carrieres', \App\Livewire\CareersPage::class)->name('careers');
Route::get('/carrieres/{slug}', \App\Livewire\CareerDetailsPage::class)->name('careers.show');
Route::get('/plan-acces', \App\Livewire\AccessPage::class)->name('access');
Route::get('/verification', \App\Livewire\VerificationPage::class)->name('verification');
Route::get('/verification/{code}', \App\Livewire\VerificationPage::class)->middleware('throttle:30,1')->name('verification.show');
Route::get('/admission', AdmissionPage::class)->name('admission');
Route::get('/evenements', EventPage::class)->name('events');
Route::get('/evenements/{slug}', EventDetailsPage::class)->name('event-details');
Route::get('/evenements/{slug}/document', [EventController::class, 'document'])->name('event-document');
Route::get('/evenements/{slug}/agenda.ics', [EventController::class, 'calendar'])->name('event-calendar');
Route::get('/communiques', CommuniquePage::class)->name('communiques');
Route::get('/communiques/{slug}', CommuniqueDetailsPage::class)->name('communique-details');
Route::get('/communiques/{slug}/telecharger', [CommuniqueController::class, 'download'])->name('communique-download');
Route::get('/formations/{slug}', FilierePage::class)->name('filiere');
Route::get('/newsletter/confirmer/{token}', \App\Livewire\NewsletterPage::class)->name('newsletter.confirm');
Route::get('/newsletter/desinscription/{token}', \App\Livewire\NewsletterPage::class)->name('newsletter.unsubscribe');
Route::get('/universite/{slug}', StaticPage::class)->name('page');
Route::get('/formations/parcours/{slug}/brochure', [ProgramController::class, 'document'])->name('program-document');
// ---------- Médiathèque ----------
Route::prefix('medias')->name('media.')->group(function () {
    Route::get('/photos', \App\Livewire\Media\PhotoGalleryPage::class)->name('photos');
    Route::get('/photos/{slug}', \App\Livewire\Media\AlbumPage::class)->name('album');
    Route::get('/videos', \App\Livewire\Media\VideoGalleryPage::class)->name('videos');
    Route::get('/ressources-de-marque', \App\Livewire\Media\BrandPage::class)->name('brand');
    Route::get('/ressources-de-marque/{asset}/telecharger', [\App\Http\Controllers\MediaController::class, 'brandAsset'])->name('brand.download');
    // « revues » et non « publications » : l'hébergeur bloque toute URL contenant « publication »
    Route::get('/revues', \App\Livewire\Media\PublicationsPage::class)->name('publications');
    Route::get('/revues/{slug}', \App\Livewire\Media\PublicationPage::class)->name('publication');
    Route::get('/revues/{slug}/telecharger', [\App\Http\Controllers\MediaController::class, 'publication'])->name('publication.download');
    Route::get('/podcasts', \App\Livewire\Media\PodcastsPage::class)->name('podcasts');
    Route::get('/podcasts/{slug}', \App\Livewire\Media\PodcastPage::class)->name('podcast');
});

// Collecte des programmes de cours auprès des filières (lien privé envoyé par l'administration)
Route::get('/collecte-programme/{token}', \App\Livewire\ProgramRequestPage::class)->middleware('throttle:60,1')->name('program-request');

// Plan du site (page lisible) et sitemap.xml (moteurs de recherche)
Route::get('/plan-du-site', \App\Livewire\SitemapPage::class)->name('sitemap');
Route::get('/sitemap.xml', [\App\Http\Controllers\SitemapController::class, 'xml'])->name('sitemap.xml');

// Redirections de paiement Carte (avant la route générique des articles, qui les intercepterait)
Route::get('/flexpay/approve', [FlexPayController::class, 'approve'])->name('flexpay.approve');
Route::get('/flexpay/cancel', [FlexPayController::class, 'cancel'])->name('flexpay.cancel');
Route::get('/flexpay/decline', [FlexPayController::class, 'decline'])->name('flexpay.decline');

Route::get('/{subCategory}/{slug}', SinglePostPage::class)->name('single-post');


// Webhook FlexPay (Désactiver la protection CSRF dans bootstrap/app.php pour cette route)
Route::post('/flexpay/callback', [FlexPayController::class, 'handleCallback'])->middleware('throttle:120,1')->name('flexpay.callback');

// Reçu PDF d'un paiement confirmé (lien signé : impossible à deviner ou modifier)
Route::get('/paiements/recu/{payment}', [FlexPayController::class, 'receipt'])->middleware(['signed', 'throttle:30,1'])->name('payments.receipt');

Route::redirect('/evaluation-jour1', 'https://docs.google.com/forms/d/e/1FAIpQLSf2Vblhd6p9rC2_BVKkaOs7BiGWjr_i2YqsDE5Bsx2po1T4Eg/viewform?usp=sharing&ouid=102458774941756093843', 301)->name('evaluation-jour1');
Route::redirect('/evaluation-jour2', 'https://docs.google.com/forms/d/e/1FAIpQLSfKYPL_VbQgtcuqlpZzT6ORHpToiBpIw5TAJcPkEwpv5HLbCQ/viewform?usp=sharing&ouid=102458774941756093843', 301)->name('evaluation-jour2');
Route::redirect('/evaluation-jour3', 'https://docs.google.com/forms/d/e/1FAIpQLSezjHreAu-n2mmEh7Rll9F9GLhHW8PgOV8PjE7MdGV7195TUA/viewform?usp=sharing&ouid=102458774941756093843', 301)->name('evaluation-jour3');