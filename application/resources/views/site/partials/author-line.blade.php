{{-- Plan 154 (S3, 15/12/2026) : le nom de l'auteur sur les pages de méthode et de réalisations, avec un lien vers sa page.
     Paramètre : $prefix (« Conçu par », « Conçue par », « Méthode conçue par »…). La formule d'identité ne change jamais. --}}
<p class="author-line">{{ $prefix }} <a href="{{ route('pages.sasha') }}">{{ \App\Support\FounderProfile::NAME }}</a>{{ \Illuminate\Support\Str::after(\App\Support\FounderProfile::FORMULA, \App\Support\FounderProfile::NAME) }}.</p>
