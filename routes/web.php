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
Route::get('/{subCategory}/{slug}', SinglePostPage::class)->name('single-post');


// Webhook FlexPay (Désactiver la protection CSRF dans bootstrap/app.php pour cette route)
Route::post('/flexpay/callback', [FlexPayController::class, 'handleCallback'])->name('flexpay.callback');

// Redirections de paiement Carte
Route::get('/flexpay/approve', [FlexPayController::class, 'approve'])->name('flexpay.approve');
Route::get('/flexpay/cancel', [FlexPayController::class, 'cancel'])->name('flexpay.cancel');
Route::get('/flexpay/decline', [FlexPayController::class, 'decline'])->name('flexpay.decline');
Route::redirect('/evaluation-jour1', 'https://docs.google.com/forms/d/e/1FAIpQLSf2Vblhd6p9rC2_BVKkaOs7BiGWjr_i2YqsDE5Bsx2po1T4Eg/viewform?usp=sharing&ouid=102458774941756093843', 301)->name('evaluation-jour1');
Route::redirect('/evaluation-jour2', 'https://docs.google.com/forms/d/e/1FAIpQLSfKYPL_VbQgtcuqlpZzT6ORHpToiBpIw5TAJcPkEwpv5HLbCQ/viewform?usp=sharing&ouid=102458774941756093843', 301)->name('evaluation-jour2');
Route::redirect('/evaluation-jour3', 'https://docs.google.com/forms/d/e/1FAIpQLSezjHreAu-n2mmEh7Rll9F9GLhHW8PgOV8PjE7MdGV7195TUA/viewform?usp=sharing&ouid=102458774941756093843', 301)->name('evaluation-jour3');