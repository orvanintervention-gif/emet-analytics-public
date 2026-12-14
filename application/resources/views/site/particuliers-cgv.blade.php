@extends('layouts.site')

{{-- CGV ÉMET Particuliers : texte de la partie 10 du dossier 161, avec les décisions de Sasha du 30/11 (statut SASU, médiateur « en cours de désignation »)
     et du 01/12/2026 (une seule offre sur mesure de 290 à 590 € sur devis au prix ferme, tarif de lancement de 190 à 390 € du 01/12/2026
     au 01/03/2027 contre un témoignage honnête facultatif, 30 jours de questions par e-mail, aucun abonnement). --}}
@php($vat = 'TVA non applicable, art. 293 B du CGI')

@push('head')
    <link rel="stylesheet" href="{{ asset('css/particuliers.css') }}?v=20261201-1">
@endpush

@section('content')
<main id="contenu" class="content-page part-terms">
    <section class="page-hero shell">
        <p class="eyebrow">ÉMET Particuliers</p>
        <h1>Conditions générales de vente : ÉMET Particuliers</h1>
        <p class="page-lead">Version du 1<sup>er</sup> décembre 2026. Ces conditions valent pour les consommateurs. Une personne qui commande pour son activité professionnelle reçoit un devis professionnel ÉMET.</p>
        <p><a class="inline-link" href="{{ route('particuliers') }}">Retour à la présentation d’ÉMET Particuliers</a> · <a class="inline-link" href="#formulaire-retractation">Formulaire de rétractation</a></p>
    </section>

    <article class="section shell part-terms-body">
        <h2>Article 1 · Identité du professionnel</h2>
        <p>Les présentes conditions sont proposées par <strong>ORVAN INTERVENTION</strong>, SASU au capital de 100 €, dont le siège est au 16 rue Paul Rougiers, 83170 Tourves (France), immatriculée sous le SIREN 105 379 374 (SIRET 105 379 374 00017, RCS Draguignan), représentée par Sasha Bellalou. Elle exploite l’activité numérique <strong>ÉMET Analytics</strong>. Contact : <a href="mailto:contact@emet-analytics.com">contact@emet-analytics.com</a>. TVA non applicable, article 293 B du Code général des impôts.</p>
        <p>Ci-après « ÉMET ». Le client est désigné « vous ».</p>

        <h2>Article 2 · Objet et champ d’application</h2>
        <p>Les présentes conditions régissent la vente à distance des prestations « ÉMET Particuliers » à toute personne physique majeure qui agit <strong>pour des besoins non professionnels</strong> (un consommateur). Elles ne s’appliquent pas à une personne qui commande pour son activité professionnelle : un devis professionnel est alors établi.</p>
        <p>La prestation consiste à installer et régler sur votre propre matériel, par défaut par prise en main à distance sécurisée partout en France, ou en option sur place à proximité de Tourves (article 6), un environnement d’outils d’intelligence artificielle adapté à vos besoins, et à remettre un guide écrit. Selon ce que vous souhaitez, elle va de l’installation de ce dont vous avez besoin au quotidien jusqu’à la construction, avec vous, d’un environnement complet que vous apprenez à gérer et à faire évoluer seul. Le contenu exact est fixé dans le devis.</p>

        <h2>Article 3 · L’offre sur mesure et son prix</h2>
        <p>ÉMET propose <strong>une seule offre, sur mesure</strong>. Son prix est compris <strong>entre 290 € et 590 €</strong> toutes taxes comprises, <strong>{{ $vat }}</strong>. Il ne dépasse jamais 590 €, quel que soit le nombre d’outils ou d’automatismes installés.</p>
        <p>Après l’appel gratuit, ÉMET vous remet un <strong>devis écrit au prix ferme</strong>, qui décrit ce qui sera installé et ce qui n’est pas inclus. Ce prix ne change pas en cours de prestation. La prestation n’est ni limitée par une durée, ni par un nombre d’outils, et ne comporte <strong>aucun abonnement</strong>.</p>

        <h3>Article 3 bis · Tarif de lancement</h3>
        <p>Du <strong>1<sup>er</sup> décembre 2026 au 1<sup>er</sup> mars 2027</strong> inclus, la même offre sur mesure est proposée <strong>entre 190 € et 390 €</strong> TTC ({{ $vat }}), sans dépasser 390 €, aux premiers clients qui acceptent de partager un <strong>témoignage honnête</strong>. Le devis le précise noir sur blanc : le témoignage est rédigé librement par le client, dans ses mots, critiques comprises ; <strong>aucun avis positif n’est exigé</strong> et le tarif ne dépend pas de son contenu. Le client relit le texte avant publication, qui mentionne l’avantage reçu. Il peut retirer son accord à tout moment ; ÉMET retire alors, sous quinze jours, les supports qu’elle contrôle et ne réclame aucune somme. Le client qui ne souhaite pas donner de témoignage bénéficie de l’offre au prix de l’article 3. Ce tarif ne modifie pas le droit de rétractation (article 8). Les données personnelles liées au témoignage sont traitées selon l’article 12.</p>

        <h2>Article 4 · Commande</h2>
        <p>Avant toute commande, un appel gratuit permet de comprendre vos besoins et de vérifier que l’offre vous convient. Aucun paiement n’est demandé avant votre accord sur le devis. ÉMET peut refuser une commande lorsque l’offre ne convient pas (matériel trop ancien, attente d’un agent qui agit seul sur des comptes bancaires, usage professionnel, etc.).</p>
        <p>Vous recevez par e-mail le devis puis la confirmation de commande : contenu, prix ferme, délai indicatif, conditions de vente, formulaire de rétractation, informations sur la médiation. <strong>Le contrat est conclu lorsque vous confirmez votre commande</strong> (case « j’ai lu et j’accepte les conditions de vente ») <strong>et que vous avez réglé</strong> la somme due à la commande. Vous pouvez corriger une erreur avant de confirmer. Vous recevez une confirmation sur support durable (e-mail).</p>

        <h2>Article 5 · Paiement</h2>
        <p>Le paiement se fait par lien de paiement sécurisé (Qonto) ou virement, selon l’échéancier indiqué sur le devis que vous avez accepté. Aucune somme n’est due avant votre accord sur le devis, et aucun paiement récurrent n’est prélevé.</p>
        <p>ÉMET ne vous demande jamais un numéro de carte par e-mail ou par téléphone. Une facture vous est remise après paiement.</p>

        <h2>Article 6 · Exécution de la prestation</h2>
        <p><strong>Délais.</strong> Le délai indicatif figure sur le devis. Il dépend de ce qui est installé et de vos disponibilités ; il ne modifie pas le prix ferme.</p>
        <p><strong>Séances.</strong> Elles ont lieu à des dates convenues ensemble, selon l’un des deux modes ci-dessous, indiqué sur le devis. Vous pouvez reporter une séance gratuitement en prévenant au moins 24 heures avant. Les séances doivent avoir lieu dans les 3 mois suivant la commande.</p>
        <h3 id="prise-en-main-a-distance">Article 6.1 · Prise en main à distance sécurisée (par défaut, partout en France)</h3>
        <p>Par défaut, partout en France (Var compris), ÉMET configure votre ordinateur par une prise en main à distance, via <strong>Assistance rapide Windows</strong> (intégré à Windows 10 et 11) ou <strong>RustDesk</strong> (Windows et Mac), pendant un échange oral. Cette prise en main obéit aux règles suivantes :</p>
        <ul>
            <li>elle n’a lieu qu’avec votre <strong>consentement exprès</strong>, que vous donnez en ouvrant vous-même la session, et que vous pouvez <strong>révoquer à tout moment</strong> en coupant la connexion ;</li>
            <li>votre <strong>présence devant votre écran est obligatoire pendant toute la session</strong> : vous voyez chaque geste en direct ;</li>
            <li>les <strong>mots de passe sont saisis par vous seul</strong> ; aucun identifiant n’est communiqué à ÉMET ;</li>
            <li>ÉMET ne fait <strong>aucune copie de vos données personnelles</strong> ;</li>
            <li>à la fin de la session, <strong>l’accès est coupé définitivement</strong> et révoqué : ÉMET ne conserve aucun accès à votre machine.</li>
        </ul>
        <h3 id="intervention-sur-place">Article 6.2 · Intervention sur place (en option, sur demande, à proximité de Tourves)</h3>
        <p>En option, si vous le demandez, ÉMET peut se déplacer à proximité de Tourves (Var), à votre domicile, et installer directement sur votre ordinateur. Les conditions de ce déplacement sont <strong>précisées sur le devis</strong>, avant tout engagement. Il vous est <strong>recommandé de sauvegarder vos données</strong> avant l’intervention (article 9). Un contrat conclu hors établissement ou à distance ouvre le même <strong>droit de rétractation de 14 jours</strong> (article L221-18 du Code de la consommation, article 8).</p>
        <p><strong>Début avant la fin du délai de rétractation.</strong> ÉMET ne commence la prestation avant la fin des 14 jours que si vous l’avez demandé expressément (article 8).</p>

        <h2>Article 7 · Abonnements et services de tiers</h2>
        <p>Les outils d’IA (par exemple ChatGPT, Claude, Le Chat) et les services associés sont fournis par leurs éditeurs, selon leurs propres conditions et leurs propres prix. <strong>Leurs abonnements restent à votre charge</strong>, payés directement à l’éditeur. ÉMET n’est ni revendeur ni mandataire de ces éditeurs, et ne peut pas garantir leurs prix, leurs fonctions ou leur disponibilité, qui peuvent changer sans que l’on puisse l’empêcher. ÉMET vous conseille le niveau d’abonnement qui correspond à votre usage, sans obligation d’achat.</p>

        <h2>Article 8 · Droit de rétractation</h2>
        <p><strong>8.1 Le droit.</strong> Conformément aux articles L221-18 et suivants du Code de la consommation, vous disposez d’un délai de <strong>14 jours calendaires</strong> pour vous rétracter du présent contrat <strong>sans avoir à justifier de motif ni à payer de pénalité</strong>.</p>
        <p><strong>8.2 Point de départ.</strong> Pour un contrat de prestation de services, le délai court à compter du <strong>lendemain du jour de la conclusion du contrat</strong> (article 4). Si le dernier jour est un samedi, un dimanche ou un jour férié, il est reporté au premier jour ouvrable suivant.</p>
        <p><strong>8.3 Comment l’exercer.</strong> Vous pouvez utiliser le <a class="inline-link" href="#formulaire-retractation">formulaire type en annexe</a>, ou toute déclaration dénuée d’ambiguïté exprimant votre volonté de vous rétracter, envoyée à contact@emet-analytics.com ou à l’adresse de l’article 1 avant la fin du délai.</p>
        <p><strong>8.4 Remboursement.</strong> ÉMET vous rembourse tous les paiements reçus, <strong>au plus tard 14 jours</strong> après avoir été informée de votre décision (article L221-24), par le moyen de paiement que vous avez utilisé, sans frais pour vous.</p>
        <p><strong>8.5 Demande expresse d’exécution immédiate (articles L221-25 et L221-9).</strong> Si vous souhaitez que la prestation <strong>commence avant la fin du délai de 14 jours</strong>, vous devez en faire la demande expresse, en cochant vous-même (case non cochée par défaut) la mention : « Je demande que la prestation commence avant la fin du délai de rétractation de 14 jours. » Dans ce cas :</p>
        <ul>
            <li>si vous vous rétractez <strong>après</strong> le début de la prestation, vous payez à ÉMET un montant <strong>proportionnel à ce qui a été fourni jusqu’à la communication de votre décision</strong>, par rapport à l’ensemble de la prestation prévue au contrat. Il est calculé sur le prix ferme du devis, au prorata des éléments déjà installés par rapport à l’ensemble des éléments prévus au devis ;</li>
            <li>ÉMET vous rembourse le reste ;</li>
            <li><strong>vous ne devez rien</strong> si ÉMET n’a pas recueilli votre demande expresse ou ne vous a pas informé de cette obligation de payer.</li>
        </ul>
        <p><strong>8.6 Prestation complètement exécutée (article L221-28, 1°).</strong> Vous ne pouvez plus vous rétracter d’un contrat de prestation de services <strong>pleinement exécuté avant la fin du délai de 14 jours</strong>, si l’exécution a commencé après votre accord préalable exprès <strong>et</strong> votre renoncement exprès à votre droit de rétractation. Pour cela, vous cochez la mention : « Je sais que si la prestation est complètement exécutée avant la fin du délai, je perds mon droit de rétractation. » Si vous ne la cochez pas, vous gardez votre droit tant que la prestation n’est pas complètement exécutée.</p>

        <h2>Article 9 · Vos obligations</h2>
        <p>Vous vous engagez à : disposer d’un matériel et d’une connexion adaptés ; créer et connecter vous-même vos comptes ; ne communiquer à ÉMET aucun mot de passe, code de vérification ni numéro de carte ; être présent(e) devant votre écran pendant toute la durée des séances ; fournir des informations exactes ; ne pas utiliser les outils pour une activité illicite ; ne pas utiliser l’ordinateur d’un employeur sans son accord ; sauvegarder vos propres données. Vous restez responsable de vos comptes et de ce que vous décidez de faire avec les outils.</p>

        <h2>Article 10 · Obligation de moyens, limites et responsabilité</h2>
        <p>ÉMET est tenue d’une <strong>obligation de moyens</strong> : elle met en œuvre ses compétences pour réaliser la prestation décrite. Elle ne garantit pas un résultat particulier, ni un gain de temps chiffré, ni l’exactitude des réponses d’une IA, qui peut se tromper.</p>
        <p>ÉMET <strong>ne donne aucun conseil juridique, médical ou financier</strong>. Les automatismes (budget, santé, démarches) aident à organiser et à préparer ; ils ne remplacent ni un médecin, ni un avocat, ni un conseiller financier.</p>
        <p>Aucune stipulation des présentes ne limite ni n’exclut la responsabilité d’ÉMET dans les cas où la loi l’interdit, notamment en cas de dommage corporel ou de manquement à ses obligations essentielles.</p>

        <h2>Article 11 · Sécurité et validation humaine</h2>
        <p>ÉMET règle les outils en <strong>mode prudent</strong>. Aucun outil installé n’est paramétré pour envoyer un message, effectuer un paiement, supprimer ou partager un fichier <strong>sans votre validation</strong>. ÉMET ne propose jamais de réglage « ignorer les autorisations ». Vous saisissez vous-même vos mots de passe. L’accès à distance est limité à la durée de chaque session, avec votre consentement exprès et révocable, puis coupé définitivement à la fin (article 6.1). Aucun accès permanent n’est installé. Il vous revient de valider chaque action irréversible.</p>

        <h2>Article 12 · Données personnelles (RGPD)</h2>
        <p><strong>Responsable du traitement :</strong> ORVAN INTERVENTION (article 1), pour vos données de contact, de commande et de facturation. Contact : contact@emet-analytics.com.</p>
        <p><strong>Finalités et base légale :</strong> exécuter le contrat (commande, séances, facturation), respecter les obligations légales (comptabilité), répondre à vos demandes (intérêt légitime).</p>
        <p><strong>Données traitées :</strong> nom, prénom, e-mail, téléphone, réponses au questionnaire, paiement. <strong>ÉMET ne vous demande aucune donnée sensible</strong> (santé, banque, identité) et vous demande de ne pas la lui communiquer.</p>
        <p><strong>Pendant les séances :</strong> ÉMET voit votre écran, pendant la prise en main à distance ou sur place. <strong>Elle n’en fait aucune copie</strong> (pas d’enregistrement, pas de capture, pas de fichier), sauf accord écrit de votre part pour illustrer votre guide, supprimée à la livraison. Elle n’a aucun accès à vos comptes en dehors de la séance. Elle est tenue à la <strong>confidentialité</strong> de tout ce qu’elle voit.</p>
        <p><strong>Durées de conservation :</strong> questionnaire et notes : supprimés au plus tard 30 jours après la livraison du guide ; facture et paiement : 10 ans (obligation comptable) ; données d’une demande de rappel restée sans suite : 3 mois.</p>
        <p><strong>Destinataires :</strong> ÉMET, et ses prestataires techniques (messagerie, paiement Qonto, outil de prise en main à distance), dans la limite nécessaire. Les éditeurs d’IA que vous choisissez traitent vos données selon leurs propres conditions, dont ÉMET n’est pas responsable.</p>
        <p><strong>Vos droits :</strong> accès, rectification, effacement, limitation, opposition, portabilité, directives après décès. Écrivez à contact@emet-analytics.com. Vous pouvez saisir la CNIL (<a class="inline-link" href="https://www.cnil.fr/fr/plaintes" target="_blank" rel="noopener">cnil.fr</a>).</p>

        <h2>Article 13 · Propriété</h2>
        <p>Vos réglages, vos consignes et le guide personnalisé remis <strong>vous appartiennent</strong> : vous pouvez les utiliser, les modifier et les conserver librement, pour vos besoins personnels. ÉMET conserve ses méthodes, ses modèles généraux et son savoir-faire, qu’elle peut réutiliser pour d’autres clients sans y inclure aucune de vos données. Les outils d’IA restent la propriété de leurs éditeurs et sont soumis à leurs licences.</p>

        <h2>Article 14 · Après l’installation</h2>
        <p>Le prix comprend <strong>30 jours de questions par e-mail</strong>, à compter de la fin de l’installation, à contact@emet-analytics.com. Le but est que vous soyez autonome. Si, plus tard, vous souhaitez aller plus loin, un point ponctuel reste possible sur simple demande, sur un nouveau devis. <strong>ÉMET ne propose aucun abonnement</strong> et ne vous relance pas.</p>

        <h2 id="mediation">Article 15 · Médiation de la consommation</h2>
        <p class="part-mediator"><strong>Médiateur de la consommation : en cours de désignation, ses coordonnées seront indiquées ici. En attendant, toute réclamation est traitée sous 48 h à contact@emet-analytics.com.</strong></p>
        <p>Le recours au médiateur, gratuit pour vous, sera possible après une réclamation écrite à ÉMET restée sans réponse satisfaisante, dans les conditions prévues par le Code de la consommation.</p>

        <h2>Article 16 · Réclamations</h2>
        <p>Écrivez à <a href="mailto:contact@emet-analytics.com">contact@emet-analytics.com</a> ou à l’adresse de l’article 1. Toute réclamation est traitée sous 48 h.</p>

        <h2>Article 17 · Loi applicable et tribunaux</h2>
        <p>Les présentes conditions sont soumises au droit français. En cas de litige, vous pouvez saisir le tribunal du lieu où vous demeurez ou celui du lieu du fait dommageable, selon les règles du Code de la consommation. Les conditions sont rédigées en français.</p>

        <section class="part-withdrawal" id="formulaire-retractation" aria-labelledby="withdrawal-title">
            <h2 id="withdrawal-title">Annexe · Modèle de formulaire de rétractation</h2>
            <p><em>(À compléter et à renvoyer uniquement si vous souhaitez vous rétracter du contrat. Modèle prévu par le Code de la consommation, annexe à l’article R221-1.)</em></p>
            <p>À l’attention de ORVAN INTERVENTION (ÉMET Analytics), 16 rue Paul Rougiers, 83170 Tourves · contact@emet-analytics.com :</p>
            <p>Je vous notifie par la présente ma rétractation du contrat portant sur la prestation de services ci-dessous :</p>
            <ul class="part-withdrawal-fields">
                <li>Prestation : installation sur mesure ÉMET Particuliers, devis n° ____________</li>
                <li>Commandée le : ____________</li>
                <li>Nom du consommateur : ____________</li>
                <li>Adresse du consommateur : ____________</li>
                <li>Signature du consommateur (uniquement en cas de notification du présent formulaire sur papier) : ____________</li>
                <li>Date : ____________</li>
            </ul>
        </section>
        <p class="offer-disclaimer">Prix TTC, {{ $vat }}.</p>
    </article>
</main>
@endsection
