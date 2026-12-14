{{-- A5 : source déclarée (facultative) et paramètres UTM de la page du formulaire. Aucun traceur, aucun stockage dans le navigateur. --}}
@php
    $emetSourceOptions = ['LinkedIn', 'ComeUp', 'Codeur', 'Google', 'Les Foliweb', 'Malt', 'Réseau local ou événement', 'Recommandation', 'Autre'];
@endphp
<div class="form-grid request-source-field">
    <label class="field-full">Comment nous avez-vous connus ? <span class="form-optional">(facultatif)</span>
        <select name="heard_from">
            <option value="">Je préfère ne pas répondre</option>
            @foreach ($emetSourceOptions as $emetSourceOption)
                <option value="{{ $emetSourceOption }}" @selected(old('heard_from') === $emetSourceOption)>{{ $emetSourceOption }}</option>
            @endforeach
        </select>
    </label>
    @foreach (['utm_source', 'utm_medium', 'utm_campaign'] as $emetUtmKey)
        @php $emetUtmValue = request()->query($emetUtmKey, old($emetUtmKey)); @endphp
        @if (is_string($emetUtmValue) && preg_match('/^[A-Za-z0-9._-]{1,60}$/', $emetUtmValue))
            <input type="hidden" name="{{ $emetUtmKey }}" value="{{ $emetUtmValue }}">
        @endif
    @endforeach
</div>
