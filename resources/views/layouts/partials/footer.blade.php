{{-- =============================================================
     NOAD — FOOTER PARTAGÉ
     Inclus dans layouts/app.blade.php après </main>
     Sources fusionnées : whitelist (liens légaux) + home (newsletter)
============================================================= --}}

<footer class="noad-global-footer">

    <div class="noad-footer-inner">


        {{-- ── LIGNE HAUTE : BRAND + NEWSLETTER ──────────────────── --}}

        <div class="footer-top-row">


            {{-- IDENTITÉ --}}

            <div class="footer-brand-lockup">

                <div class="noad-logo-monogram font-mono">
                    <span>NO</span>
                    <span>AD</span>
                </div>

                <div class="footer-brand-copy">

                    <span class="footer-brand-name">
                        NOAD
                    </span>

                    <span class="footer-brand-sub">
                        NO ADVANTAGE
                    </span>

                    <span class="footer-brand-slogan font-mono">
                        DEFEND YOUR PRINCIPLES
                    </span>

                </div>

            </div>


            {{-- NEWSLETTER (fonctionnelle) --}}

            @if(Route::has('newsletter.subscribe'))

                <div class="footer-newsletter-block">

                    <span class="newsletter-label font-mono">
                        REJOIGNEZ LA COMMUNAUTÉ
                    </span>

                    <p class="newsletter-desc">
                        Les prochaines sorties, drops et actualités NOAD.
                    </p>

                    @if(session('newsletter_status'))
                        <p class="newsletter-desc" role="status">
                            {{ session('newsletter_status') }}
                        </p>
                    @endif

                    @error('email')
                        <p class="newsletter-desc" role="alert">{{ $message }}</p>
                    @enderror

                    <form
                        action="{{ route('newsletter.subscribe') }}"
                        method="POST"
                        class="newsletter-form-bar"
                    >
                        @csrf

                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Votre adresse e-mail"
                            required
                            class="input-newsletter font-mono"
                        >

                        <button
                            type="submit"
                            class="btn-newsletter-submit font-mono"
                            aria-label="S'inscrire à la newsletter"
                        >
                            →
                        </button>

                    </form>

                </div>

            @endif


        </div>


        {{-- ── NAVIGATION FOOTER ──────────────────────────────────── --}}

        <nav class="footer-main-nav font-mono">

            <a href="{{ route('shop.index') }}"
               class="{{ request()->routeIs('shop.*') ? 'is-active' : '' }}">
                BOUTIQUE
            </a>

            <a href="{{ route('drops.index') }}"
               class="{{ request()->routeIs('drops.*') ? 'is-active' : '' }}">
                DROPS
            </a>

            @if(Route::has('whitelist.index'))
                <a href="{{ route('whitelist.index') }}"
                   class="{{ request()->routeIs('whitelist.*') ? 'is-active' : '' }}">
                    WHITELIST
                </a>
            @endif

            <a href="{{ route('journal.index') }}"
               class="{{ request()->routeIs('journal.*') ? 'is-active' : '' }}">
                JOURNAL
            </a>

            <a href="{{ route('about') }}"
               class="{{ request()->routeIs('about*') ? 'is-active' : '' }}">
                À PROPOS
            </a>

            <a href="{{ route('contact') }}"
               class="{{ request()->routeIs('contact*') ? 'is-active' : '' }}">
                CONTACT
            </a>

        </nav>


        {{-- ── BARRE BASSE : LÉGAL + RÉSEAUX ─────────────────────── --}}

        <div class="footer-bottom-bar font-mono">


            {{-- LIENS LÉGAUX / PRATIQUES --}}

            <div class="footer-legal-links">

                <a href="{{ route('shipping') }}">
                    LIVRAISON
                </a>

                <span class="footer-sep">/</span>

                <a href="{{ route('returns') }}">
                    RETOURS
                </a>

                <span class="footer-sep">/</span>

                <a href="{{ route('faq') }}">
                    FAQ
                </a>

                <span class="footer-sep">/</span>

                <a href="{{ route('cgv') }}">
                    CGV
                </a>

                <span class="footer-sep">/</span>

                <a href="{{ route('legal') }}">
                    MENTIONS LÉGALES
                </a>

            </div>


            {{-- RÉSEAUX SOCIAUX --}}
            {{--
                ⚠  Remplacez href="#" par vos vraies URLs avant la mise en production.
                   Ex : https://www.instagram.com/noad_official
                        https://www.tiktok.com/@noad_official
            --}}

            <div class="footer-social-links">

                <a href="#" aria-label="Instagram NOAD">
                    INSTAGRAM
                </a>

                <a href="#" aria-label="TikTok NOAD">
                    TIKTOK
                </a>

                <a href="#" aria-label="YouTube NOAD">
                    YOUTUBE
                </a>

                <a href="#" aria-label="X (Twitter) NOAD">
                    X
                </a>

            </div>


        </div>


        {{-- COPYRIGHT --}}

        <div class="footer-copyright font-mono">
            © {{ date('Y') }} NOAD — NO ADVANTAGE. TOUS DROITS RÉSERVÉS.
        </div>


    </div>

</footer>


{{-- =============================================================
     NOAD FOOTER — STYLES
     Nommés noad-global-footer/* pour éviter tout conflit avec
     les classes inline des pages qui avaient leur propre footer.
============================================================= --}}

<style>

/* ── STRUCTURE ─────────────────────────────────────────────── */

.noad-global-footer {
    background-color: #080808;
    border-top: 1px solid #1a1a1a;
    padding: 56px 0 36px;
    color: #e5e5e5;
    font-family: 'Barlow Condensed', -apple-system, BlinkMacSystemFont, sans-serif;
}

.noad-global-footer a {
    color: inherit;
    text-decoration: none;
}

.noad-footer-inner {
    max-width: 1440px;
    margin: 0 auto;
    padding: 0 40px;
}


/* ── LIGNE HAUTE ───────────────────────────────────────────── */

.footer-top-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    border-bottom: 1px solid #1a1a1a;
    padding-bottom: 40px;
    margin-bottom: 32px;
    gap: 40px;
    flex-wrap: wrap;
}

.footer-brand-lockup {
    display: flex;
    gap: 16px;
    align-items: center;
}

.noad-logo-monogram {
    display: flex;
    flex-direction: column;
    font-size: 15px;
    font-weight: 900;
    line-height: 1;
    border: 1px solid #333333;
    padding: 6px 8px;
    color: #ffffff;
    font-family: 'SFMono-Regular', Consolas, Menlo, monospace;
}

.footer-brand-copy {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.footer-brand-name {
    font-size: 18px;
    font-weight: 900;
    letter-spacing: 0.1em;
    color: #ffffff;
}

.footer-brand-sub {
    font-size: 10px;
    letter-spacing: 0.15em;
    color: #777777;
}

.footer-brand-slogan {
    font-size: 9px;
    letter-spacing: 0.12em;
    color: #d32f2f;
    margin-top: 2px;
    font-family: 'SFMono-Regular', Consolas, Menlo, monospace;
}


/* ── NEWSLETTER ────────────────────────────────────────────── */

.footer-newsletter-block {
    max-width: 400px;
}

.newsletter-label {
    display: block;
    font-size: 11px;
    letter-spacing: 0.18em;
    color: #aaaaaa;
    margin-bottom: 6px;
    font-family: 'SFMono-Regular', Consolas, Menlo, monospace;
}

.newsletter-desc {
    font-size: 12px;
    color: #666666;
    margin: 0 0 14px;
    line-height: 1.5;
}

.newsletter-form-bar {
    display: flex;
    border: 1px solid #2a2a2a;
}

.input-newsletter {
    flex: 1;
    background: #101010;
    border: none;
    color: #cccccc;
    font-size: 11px;
    letter-spacing: 0.08em;
    padding: 10px 14px;
    outline: none;
    font-family: 'SFMono-Regular', Consolas, Menlo, monospace;
}

.input-newsletter::placeholder {
    color: #444444;
}

.btn-newsletter-submit {
    background: #1a1a1a;
    border: none;
    border-left: 1px solid #2a2a2a;
    color: #aaaaaa;
    font-size: 14px;
    padding: 10px 18px;
    cursor: pointer;
    transition: background 0.2s, color 0.2s;
    font-family: 'SFMono-Regular', Consolas, Menlo, monospace;
}

.btn-newsletter-submit:hover {
    background: #d32f2f;
    color: #ffffff;
}


/* ── NAVIGATION FOOTER ─────────────────────────────────────── */

.footer-main-nav {
    display: flex;
    gap: 28px;
    font-size: 11px;
    letter-spacing: 0.15em;
    color: #888888;
    margin-bottom: 32px;
    flex-wrap: wrap;
    font-family: 'SFMono-Regular', Consolas, Menlo, monospace;
}

.footer-main-nav a:hover {
    color: #ffffff;
}

.footer-main-nav a.is-active {
    color: #d32f2f;
    font-weight: bold;
}


/* ── BARRE BASSE ───────────────────────────────────────────── */

.footer-bottom-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-top: 1px solid #161616;
    padding-top: 24px;
    margin-bottom: 20px;
    flex-wrap: wrap;
    gap: 16px;
    font-family: 'SFMono-Regular', Consolas, Menlo, monospace;
}

.footer-legal-links {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    font-size: 9px;
    letter-spacing: 0.12em;
    color: #666666;
}

.footer-legal-links a:hover {
    color: #ffffff;
}

.footer-sep {
    color: #333333;
}

.footer-social-links {
    display: flex;
    gap: 20px;
    font-size: 9px;
    letter-spacing: 0.15em;
    color: #666666;
}

.footer-social-links a:hover {
    color: #ffffff;
}


/* ── COPYRIGHT ─────────────────────────────────────────────── */

.footer-copyright {
    font-size: 8px;
    letter-spacing: 0.12em;
    color: #3a3a3a;
    text-align: center;
    padding-top: 8px;
    font-family: 'SFMono-Regular', Consolas, Menlo, monospace;
}


/* ── RESPONSIVE ────────────────────────────────────────────── */

@media (max-width: 860px) {

    .footer-top-row {
        flex-direction: column;
        gap: 32px;
    }

    .footer-newsletter-block {
        max-width: 100%;
        width: 100%;
    }

}

@media (max-width: 640px) {

    .noad-footer-inner {
        padding: 0 20px;
    }

    .footer-bottom-bar {
        flex-direction: column;
        align-items: flex-start;
        gap: 20px;
    }

    .footer-main-nav {
        gap: 16px;
    }

}

</style>
