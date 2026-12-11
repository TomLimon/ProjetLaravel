<script setup lang="ts">
import { Head } from '@inertiajs/vue3';

const quests = [
    {
        number: '1',
        label: 'CHOISIS TON DÉFI',
        title: 'Rejoins une jam',
        text: 'Un thème, des règles et un compte à rebours. Trouve le défi qui te donne envie de créer.',
    },
    {
        number: '2',
        label: 'PASSE EN MODE CRÉATION',
        title: 'Construis ton jeu',
        text: 'Seul ou en équipe, transforme ton idée en jeu ou en prototype avant la fin du temps imparti.',
    },
    {
        number: '3',
        label: 'À TOI DE JOUER',
        title: 'Partage et explore',
        text: 'Publie ta création, teste les jeux de la communauté et partage tes évaluations.',
    },
];
</script>

<template>
    <Head title="JamHub — À toi de créer" />

    <div class="jamhub">
        <header class="header">
            <div class="navigation container">
                <a href="#" class="logo" aria-label="JamHub, accueil"
                    ><span class="logo-mark" aria-hidden="true">+</span>Jam<span
                        >Hub</span
                    ></a
                >
                <nav aria-label="Navigation principale">
                    <a href="#jams">Les game jams</a>
                    <a href="#concept"
                        >Le concept <span aria-hidden="true">↗</span></a
                    >
                </nav>
            </div>
        </header>

        <main class="container">
            <section class="hero" aria-labelledby="welcome-title">
                <div>
                    <p class="eyebrow">
                        <span class="status-dot" aria-hidden="true"></span> LE
                        POINT DE RENCONTRE DES CRÉATEURS
                    </p>
                    <h1 id="welcome-title">
                        Une idée.<br />Un défi.<br /><span
                            >Ton prochain jeu.</span
                        >
                    </h1>
                    <p class="intro">
                        Transforme tes idées en terrain de jeu. Rejoins une game
                        jam, crée ton prototype et fais-le découvrir à la
                        communauté.
                    </p>
                    <a href="#jams" class="start-button"
                        >Explorer les jams <span aria-hidden="true">→</span></a
                    >
                    <p class="hero-note">
                        En solo ou en équipe. Tous les niveaux sont les
                        bienvenus.
                    </p>
                </div>

                <div class="arcade" aria-hidden="true">
                    <div class="arcade-bar">
                        <span>JAMHUB / CREATIVE MODE</span><span>● ● ●</span>
                    </div>
                    <div class="arcade-screen">
                        <span class="screen-label">PLAYER ONE, READY?</span>
                        <svg
                            class="controller"
                            viewBox="0 0 280 180"
                            fill="none"
                        >
                            <path
                                d="M76 39H204L218 53L250 132V149L236 163H214L174 129H106L66 163H44L30 149V132L62 53Z"
                                fill="#b9a2ff"
                                stroke="#e1d5ff"
                                stroke-width="5"
                                stroke-linejoin="round"
                            />
                            <path
                                d="M74 66H91V83H108V100H91V117H74V100H57V83H74Z"
                                fill="#211637"
                            />
                            <circle cx="198" cy="79" r="11" fill="#d5fa70" />
                            <circle cx="222" cy="103" r="11" fill="#211637" />
                            <rect
                                x="119"
                                y="96"
                                width="15"
                                height="6"
                                rx="3"
                                fill="#211637"
                            />
                            <rect
                                x="143"
                                y="96"
                                width="15"
                                height="6"
                                rx="3"
                                fill="#211637"
                            />
                            <path
                                d="M140 39V20H161V4"
                                stroke="#e1d5ff"
                                stroke-width="5"
                            />
                        </svg>
                        <span class="screen-title">MAKE. PLAY. REPEAT.</span>
                        <span class="screen-caption"
                            >Ta prochaine aventure commence par une idée.</span
                        >
                    </div>
                    <div class="arcade-bottom">
                        <span>✦ IMAGINATION SANS LIMITE</span
                        ><span>INSERT IDEA ↵</span>
                    </div>
                </div>
            </section>

            <section
                id="jams"
                class="jams-section"
                aria-labelledby="jams-title"
            >
                <div class="section-heading">
                    <div>
                        <p class="eyebrow">CHOISIS TA PROCHAINE AVENTURE</p>
                        <h2 id="jams-title">
                            Le tableau des jams<span>.</span>
                        </h2>
                    </div>
                    <span class="tag">EN PRÉPARATION</span>
                </div>
                <div class="empty-state">
                    <span class="empty-icon" aria-hidden="true">⌁</span>
                    <div>
                        <h3>Le prochain défi se prépare.</h3>
                        <p>
                            Les premières game jams arriveront ici. En
                            attendant, affûte tes idées !
                        </p>
                    </div>
                    <span class="empty-decoration" aria-hidden="true"
                        >[ ? ]</span
                    >
                </div>
            </section>

            <section
                id="concept"
                class="concept-section"
                aria-labelledby="concept-title"
            >
                <p class="eyebrow">LE TUTO AVANT DE TE LANCER</p>
                <h2 id="concept-title">
                    Trois étapes. À toi de jouer<span>.</span>
                </h2>
                <div class="quests">
                    <article
                        v-for="quest in quests"
                        :key="quest.number"
                        class="quest"
                    >
                        <div class="quest-top">
                            <span class="quest-number">{{ quest.number }}</span
                            ><span aria-hidden="true">↗</span>
                        </div>
                        <p class="quest-label">{{ quest.label }}</p>
                        <h3>{{ quest.title }}</h3>
                        <p class="quest-description">{{ quest.text }}</p>
                    </article>
                </div>
            </section>
        </main>

        <footer class="footer container">
            <span class="footer-brand">JamHub<span>✦</span></span>
            <p>De petites idées. De grandes aventures.</p>
            <a href="#">Retour en haut ↑</a>
        </footer>
    </div>
</template>

<style scoped>
.jamhub {
    min-height: 100vh;
    background: #111116;
    color: #f4f3f7;
    font-family: inherit;
}
.container {
    width: min(1120px, calc(100% - 48px));
    margin-inline: auto;
}
a {
    text-decoration: none;
}
a:focus-visible {
    outline: 2px solid #d5fa70;
    outline-offset: 6px;
}
.header {
    border-bottom: 1px solid #29282f;
}
.navigation {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    padding-block: 24px;
}
.logo {
    display: inline-flex;
    align-items: center;
    color: #f4f3f7;
    font-size: 25px;
    font-weight: 850;
    letter-spacing: -1px;
}
.logo > span:last-child {
    color: #d5fa70;
}
.logo-mark {
    display: grid;
    place-items: center;
    width: 30px;
    height: 30px;
    margin-right: 10px;
    background: #d5fa70;
    color: #111116;
    font: bold 30px monospace;
    box-shadow: 3px 3px 0 #53652a;
}
nav {
    display: flex;
    flex-wrap: wrap;
    gap: 28px;
    font-size: 14px;
}
nav a,
.footer a {
    color: #b6b3c1;
    transition: color 0.15s;
}
nav a:hover,
.footer a:hover {
    color: #d5fa70;
}
nav a span {
    color: #d5fa70;
    margin-left: 5px;
}
.hero {
    display: grid;
    grid-template-columns: 1.15fr 1fr;
    align-items: center;
    gap: 64px;
    padding-block: 88px;
}
.eyebrow {
    display: flex;
    align-items: center;
    gap: 9px;
    color: #b9a2ff;
    font:
        11px/1.7 ui-monospace,
        monospace;
    letter-spacing: 1.3px;
}
.status-dot {
    width: 7px;
    height: 7px;
    flex-shrink: 0;
    background: #d5fa70;
}
h1 {
    margin-top: 20px;
    font-size: clamp(40px, 4.7vw, 62px);
    font-weight: 850;
    letter-spacing: -2.5px;
    line-height: 1.08;
}
h1 > span {
    color: #d5fa70;
}
.intro {
    max-width: 470px;
    margin-top: 24px;
    color: #b6b3c1;
    font-size: 16px;
    line-height: 1.8;
}
.start-button {
    display: inline-flex;
    align-items: center;
    gap: 32px;
    margin-top: 28px;
    padding: 15px 22px;
    background: #d5fa70;
    color: #171b10;
    border: 1px solid #d5fa70;
    box-shadow: 4px 4px 0 #53652a;
    font-size: 14px;
    font-weight: 750;
    transition:
        transform 0.15s,
        box-shadow 0.15s;
}
.start-button:hover {
    transform: translate(2px, 2px);
    box-shadow: 2px 2px 0 #53652a;
}
.hero-note {
    margin-top: 20px;
    color: #9c98ab;
    font-size: 12px;
    line-height: 1.7;
}
.arcade {
    overflow: hidden;
    border: 1px solid #554572;
    border-radius: 12px;
    background: #1b1725;
    box-shadow: 8px 8px 0 #0b0b0e;
    transform: rotate(2deg);
}
.arcade-bar,
.arcade-bottom {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    padding: 15px 18px;
    color: #c3aedf;
    font:
        9px/1.6 ui-monospace,
        monospace;
    letter-spacing: 1px;
}
.arcade-bar {
    border-bottom: 1px solid #443453;
}
.arcade-screen {
    display: flex;
    min-height: 305px;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 24px 12px;
    background-color: #211a30;
    background-image:
        linear-gradient(#aa91dc0c 1px, transparent 1px),
        linear-gradient(90deg, #aa91dc0c 1px, transparent 1px);
    background-size: 24px 24px;
}
.screen-label {
    color: #d5fa70;
    font:
        10px ui-monospace,
        monospace;
    letter-spacing: 2px;
}
.controller {
    width: 245px;
    max-width: 100%;
    margin-block: 15px;
    filter: drop-shadow(0 10px 0 #100c1d);
}
.screen-title {
    font:
        bold 15px ui-monospace,
        monospace;
    letter-spacing: 1px;
}
.screen-caption {
    margin-top: 10px;
    text-align: center;
    color: #b5a7c8;
    font-size: 11px;
}
.arcade-bottom {
    border-top: 1px solid #443453;
    font-size: 8px;
}
.jams-section,
.concept-section {
    scroll-margin-top: 32px;
    padding-block: 40px;
}
.jams-section {
    border-top: 1px solid #29282f;
}
.section-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
}
h2 {
    margin-top: 10px;
    font-size: clamp(24px, 3vw, 30px);
    font-weight: 750;
    letter-spacing: -1px;
    line-height: 1.3;
}
h2 > span {
    color: #d5fa70;
}
.tag {
    padding: 7px 10px;
    border: 1px solid #45402d;
    color: #e7cf89;
    background: #242117;
    font:
        10px ui-monospace,
        monospace;
    letter-spacing: 1px;
}
.empty-state {
    display: flex;
    align-items: center;
    gap: 20px;
    margin-top: 24px;
    padding: 28px;
    border: 1px dashed #46424f;
    background: #18171e;
}
.empty-icon {
    display: grid;
    place-items: center;
    width: 48px;
    height: 48px;
    flex-shrink: 0;
    border: 1px solid #4d3e67;
    color: #b9a2ff;
    background: #292136;
    font-size: 32px;
}
h3 {
    font-size: 18px;
    font-weight: 700;
}
.empty-state p {
    margin-top: 6px;
    color: #a8a4b5;
    font-size: 14px;
    line-height: 1.7;
}
.empty-decoration {
    margin-left: auto;
    color: #686074;
    font:
        24px ui-monospace,
        monospace;
    white-space: nowrap;
}
.concept-section {
    padding-bottom: 72px;
}
.quests {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
    margin-top: 28px;
}
.quest {
    padding: 24px;
    border: 1px solid #33303d;
    background: #1a1921;
}
.quest-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    color: #736a86;
}
.quest-number {
    color: #b9a2ff;
    font:
        bold 24px ui-monospace,
        monospace;
}
.quest-label {
    margin-top: 28px;
    color: #b9a2ff;
    font:
        9px/1.7 ui-monospace,
        monospace;
    letter-spacing: 1px;
}
.quest h3 {
    margin-top: 8px;
}
.quest-description {
    margin-top: 10px;
    color: #a8a4b5;
    font-size: 14px;
    line-height: 1.8;
}
.footer {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding-block: 24px;
    border-top: 1px solid #29282f;
    color: #9c98ab;
    font-size: 12px;
}
.footer-brand {
    color: #f4f3f7;
    font-size: 16px;
    font-weight: 750;
}
.footer-brand span {
    margin-left: 8px;
    color: #d5fa70;
}
@media (max-width: 800px) {
    .hero {
        grid-template-columns: 1fr;
        gap: 40px;
        padding-block: 52px;
    }
    .arcade {
        width: min(420px, 95%);
        justify-self: center;
    }
    .quests {
        grid-template-columns: 1fr;
    }
    .quest-label {
        margin-top: 18px;
    }
}
@media (max-width: 480px) {
    .container {
        width: calc(100% - 32px);
    }
    .navigation {
        flex-wrap: wrap;
        gap: 20px;
    }
    nav {
        gap: 20px;
        font-size: 13px;
    }
    .empty-state {
        align-items: flex-start;
        padding: 20px;
        gap: 14px;
    }
    .empty-decoration {
        display: none;
    }
    h1 {
        letter-spacing: -1.5px;
    }
}
@media (prefers-reduced-motion: reduce) {
    .start-button {
        transition: none;
    }
}
</style>
