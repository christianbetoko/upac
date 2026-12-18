{{-- Fiche Google (schema.org) : nom, logo, adresse, téléphone et réseaux de l'université, lus dans le backoffice. --}}
@php
    $schemaEnterprise = \App\Models\Enterprise::current();
    $schema = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'CollegeOrUniversity',
        'name' => 'Université Panafricaine du Congo',
        'alternateName' => 'U.PA.C',
        'url' => url('/'),
        'logo' => $schemaEnterprise?->logo_without_bg ? asset('storage/' . $schemaEnterprise->logo_without_bg) : asset('assets/images/logo.png'),
        'slogan' => 'Élitisme, Innovation, Épanouissement',
        'foundingDate' => '2010-01-07',
        'email' => $schemaEnterprise?->email,
        'telephone' => $schemaEnterprise?->phones()[0] ?? null,
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'N°01, rue Mpese, quartier Dumez',
            'addressLocality' => 'Mont-Ngafula, Kinshasa',
            'addressCountry' => 'CD',
        ],
        'geo' => $schemaEnterprise?->latitude && $schemaEnterprise?->longitude
            ? ['@type' => 'GeoCoordinates', 'latitude' => (float) $schemaEnterprise->latitude, 'longitude' => (float) $schemaEnterprise->longitude]
            : null,
        'sameAs' => rescue(fn () => \App\Models\Social::pluck('url')->filter()->values()->all(), [], false) ?: null,
    ]);
@endphp
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
