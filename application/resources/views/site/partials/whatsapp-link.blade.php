{{-- Bouton WhatsApp : affiché si un numéro est réglé (config/emet.php), avec un message prérempli sobre. --}}
@php
    $whatsappDigits = preg_replace('/\D/', '', (string) config('emet.whatsapp_number'));
    $whatsappMessage = trim((string) config('emet.whatsapp_message'));
@endphp
@if ($whatsappDigits !== '')
    <a class="button button-text emet-whatsapp" href="https://wa.me/{{ $whatsappDigits }}{{ $whatsappMessage !== '' ? '?text='.rawurlencode($whatsappMessage) : '' }}" target="_blank" rel="noopener" data-emet-cta="whatsapp">Écrire sur WhatsApp</a>
@endif
