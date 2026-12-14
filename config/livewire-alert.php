<?php

/*
 * Réglages par défaut de toutes les alertes LivewireAlert du site (SweetAlert2).
 * Le style « UPAC » est défini dans resources/views/partials/upac-alerts.blade.php.
 * Options disponibles : https://sweetalert2.github.io/#configuration
 */

use Jantinnerezo\LivewireAlert\Enums\Position;

return [
    'position' => Position::Center,
    'timer' => 6000,
    'timerProgressBar' => true,
    'toast' => false,
    'text' => null,
    'confirmButtonText' => 'Compris',
    'cancelButtonText' => 'Annuler',
    'denyButtonText' => 'Non',
    'showCancelButton' => false,
    'showConfirmButton' => true,
    'showCloseButton' => true,
    'closeButtonAriaLabel' => 'Fermer',
    'backdrop' => true,
    'buttonsStyling' => false,
    'heightAuto' => false,
    'scrollbarPadding' => false,
    'returnFocus' => false,
    'customClass' => [
        'container' => 'upac-swal-wrap',
        'popup' => 'upac-swal',
        'title' => 'upac-swal-title',
        'htmlContainer' => 'upac-swal-text',
        'icon' => 'upac-swal-icon',
        'actions' => 'upac-swal-actions',
        'confirmButton' => 'upac-swal-btn',
        'cancelButton' => 'upac-swal-btn is-ghost',
        'denyButton' => 'upac-swal-btn is-ghost',
        'closeButton' => 'upac-swal-close',
        'timerProgressBar' => 'upac-swal-progress',
    ],
    'showClass' => ['popup' => 'upac-swal-in', 'backdrop' => 'swal2-backdrop-show'],
    'hideClass' => ['popup' => 'upac-swal-out', 'backdrop' => 'swal2-backdrop-hide'],
];
