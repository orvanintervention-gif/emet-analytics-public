<button class="emet-chat-launcher" type="button" data-emet-chat-open aria-haspopup="dialog" aria-controls="emet-assistant-dialog" aria-label="Ouvrir l’assistant ÉMET" title="Ouvrir l’assistant ÉMET">
    <span class="emet-chat-launcher-mark" aria-hidden="true"><img src="{{ asset('images/emet-assistant-robot-160.png') }}" alt="" width="160" height="181"></span>
    <span class="emet-chat-launcher-copy"><small>Une question ?</small><strong>Assistant ÉMET</strong></span>
    <span class="emet-chat-launcher-arrow" aria-hidden="true">↗</span>
</button>

<dialog class="emet-chat-dialog" id="emet-assistant-dialog" data-emet-chat-dialog
    data-message-url="{{ url('/assistant-emet/messages') }}"
    data-history-url="{{ url('/assistant-emet/historique') }}"
    data-handoff-url="{{ url('/assistant-emet/transmettre') }}"
    data-fallback-url="{{ route('requests.create.project') }}"
    aria-labelledby="emet-chat-title" aria-describedby="emet-chat-description">
    <div class="emet-chat-shell">
        <header class="emet-chat-header">
            <span class="emet-chat-identity-mark" aria-hidden="true"><img src="{{ asset('images/emet-assistant-robot-160.png') }}" alt="" width="160" height="181"></span>
            <span class="emet-chat-identity"><strong id="emet-chat-title">Assistant ÉMET</strong><small id="emet-chat-description">Conseil sur nos solutions numériques</small></span>
            <button class="emet-chat-close" type="button" data-emet-chat-close aria-label="Fermer l’assistant">×</button>
        </header>

        <div class="emet-chat-conversation" data-emet-chat-conversation>
            <div class="emet-chat-feed" data-emet-chat-feed role="log" aria-live="polite" aria-relevant="additions" aria-label="Conversation avec l’assistant ÉMET">
                <div class="emet-chat-welcome" data-emet-chat-welcome>
                    <p class="emet-chat-welcome-kicker">Assistant ÉMET · Intelligence artificielle</p>
                    <h2>Bonjour, je suis l’assistant d’ÉMET.</h2>
                    <p>Expliquez-moi librement ce que vous cherchez à améliorer. Je peux vous présenter les offres, vous aider à clarifier une idée d’application ou préparer les premières pistes de faisabilité. Si vous le souhaitez, je peux ensuite transmettre votre échange à l’équipe pour qu’elle vous recontacte. Mes réponses restent indicatives jusqu’à la validation du projet par l’équipe.</p>
                    <p>Évitez d’inscrire ici des mots de passe, des données de santé ou des informations confidentielles.</p>
                </div>
                <div data-emet-chat-messages></div>
            </div>

            <div class="emet-chat-alert" data-emet-chat-alert role="alert" hidden>
                <p data-emet-chat-alert-text></p>
                <button type="button" data-emet-chat-retry>Réessayer</button>
                <a href="{{ route('requests.create.project') }}">Utiliser le formulaire de projet <span aria-hidden="true">↗</span></a>
            </div>

            <div class="emet-chat-human-handoff" data-emet-chat-handoff-prompt hidden>
                <p>Vous souhaitez une réponse de l’équipe ? Votre échange ne lui est transmis que si vous le demandez.</p>
                <button type="button" data-emet-chat-handoff-open>Demander une réponse humaine <span aria-hidden="true">↗</span></button>
            </div>

            <form class="emet-chat-composer" data-emet-chat-composer>
                <label class="sr-only" for="emet-chat-message">Votre message à l’assistant ÉMET</label>
                <div class="emet-chat-compose-row">
                    <textarea id="emet-chat-message" name="message" rows="1" maxlength="2000" required placeholder="Posez votre question à ÉMET…" aria-describedby="emet-chat-ai-notice"></textarea>
                    <button class="emet-chat-send" type="submit" aria-label="Envoyer le message"><span aria-hidden="true">↑</span></button>
                </div>
                <label class="emet-chat-ai-notice" id="emet-chat-ai-notice"><input type="checkbox" name="ai_notice_accepted" required><span>J’accepte que les messages de cet échange soient transmis à un prestataire externe d’intelligence artificielle afin de générer les réponses. N’inscrivez pas de données sensibles ou confidentielles. <a href="{{ route('pages.privacy') }}">Confidentialité</a>.</span></label>
                <p class="emet-chat-compose-hint">Entrée pour envoyer · Maj + Entrée pour une nouvelle ligne</p>
            </form>
        </div>

        <form class="emet-chat-handoff-form" data-emet-chat-handoff-form data-emet-form="assistant_handoff" hidden>
            <button class="emet-chat-back" type="button" data-emet-chat-handoff-back>← Revenir à la conversation</button>
            <h2>Transmettre votre question à l’équipe.</h2>
            <p>En confirmant ci-dessous, vous demandez à l’équipe de reprendre cet échange et de vous répondre avec les coordonnées indiquées. Cette demande ne constitue pas une commande.</p>
            <div data-emet-chat-handoff-fields>
                <label>Votre nom <span aria-hidden="true">*</span><input name="name" autocomplete="name" required maxlength="120"></label>
                <label>Votre email <span aria-hidden="true">*</span><input name="email" type="email" autocomplete="email" required maxlength="254"></label>
                <label>Votre organisation <span class="emet-chat-optional">facultatif</span><input name="company_name" autocomplete="organization" maxlength="200"></label>
                <div class="emet-chat-hp" aria-hidden="true"><label>Site web<input name="website" tabindex="-1" autocomplete="off"></label></div>
                <label>Préférence de contact <span aria-hidden="true">*</span><select name="preferred_contact" required><option value="Email">Email</option><option value="Appel">Appel</option></select></label>
                <label>Téléphone <span class="emet-chat-optional" data-emet-chat-phone-hint>facultatif</span><input name="phone" type="tel" autocomplete="tel" maxlength="35"></label>
                <label class="emet-chat-contact-consent"><input type="checkbox" name="consent_contact" required><span>J’autorise ÉMET Analytics, activité exploitée par ORVAN INTERVENTION, à utiliser mes coordonnées et cet échange pour répondre à ma demande. <a href="{{ route('pages.privacy') }}">Voir la confidentialité</a>.</span></label>
            </div>
            <div class="emet-chat-handoff-error" data-emet-chat-handoff-error role="alert" hidden></div>
            <button class="emet-chat-handoff-submit" type="button" data-emet-chat-review-open>Vérifier le récapitulatif <span aria-hidden="true">→</span></button>
            <section class="emet-chat-review" data-emet-chat-review hidden aria-labelledby="emet-chat-review-title">
                <p class="emet-chat-review-kicker">Dernière vérification</p>
                <h3 id="emet-chat-review-title" tabindex="-1">Voici ce qui sera transmis.</h3>
                <dl class="emet-chat-review-details">
                    <div><dt>Nom</dt><dd data-emet-chat-review-name></dd></div>
                    <div><dt>Email</dt><dd data-emet-chat-review-email></dd></div>
                    <div><dt>Organisation</dt><dd data-emet-chat-review-company></dd></div>
                    <div><dt>Contact souhaité</dt><dd data-emet-chat-review-contact></dd></div>
                </dl>
                <div class="emet-chat-review-summary"><strong>Votre demande</strong><p data-emet-chat-review-summary-text></p></div>
                <p class="emet-chat-review-note">L’équipe recevra aussi l’échange complet. Un accusé de réception sera envoyé à l’adresse indiquée si le service email est disponible.</p>
                <div class="emet-chat-review-actions">
                    <button class="emet-chat-review-edit" type="button" data-emet-chat-review-edit>Modifier</button>
                    <button class="emet-chat-handoff-submit" type="button" data-emet-chat-handoff-confirm>Confirmer et envoyer <span aria-hidden="true">↗</span></button>
                </div>
            </section>
            <a class="emet-chat-handoff-fallback" href="{{ route('requests.create.project') }}">Utiliser le formulaire de projet</a>
        </form>

        <div class="emet-chat-handoff-success" data-emet-chat-handoff-success data-emet-assistant-lead role="status" hidden>
            <span aria-hidden="true">✓</span>
            <h2 tabindex="-1">Votre demande est enregistrée.</h2>
            <p data-emet-chat-handoff-success-message>Votre demande et votre échange ont été enregistrés. L’équipe pourra vous répondre selon le mode de contact choisi.</p>
            <button type="button" data-emet-chat-close>Fermer</button>
        </div>
    </div>
</dialog>
