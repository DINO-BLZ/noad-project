<?php

namespace App\Http\Controllers;

use App\Models\Drop;
use App\Models\NewsletterSubscriber;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageController extends Controller
{
    // ----------------------------------------------------------------
    //  PAGES STATIQUES
    // ----------------------------------------------------------------

    public function about()
    {
        $content = <<<'HTML'
<div class="page-section">
    <span class="section-kicker">■ — ADN DE MARQUE</span>
    <h2>Qui sommes-nous ?</h2>
    <p>
        NOAD — <em>No Advantage</em> — est une marque algérienne de vêtements en édition limitée,
        fondée sur un principe simple : <strong>refuser les raccourcis</strong>.
        Pas de logos tapageurs, pas de collections éphémères, pas de volumes massifs.
        Chaque pièce est pensée, coupée et contrôlée pour résister au temps.
    </p>
    <p>
        Nous fonctionnons par drops numérotés, en quantités strictement limitées,
        distribués via un système de whitelist pour garantir que chaque pièce
        atteint son propriétaire légitime — sans spéculateurs, sans intermédiaires.
    </p>
</div>

<div class="page-section">
    <span class="section-kicker">■ — PHILOSOPHIE</span>
    <h2>No Advantage</h2>
    <p>
        Dans notre vision, le respect ne s'achète pas par un logo floqué sur une poitrine.
        Il s'exprime par la tenue, la coupe, la noblesse d'un tissu lourd
        et la fidélité à des principes immuables.
        Porter NOAD, c'est refuser de se dissoudre dans la masse.
    </p>
    <div class="info-box">
        <p>
            <strong>DEFEND YOUR PRINCIPLES.</strong>
            Ce n'est pas un slogan — c'est un mode opératoire.
        </p>
    </div>
</div>

<div class="page-section">
    <span class="section-kicker">■ — NOS ENGAGEMENTS</span>
    <h2>Ce que nous promettons</h2>
    <h3>Qualité matière</h3>
    <p>
        Grammages lourds (240–450 g/m²), coutures renforcées, finitions minimalistes
        conçues pour vieillir avec style.
    </p>
    <h3>Éditions limitées et numérotées</h3>
    <p>
        Chaque drop est produit en quantité contrôlée. Quand c'est fini, c'est fini.
    </p>
    <h3>Paiement à la livraison (COD)</h3>
    <p>
        Nous livrons sur les 58 wilayas d'Algérie. Vous payez uniquement à la réception,
        en espèces, au livreur.
    </p>
</div>
HTML;

        return $this->renderStaticPage(
            'À propos',
            'La marque, la philosophie, les engagements.',
            $content
        );
    }

    public function contact()
    {
        $content = <<<'HTML'
<div class="page-section">
    <span class="section-kicker">■ — NOUS CONTACTER</span>
    <h2>Contact</h2>
    <p>
        Pour toute question sur une commande, un drop, la whitelist ou un retour,
        contactez-nous directement sur Instagram. C'est le moyen le plus rapide
        pour obtenir une réponse.
    </p>

    <div class="contact-channel">
        <span class="contact-channel__icon">IG</span>
        <div>
            <span class="contact-channel__label">INSTAGRAM</span>
            {{-- ⚠ Remplacez #  par votre URL Instagram réelle --}}
            <a href="#" target="_blank" rel="noopener noreferrer" class="contact-channel__value">
                @noad_official
            </a>
            <span class="contact-channel__note">
                Envoyez un message privé — réponse sous 24–48 h (hors jours fériés)
            </span>
        </div>
    </div>

    <div class="info-box">
        <p>
            <strong>Suivi de commande :</strong>
            une fois votre commande expédiée, le numéro de suivi vous est transmis
            par message privé sur Instagram ou par email si vous en avez fourni un.
        </p>
    </div>
</div>

<div class="page-section">
    <span class="section-kicker">■ — DÉLAI DE RÉPONSE</span>
    <h2>Quand peut-on vous attendre ?</h2>
    <table class="data-table">
        <thead>
            <tr>
                <th>SUJET</th>
                <th>DÉLAI ESTIMÉ</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Question sur une commande en cours</td>
                <td>24 h</td>
            </tr>
            <tr>
                <td>Demande de retour / échange</td>
                <td>24–48 h</td>
            </tr>
            <tr>
                <td>Question whitelist / drops</td>
                <td>48 h</td>
            </tr>
            <tr>
                <td>Collaboration / presse</td>
                <td>72 h</td>
            </tr>
        </tbody>
    </table>
</div>
HTML;

        return $this->renderStaticPage(
            'Contact',
            'Nous sommes disponibles sur Instagram pour toute question.',
            $content
        );
    }

    public function shipping()
    {
        $content = <<<'HTML'
<div class="page-section">
    <span class="section-kicker">■ — EXPÉDITION NATIONALE</span>
    <h2>Livraison sur les 58 wilayas</h2>
    <p>
        NOAD livre en Algérie sur l'ensemble du territoire national,
        via des services de livraison express partenaires (Yalidine, Zr Express ou équivalent).
        Le paiement s'effectue <strong>exclusivement à la livraison (COD)</strong>
        — vous réglez en espèces directement au livreur.
    </p>
</div>

<div class="page-section">
    <span class="section-kicker">■ — DÉLAIS</span>
    <h2>Délais de livraison</h2>
    <table class="data-table">
        <thead>
            <tr>
                <th>ZONE</th>
                <th>DÉLAI ESTIMÉ</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Alger et grandes villes (chef-lieu)</td>
                <td>1 à 2 jours ouvrables</td>
            </tr>
            <tr>
                <td>Wilayas intérieures</td>
                <td>2 à 4 jours ouvrables</td>
            </tr>
            <tr>
                <td>Zones enclavées / Sud</td>
                <td>4 à 7 jours ouvrables</td>
            </tr>
        </tbody>
    </table>
    <p>
        Les délais courent à partir de la <strong>confirmation d'expédition</strong>,
        pas de la date de commande. Vous serez notifié dès l'enlèvement du colis.
    </p>
</div>

<div class="page-section">
    <span class="section-kicker">■ — FRAIS</span>
    <h2>Frais de livraison</h2>
    <p>
        Les frais de livraison sont affichés clairement lors du passage en caisse,
        selon votre wilaya de destination.
        Ils sont à la charge de l'acheteur, sauf promotion spécifique annoncée lors d'un drop.
    </p>
    <div class="info-box">
        <p>
            <strong>Important :</strong>
            si le livreur se présente et que vous êtes absent, un second passage peut être tenté.
            En cas d'absence répétée, le colis est retourné à NOAD et les frais de réexpédition
            sont à la charge du client.
        </p>
    </div>
</div>

<div class="page-section">
    <span class="section-kicker">■ — SUIVI</span>
    <h2>Suivre votre colis</h2>
    <p>
        Dès l'expédition, votre numéro de suivi vous est communiqué par message privé Instagram
        ou par email. Vous pouvez suivre votre colis directement sur le site
        du transporteur partenaire.
    </p>
</div>
HTML;

        return $this->renderStaticPage(
            'Livraison — 58 Wilayas',
            'Expédition nationale, paiement à la livraison (COD).',
            $content
        );
    }

    public function returns()
    {
        $content = <<<'HTML'
<div class="page-section">
    <span class="section-kicker">■ — POLITIQUE DE RETOUR</span>
    <h2>Retours et échanges</h2>
    <p>
        Nous souhaitons que vous soyez entièrement satisfait de votre commande NOAD.
        Si ce n'est pas le cas, voici les conditions dans lesquelles un retour ou un échange
        est accepté.
    </p>
</div>

<div class="page-section">
    <span class="section-kicker">■ — CONDITIONS</span>
    <h2>Conditions d'éligibilité</h2>
    <p>Un retour est accepté si <strong>toutes</strong> les conditions suivantes sont réunies :</p>
    <ul>
        <li>La demande est formulée dans les <strong>48 heures</strong> suivant la réception du colis.</li>
        <li>L'article est <strong>non porté, non lavé, non altéré</strong>, avec ses étiquettes d'origine.</li>
        <li>L'article présente un <strong>défaut de fabrication avéré</strong>
            ou ne correspond pas à la commande passée (mauvaise taille, mauvaise référence).</li>
        <li>Le client contacte NOAD sur Instagram avant tout renvoi du colis.</li>
    </ul>

    <div class="info-box">
        <p>
            <strong>Les retours pour simple changement d'avis ne sont pas acceptés</strong>
            sur les articles en édition limitée. Lisez attentivement le guide des tailles
            avant de commander.
        </p>
    </div>
</div>

<div class="page-section">
    <span class="section-kicker">■ — PROCÉDURE</span>
    <h2>Comment procéder ?</h2>
    <ol>
        <li>Contactez-nous sur Instagram dans les 48 h suivant la réception, en joignant une photo.</li>
        <li>Nous vous indiquons l'adresse de retour et les modalités d'envoi.</li>
        <li>Une fois le colis réceptionné et l'article vérifié, nous procédons à l'échange
            ou au remboursement sous 5 à 10 jours ouvrables.</li>
    </ol>
    <p>
        Les frais de retour sont à la charge du client, sauf en cas d'erreur de notre part
        (mauvaise référence expédiée ou défaut de fabrication confirmé).
    </p>
</div>

<div class="page-section">
    <span class="section-kicker">■ — REMBOURSEMENT</span>
    <h2>Modalités de remboursement</h2>
    <p>
        Le remboursement s'effectue par virement bancaire CCP ou via un avoir
        valable sur votre prochain achat NOAD.
        Le COD étant notre seul mode de paiement actuel, aucun remboursement automatique
        par carte n'est possible.
    </p>
</div>
HTML;

        return $this->renderStaticPage(
            'Retours & Échanges',
            'Conditions et procédure de retour — 48 h après réception.',
            $content
        );
    }

    public function faq()
    {
        $content = <<<'HTML'
<div class="page-section">
    <span class="section-kicker">■ — COMMANDES</span>
    <h2>Commandes</h2>

    <div class="faq-item">
        <div class="faq-q">Comment passer une commande ?</div>
        <div class="faq-a">
            Ajoutez les articles à votre panier, renseignez votre adresse de livraison
            et confirmez. Pas de carte bancaire requise — vous payez en espèces
            directement au livreur (COD).
        </div>
    </div>

    <div class="faq-item">
        <div class="faq-q">Faut-il créer un compte ?</div>
        <div class="faq-a">
            Oui, un compte est requis pour passer commande. Cela nous permet de suivre
            votre historique de commandes et de vous envoyer vos numéros de suivi.
            L'inscription est gratuite et rapide.
        </div>
    </div>

    <div class="faq-item">
        <div class="faq-q">Puis-je modifier ou annuler ma commande ?</div>
        <div class="faq-a">
            Une commande peut être annulée uniquement avant son expédition.
            Contactez-nous immédiatement sur Instagram.
            Une fois le colis pris en charge par le transporteur, l'annulation n'est plus possible.
        </div>
    </div>

    <div class="faq-item">
        <div class="faq-q">Les stocks sont-ils garantis à la commande ?</div>
        <div class="faq-a">
            Oui. L'article est réservé dès la validation de votre commande.
            En cas de rupture exceptionnelle, vous êtes contacté immédiatement et remboursé.
        </div>
    </div>
</div>

<div class="page-section">
    <span class="section-kicker">■ — LIVRAISON</span>
    <h2>Livraison</h2>

    <div class="faq-item">
        <div class="faq-q">Livrez-vous dans toute l'Algérie ?</div>
        <div class="faq-a">
            Oui, nous livrons sur les 58 wilayas via nos transporteurs partenaires
            (Yalidine, Zr Express ou équivalent).
        </div>
    </div>

    <div class="faq-item">
        <div class="faq-q">Combien de temps prend la livraison ?</div>
        <div class="faq-a">
            1 à 2 jours ouvrables pour Alger et les grandes villes,
            2 à 4 jours pour les wilayas intérieures,
            jusqu'à 7 jours pour les zones enclavées et le Sud.
        </div>
    </div>

    <div class="faq-item">
        <div class="faq-q">Comment suivre mon colis ?</div>
        <div class="faq-a">
            Votre numéro de suivi vous est transmis par message Instagram
            dès l'expédition de votre commande.
        </div>
    </div>

    <div class="faq-item">
        <div class="faq-q">Que se passe-t-il si je suis absent à la livraison ?</div>
        <div class="faq-a">
            Le transporteur tentera un second passage. En cas d'absence répétée,
            le colis est retourné à NOAD. Les frais de réexpédition sont à votre charge.
        </div>
    </div>
</div>

<div class="page-section">
    <span class="section-kicker">■ — DROPS & WHITELIST</span>
    <h2>Drops & Whitelist</h2>

    <div class="faq-item">
        <div class="faq-q">Qu'est-ce qu'un drop NOAD ?</div>
        <div class="faq-a">
            Un drop est une mise en vente ponctuelle de pièces en édition limitée,
            annoncée en avance sur Instagram. Les quantités sont strictement limitées
            et non restockées.
        </div>
    </div>

    <div class="faq-item">
        <div class="faq-q">À quoi sert la whitelist ?</div>
        <div class="faq-a">
            La whitelist vous donne un accès prioritaire aux drops avant leur ouverture
            au grand public. Vous devez avoir un compte et soumettre votre candidature
            avant la date limite indiquée.
        </div>
    </div>

    <div class="faq-item">
        <div class="faq-q">La whitelist garantit-elle l'achat ?</div>
        <div class="faq-a">
            Non. Elle vous donne un accès en avant-première, mais les pièces restent
            soumises à disponibilité de stock. Être sur la whitelist augmente
            significativement vos chances d'obtenir votre taille.
        </div>
    </div>
</div>

<div class="page-section">
    <span class="section-kicker">■ — RETOURS</span>
    <h2>Retours & Remboursements</h2>

    <div class="faq-item">
        <div class="faq-q">Puis-je retourner un article ?</div>
        <div class="faq-a">
            Oui, dans les 48 h suivant la réception, si l'article est non porté,
            avec étiquettes, et présente un défaut de fabrication ou une erreur de commande.
            Consultez notre page <a href="{{ route('returns') }}" style="color:#d32f2f">Retours</a> pour la procédure complète.
        </div>
    </div>

    <div class="faq-item">
        <div class="faq-q">Les retours pour changement d'avis sont-ils acceptés ?</div>
        <div class="faq-a">
            Non. Les éditions limitées ne font pas l'objet de retours pour convenance personnelle.
            Vérifiez attentivement le guide des tailles avant de commander.
        </div>
    </div>
</div>
HTML;

        return $this->renderStaticPage(
            'FAQ',
            'Réponses aux questions fréquentes sur les commandes, la livraison et les drops.',
            $content
        );
    }

    public function cgv()
    {
        $content = <<<'HTML'
<div class="page-section">
    <span class="section-kicker">■ — PRÉAMBULE</span>
    <h2>Conditions Générales de Vente</h2>
    <p>
        Les présentes Conditions Générales de Vente (CGV) régissent toute relation commerciale
        entre <strong>NOAD</strong> (marque de vente directe, opérée par un particulier
        en Algérie) et tout client passant commande sur le site <strong>noad.dz</strong>
        ou toute URL associée.
    </p>
    <p>
        Toute commande implique l'acceptation pleine et entière des présentes CGV.
    </p>
    <div class="info-box">
        <p>
            <!-- ⚠ PLACEHOLDER — À compléter lors de votre immatriculation -->
            <strong>Vendeur :</strong> NOAD — [À compléter : NOM / PRÉNOM ou RAISON SOCIALE]<br>
            <strong>Adresse :</strong> [À compléter] — Algérie<br>
            <strong>Contact :</strong> Instagram @noad_official
        </p>
    </div>
</div>

<div class="page-section">
    <span class="section-kicker">■ — ARTICLE 1</span>
    <h2>Objet</h2>
    <p>
        NOAD propose à la vente des vêtements et accessoires en édition limitée,
        fabriqués en Algérie ou importés selon les collections.
        Les produits disponibles sont décrits sur le site avec leurs caractéristiques essentielles.
    </p>
</div>

<div class="page-section">
    <span class="section-kicker">■ — ARTICLE 2</span>
    <h2>Commandes</h2>
    <p>
        Toute commande est définitive dès sa confirmation par l'acheteur.
        NOAD se réserve le droit d'annuler toute commande en cas de rupture de stock,
        d'erreur de prix manifeste ou de comportement frauduleux.
    </p>
    <p>
        L'acheteur reçoit une confirmation de commande par email et/ou notification
        sur son espace client dès la validation.
    </p>
</div>

<div class="page-section">
    <span class="section-kicker">■ — ARTICLE 3</span>
    <h2>Prix et paiement</h2>
    <p>
        Les prix sont affichés en Dinars Algériens (DZD), toutes taxes comprises.
        Le paiement s'effectue <strong>exclusivement à la livraison (Cash on Delivery — COD)</strong>,
        en espèces, remis directement au livreur.
        Aucun paiement en ligne par carte n'est actuellement accepté.
    </p>
</div>

<div class="page-section">
    <span class="section-kicker">■ — ARTICLE 4</span>
    <h2>Livraison</h2>
    <p>
        La livraison est assurée sur les 58 wilayas d'Algérie via des transporteurs partenaires.
        Les délais et frais de livraison sont indiqués au moment du passage en caisse.
        NOAD ne saurait être tenu responsable des retards imputables au transporteur
        ou à des événements de force majeure.
    </p>
</div>

<div class="page-section">
    <span class="section-kicker">■ — ARTICLE 5</span>
    <h2>Droit de retour</h2>
    <p>
        Les retours sont acceptés dans les 48 h suivant la réception, uniquement en cas de
        défaut de fabrication avéré ou d'erreur de commande de notre part,
        et sous les conditions décrites dans notre
        <a href="{{ route('returns') }}" style="color:#d32f2f">politique de retour</a>.
        Les articles en édition limitée ne sont pas repris pour convenance personnelle.
    </p>
</div>

<div class="page-section">
    <span class="section-kicker">■ — ARTICLE 6</span>
    <h2>Responsabilité</h2>
    <p>
        Les photos des produits sont à titre indicatif. De légères variations de teintes
        peuvent exister selon les écrans. NOAD ne peut être tenu responsable
        d'une utilisation anormale ou contraire à la nature des produits.
    </p>
</div>

<div class="page-section">
    <span class="section-kicker">■ — ARTICLE 7</span>
    <h2>Données personnelles</h2>
    <p>
        Les données collectées (nom, adresse, email) sont utilisées exclusivement
        pour le traitement des commandes et la communication client.
        Elles ne sont ni vendues ni transmises à des tiers à des fins commerciales.
        Vous disposez d'un droit d'accès, de rectification et de suppression
        en nous contactant sur Instagram.
    </p>
</div>

<div class="page-section">
    <span class="section-kicker">■ — ARTICLE 8</span>
    <h2>Droit applicable</h2>
    <p>
        Les présentes CGV sont soumises au droit algérien.
        Tout litige sera soumis aux tribunaux compétents de la wilaya du vendeur,
        après tentative de résolution amiable.
    </p>
    <p>
        <em>Dernière mise à jour : {{ date('d/m/Y') }}</em>
    </p>
</div>
HTML;

        return $this->renderStaticPage(
            'CGV',
            'Conditions Générales de Vente — NOAD.',
            $content
        );
    }

    public function legal()
    {
        $content = <<<'HTML'
<div class="page-section">
    <span class="section-kicker">■ — ÉDITEUR DU SITE</span>
    <h2>Mentions légales</h2>
    <div class="info-box">
        <p>
            <!-- ⚠ PLACEHOLDER — À compléter lors de votre immatriculation -->
            <strong>Dénomination :</strong> NOAD — No Advantage<br>
            <strong>Responsable de publication :</strong> [À compléter : NOM / PRÉNOM]<br>
            <strong>Adresse :</strong> [À compléter] — Algérie<br>
            <strong>Registre de commerce :</strong> [À compléter ou mention « Vente directe entre particuliers »]<br>
            <strong>NIF :</strong> [À compléter]<br>
            <strong>Contact :</strong> Instagram @noad_official
        </p>
    </div>
</div>

<div class="page-section">
    <span class="section-kicker">■ — HÉBERGEMENT</span>
    <h2>Hébergement du site</h2>
    <div class="info-box">
        <p>
            <!-- ⚠ PLACEHOLDER — À compléter avec votre hébergeur -->
            <strong>Hébergeur :</strong> [À compléter : nom, adresse, pays]
        </p>
    </div>
</div>

<div class="page-section">
    <span class="section-kicker">■ — PROPRIÉTÉ INTELLECTUELLE</span>
    <h2>Propriété intellectuelle</h2>
    <p>
        L'ensemble des éléments du site NOAD — textes, images, logo, design, code —
        est la propriété exclusive de NOAD et est protégé par le droit algérien
        applicable à la propriété intellectuelle.
    </p>
    <p>
        Toute reproduction, même partielle, sans autorisation écrite préalable est interdite.
    </p>
</div>

<div class="page-section">
    <span class="section-kicker">■ — DONNÉES PERSONNELLES</span>
    <h2>Données personnelles</h2>
    <p>
        Les données personnelles collectées (nom, prénom, adresse, email, historique de commandes)
        sont utilisées uniquement dans le cadre de la relation commerciale avec NOAD.
        Elles ne font l'objet d'aucune cession à des tiers.
    </p>
    <p>
        Conformément à la législation algérienne en vigueur, vous disposez d'un droit
        d'accès, de modification et de suppression de vos données.
        Pour exercer ce droit, contactez-nous via Instagram.
    </p>
</div>

<div class="page-section">
    <span class="section-kicker">■ — COOKIES</span>
    <h2>Cookies</h2>
    <p>
        Le site utilise des cookies strictement nécessaires au fonctionnement
        (session, panier, sécurité CSRF). Aucun cookie de traçage publicitaire tiers
        n'est utilisé.
    </p>
    <p>
        <em>Dernière mise à jour : {{ date('d/m/Y') }}</em>
    </p>
</div>
HTML;

        return $this->renderStaticPage(
            'Mentions légales',
            'Informations légales relatives au site NOAD.',
            $content
        );
    }

    public function collections()
    {
        return $this->renderStaticPage(
            'Collections',
            'Les séries NOAD s\'inscrivent dans une logique de pièces intemporelles, maîtrisées et limitées.',
            '<div class="page-section"><span class="section-kicker">■ — BIENTÔT</span><h2>Collections</h2><p>Les collections NOAD seront présentées ici. Suivez nos drops sur Instagram pour ne rien manquer.</p></div>'
        );
    }

    // ----------------------------------------------------------------
    //  JOURNAL
    // ----------------------------------------------------------------

    public function journalIndex()
    {
        $articles = $this->getJournalArticles();

        return view('journal.index', compact('articles'));
    }

    public function journalShow(int $id)
    {
        $articles = $this->getJournalArticles();

        if (! isset($articles[$id])) {
            abort(404);
        }

        $article = $articles[$id];
        $otherArticles = collect($articles)->except($id);

        return view('journal.show', compact('article', 'otherArticles'));
    }

    public function getJournalArticles(): array
    {
        return [
            1 => [
                'id' => 1,
                'title' => 'The Principles Behind NOAD',
                'subtitle' => 'Notre histoire, notre culture, notre vision. Pourquoi nous concevons des pièces qui résistent au conformisme et aux cycles éphémères de la hype.',
                'date' => '07.09.2026',
                'category' => 'MANIFESTE // ADN DE MARQUE',
                'read_time' => '4 MIN DE LECTURE',
                'image' => asset('images/journal/journal-01.jpg'),
                'fallback_gradient' => 'linear-gradient(135deg, #1f0b0b 0%, #0a0a0a 100%)',
                'summary' => 'Our story, our culture, our vision. Why we build garments resistant to conformity and fleeting hype cycles.',
                'sections' => [
                    [
                        'heading' => '01 // LE CONSTAT : LA TYRANNIE DU CYCLE ÉPHÉMÈRE',
                        'content' => 'NOAD est né d\'un constat sans appel : le vêtement a perdu sa substance. L\'industrie moderne de la mode est devenue une machine algorithmique à produire de l\'oubli. Des collections interchangeables, fabriquées à la hâte dans des matières synthétiques de piètre qualité, conçues pour être photographiées une fois et jetées trois semaines plus tard. Nous refusons catégoriquement cette dynamique.',
                    ],
                    [
                        'heading' => '02 // NO ADVANTAGE : L\'ÉTHIQUE DU MÉRITE ET DU VRAI',
                        'content' => 'Le nom NOAD — contraction de "No Advantage" — est un manifeste. Dans notre vision, il n\'y a aucun raccourci, aucun faux privilège. Le respect ne s\'achète pas par un logo tapageur floqué sur une poitrine. Il s\'exprime par la tenue, la coupe, la noblesse d\'un tissu lourd et la fidélité à des principes immuables. Porter NOAD, c\'est refuser de se dissoudre dans la masse.',
                    ],
                    [
                        'heading' => '03 // LE SYSTÈME DE DROPS & WHITELIST : L\'ARTISANAT AU JUSTE NOMBRE',
                        'content' => 'Nous ne fonctionnons pas par stocks massifs. Chaque drop NOAD est produit en quantité strictement limitée, numérotée, pensée comme une pièce d\'archive. Le système de whitelist n\'a pas été créé pour alimenter une hype superficielle, mais pour garantir que chaque pièce trouve son propriétaire légitime au prix juste, sans intermédiaires spéculateurs. C\'est le respect du temps de coupe, du fil et de l\'artisan.',
                    ],
                    [
                        'heading' => '04 // L\'ARMURE URBAINE CONTEMPORAINE',
                        'content' => 'Nos silhouettes s\'inspirent des lignes brutalistes, de la rigueur architecturale et de la rue nord-africaine : des pièces faites pour résister aux éléments, pour vivre, vieillir et s\'embellir avec le temps. Une pièce NOAD ne se démode pas, parce qu\'elle n\'a jamais cherché à être à la mode.',
                    ],
                ],
                'quote' => '« Nous ne créons pas des tendances pour la saison prochaine. Nous fabriquons des pièces que vous porterez encore dans dix ans. »',
            ],
            2 => [
                'id' => 2,
                'title' => 'British Casuals: Past, Present, Future',
                'subtitle' => 'Des gradins pluvieux du nord de l\'Angleterre aux ateliers textiles italiens. Comment une sous-culture ouvrière a redéfini le vestiaire masculin contemporain.',
                'date' => '02.09.2026',
                'category' => 'SOUS-CULTURE // TERRACE HERITAGE',
                'read_time' => '6 MIN DE LECTURE',
                'image' => asset('images/journal/journal-02.jpg'),
                'fallback_gradient' => 'linear-gradient(135deg, #0d1520 0%, #0a0a0a 100%)',
                'summary' => 'From the terraces of 80s Britain to the research labs of Italian sportswear. The untold story of subcultural elegance.',
                'sections' => [
                    [
                        'heading' => '01 // 1977 : LA NAISSANCE SUR LES TERRACES',
                        'content' => 'À la fin des années 70, dans les villes ouvrières de Liverpool, Manchester et Aberdeen, une révolution vestimentaire silencieuse s\'opère sur les gradins de football (les "terraces"). Alors que la jeunesse anglaise est divisée entre punks et skins, un nouveau groupe émerge : les "Casuals" (ou "Perry Boys"). Leur mot d\'ordre : rompre avec la violence ostentatoire et s\'emparer des codes de l\'élégance sportive haut de gamme.',
                    ],
                    [
                        'heading' => '02 // LES RAIDS EUROPÉENS ET LE BUTIN TEXTILE',
                        'content' => 'En suivant leurs clubs lors des Coupes d\'Europe à Saint-Étienne, Rome, Munich ou Rotterdam, ces jeunes supporters découvrent des marques continentales jusqu\'alors introuvables au Royaume-Uni. Ils rapportent dans leurs sacs des pièces exclusives signées Sergio Tacchini, Fila White Line, Lacoste ou Ellesse. Être Casual, c\'est avant tout une quête obsessionnelle de la rareté : porter une veste que personne d\'autre n\'a pu dénicher.',
                    ],
                    [
                        'heading' => '03 // L\'ÉLÉGANCE POUR ÉCHAPPER AU RADAR',
                        'content' => 'Le génie tactique des Casuals résidait dans l\'abandon total des écharpes, des drapeaux et des couleurs de club. Habillés comme de jeunes cadres ou des joueurs de tennis mondains, ils passaient sous le radar des cordons de police et déjouaient le profilage traditionnel. L\'élégance devenait une arme de camouflage et un insigne secret de reconnaissance entre initiés.',
                    ],
                    [
                        'heading' => '04 // L\'ÈRE DU TEXTILE TECHNIQUE : MASSIMO OSTI & STONE ISLAND',
                        'content' => 'Au milieu des années 80, le vestiaire casual mute vers la fonctionnalité pure pour affronter la pluie et le vent britannique. C\'est la rencontre mythique avec le travail de Massimo Osti : Stone Island et C.P. Company. Tissus teints en pièce, toiles militaires imperméabilisées, vestes à lunettes "Mille Miglia", détails techniques utilitaires. Aux pieds, une allégeance indéfectible aux silhouettes en suède d\'Adidas (Samba, Gazelle, Trimm Trab, Spezial, Forest Hills).',
                    ],
                    [
                        'heading' => '05 // L\'ÉCHO CHEZ NOAD',
                        'content' => 'L\'ADN de NOAD est profondément imprégné de cet esprit terrace : la passion pour les coupes impeccables, la primauté du textile technique résistant, le refus des logos géants tape-à-l\'œil, et cette fierté indomptable qui unit ceux qui partagent une culture commune.',
                    ],
                ],
                'quote' => '« Le vrai casual ne crie pas sa présence. La qualité de sa veste et la rareté de ses baskets parlent pour lui. »',
            ],
            3 => [
                'id' => 3,
                'title' => 'Quality Over Trends',
                'subtitle' => 'Pourquoi nous privilégions les cotons lourds, les finitions renforcées et l\'artisanat textile plutôt que la course effrénée aux volumes.',
                'date' => '28.08.2026',
                'category' => 'SAVOIR-FAIRE // SLOW FASHION',
                'read_time' => '3 MIN DE LECTURE',
                'image' => asset('images/journal/journal-03.jpg'),
                'fallback_gradient' => 'linear-gradient(135deg, #141414 0%, #0a0a0a 100%)',
                'summary' => 'Why heavyweight cotton, reinforced stitching, and limited batches outweigh mass marketing.',
                'sections' => [
                    [
                        'heading' => '01 // LE CHOIX DU GRAMMAGE LOURD (HEAVYWEIGHT)',
                        'content' => 'Toutes les pièces en jersey NOAD sont développées sur des grammages denses : du 240g/m² pour nos t-shirts au 450g/m² en molleton gratté pour nos hoodies. Cette densité procure un tombé structuré incomparable, une isolation naturelle et une résistance aux lavages sans déformation.',
                    ],
                    [
                        'heading' => '02 // DES DÉTAILS CONÇUS POUR L\'ÉPREUVE DU TEMPS',
                        'content' => 'Coutures bord-à-bord renforcées, empiècements doublés aux zones de tension, finitions minimalistes thermo-scellées et zips métalliques robustes. Chaque élément est testé pour résister aux sollicitations de la vie quotidienne sans faillir.',
                    ],
                    [
                        'heading' => '03 // POSSÉDER MOINS, MAIS POSSÉDER MIEUX',
                        'content' => 'Acheter un vêtement NOAD est un engagement mutuel. En produisant moins mais mieux, nous remettons la valeur au cœur de la création. Une pièce que l\'on chérit, que l\'on patine et qui raconte une histoire.',
                    ],
                ],
                'quote' => '« La perfection ne réside pas dans l\'abondance, mais dans ce qu\'il reste quand on a retiré tout le superflu. »',
            ],
        ];
    }

    // ----------------------------------------------------------------
    //  SITEMAP
    // ----------------------------------------------------------------

    public function sitemap()
    {
        $urls = collect([
            'home',
            'shop.index',
            'drops.index',
            'about',
            'collections.index',
            'journal.index',
            'contact',
            'shipping',
            'returns',
            'faq',
            'cgv',
            'legal',
        ])->map(fn (string $name) => [
            'loc' => route($name),
            'lastmod' => null,
        ]);

        Product::query()
            ->select(['slug', 'updated_at'])
            ->orderBy('id')
            ->get()
            ->each(fn (Product $product) => $urls->push([
                'loc' => route('products.show', $product->slug),
                'lastmod' => $product->updated_at,
            ]));

        Drop::query()
            ->select(['slug', 'updated_at'])
            ->orderBy('id')
            ->get()
            ->each(fn (Drop $drop) => $urls->push([
                'loc' => route('drops.show', $drop->slug),
                'lastmod' => $drop->updated_at,
            ]));

        return response()
            ->view('sitemap', compact('urls'))
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    // ----------------------------------------------------------------
    //  NEWSLETTER
    // ----------------------------------------------------------------

    public function newsletterSubscribe(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $subscriber = NewsletterSubscriber::firstOrCreate(
            ['email' => Str::lower(trim($validated['email']))],
            ['subscribed_at' => now()]
        );

        $message = $subscriber->wasRecentlyCreated
            ? 'Votre inscription à la newsletter est confirmée.'
            : 'Cette adresse est déjà inscrite à la newsletter.';

        $request->session()->flash('newsletter_status', $message);

        return back();
    }

    // ----------------------------------------------------------------
    //  HELPER
    // ----------------------------------------------------------------

    protected function renderStaticPage(string $title, string $subtitle, string $content)
    {
        return view('pages.static', compact('title', 'subtitle', 'content'));
    }
}
