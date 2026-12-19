<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f6f7f2">
    <meta name="description" content="eGaza connects citizens with government institutes to make public services and updates easier to access.">
    <title>eGaza | Public services, made more accessible</title>
    <style>
        :root {
            color-scheme: light;
            --ink: #132d2b;
            --muted: #5e706c;
            --green: #176b58;
            --green-dark: #105544;
            --mint: #e4f1e9;
            --paper: #f6f7f2;
            --white: #fff;
            --line: #e2e8e1;
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            background: var(--paper);
            color: var(--ink);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            line-height: 1.6;
        }
        a { color: inherit; }
        .shell { width: min(1120px, calc(100% - 48px)); margin: 0 auto; }
        .topbar { display: flex; align-items: center; justify-content: space-between; padding: 26px 0; }
        .brand { display: inline-flex; align-items: center; gap: 11px; color: var(--ink); text-decoration: none; font-size: 19px; font-weight: 750; letter-spacing: -.04em; }
        .brand-mark { display: grid; width: 38px; height: 38px; place-items: center; border-radius: 12px; background: var(--green); color: var(--white); font-size: 15px; letter-spacing: -.06em; }
        .nav-link { color: var(--muted); font-size: 14px; font-weight: 650; text-decoration: none; }
        .nav-link:hover, .text-link:hover { color: var(--green-dark); }
        .hero { display: grid; grid-template-columns: 1.12fr .88fr; align-items: center; gap: 54px; padding: 78px 0 94px; }
        .eyebrow { display: inline-flex; align-items: center; gap: 9px; color: var(--green); font-size: 12px; font-weight: 800; letter-spacing: .13em; text-transform: uppercase; }
        .eyebrow::before { width: 22px; height: 2px; background: #79a88d; content: ""; }
        h1 { max-width: 650px; margin: 19px 0 20px; font-size: clamp(42px, 6vw, 68px); font-weight: 720; letter-spacing: -.065em; line-height: 1.06; }
        .hero-copy { max-width: 570px; color: var(--muted); font-size: 18px; }
        .actions { display: flex; flex-wrap: wrap; align-items: center; gap: 13px; margin-top: 30px; }
        .button { display: inline-flex; min-height: 48px; align-items: center; justify-content: center; padding: 0 19px; border: 1px solid transparent; border-radius: 9px; font-size: 14px; font-weight: 700; text-decoration: none; transition: background .15s ease, transform .15s ease; }
        .button:hover { transform: translateY(-1px); }
        .button-primary { background: var(--green); color: var(--white); }
        .button-primary:hover { background: var(--green-dark); }
        .button-secondary { border-color: #d7dfd7; background: transparent; color: var(--ink); }
        .button-secondary:hover { background: var(--white); }
        .preview { position: relative; overflow: hidden; min-height: 330px; padding: 28px; border: 1px solid #dfe9df; border-radius: 20px; background: linear-gradient(145deg, #e8f2e9 0%, #d9eae0 100%); }
        .preview::before, .preview::after { position: absolute; border: 1px solid rgba(23, 107, 88, .12); border-radius: 50%; content: ""; }
        .preview::before { top: -110px; right: -80px; width: 300px; height: 300px; }
        .preview::after { right: -35px; bottom: -180px; width: 360px; height: 360px; }
        .preview-card { position: relative; z-index: 1; width: min(100%, 360px); margin: 7px auto; padding: 22px; border: 1px solid rgba(255,255,255,.8); border-radius: 14px; background: rgba(255,255,255,.9); box-shadow: 0 18px 45px rgba(31, 74, 57, .1); }
        .preview-head { display: flex; align-items: center; justify-content: space-between; padding-bottom: 17px; border-bottom: 1px solid var(--line); font-size: 13px; font-weight: 750; }
        .status { padding: 5px 9px; border-radius: 999px; background: var(--mint); color: var(--green); font-size: 10px; font-weight: 800; }
        .preview-item { display: flex; gap: 13px; align-items: flex-start; padding-top: 18px; }
        .preview-icon { display: grid; width: 36px; height: 36px; flex: 0 0 36px; place-items: center; border-radius: 10px; background: #eef4ed; color: var(--green); font-size: 15px; font-weight: 800; }
        .preview-item strong { display: block; font-size: 12px; }
        .preview-item span { display: block; margin-top: 3px; color: var(--muted); font-size: 11px; }
        .section { padding: 72px 0; }
        .section-heading { max-width: 640px; margin-bottom: 31px; }
        .section-heading h2 { margin: 10px 0 9px; font-size: clamp(29px, 4vw, 41px); letter-spacing: -.045em; line-height: 1.2; }
        .section-heading p { margin: 0; color: var(--muted); }
        .cards { display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; }
        .card { min-height: 210px; padding: 22px; border: 1px solid var(--line); border-radius: 13px; background: var(--white); }
        .card-icon { display: grid; width: 40px; height: 40px; place-items: center; border-radius: 11px; background: var(--mint); color: var(--green); font-size: 14px; font-weight: 800; }
        .card h3 { margin: 18px 0 7px; font-size: 16px; letter-spacing: -.02em; }
        .card p { margin: 0; color: var(--muted); font-size: 13px; }
        .how { display: grid; grid-template-columns: .8fr 1.2fr; gap: 60px; align-items: start; padding: 58px; border-radius: 18px; background: #173c35; color: var(--white); }
        .how .eyebrow { color: #a9d8bd; }
        .how h2 { margin: 14px 0; font-size: clamp(28px, 4vw, 38px); letter-spacing: -.05em; line-height: 1.18; }
        .how-intro { color: #c3d6cf; font-size: 14px; }
        .steps { display: grid; gap: 19px; }
        .step { display: grid; grid-template-columns: 34px 1fr; gap: 13px; }
        .step-number { display: grid; width: 30px; height: 30px; place-items: center; border: 1px solid #55786d; border-radius: 50%; color: #b7e0c8; font-size: 12px; font-weight: 750; }
        .step strong { display: block; font-size: 14px; }
        .step p { margin: 3px 0 0; color: #c3d6cf; font-size: 13px; }
        .api-note { display: flex; justify-content: space-between; align-items: center; gap: 30px; margin: 64px 0; padding: 26px 29px; border: 1px solid var(--line); border-radius: 13px; background: #fff; }
        .api-note h2 { margin: 0 0 4px; font-size: 17px; }
        .api-note p { margin: 0; color: var(--muted); font-size: 13px; }
        .text-link { color: var(--green); font-size: 13px; font-weight: 750; text-decoration: none; white-space: nowrap; }
        footer { padding: 24px 0 34px; border-top: 1px solid var(--line); color: var(--muted); font-size: 12px; }
        .footer-inner { display: flex; justify-content: space-between; gap: 20px; }
        @media (max-width: 800px) {
            .hero { grid-template-columns: 1fr; gap: 38px; padding: 55px 0 70px; }
            .preview { min-height: 290px; }
            .cards { grid-template-columns: repeat(2, 1fr); }
            .how { grid-template-columns: 1fr; gap: 30px; padding: 34px; }
        }
        @media (max-width: 520px) {
            .shell { width: min(100% - 32px, 1120px); }
            .topbar { padding: 19px 0; }
            .hero { padding: 45px 0 55px; }
            .hero-copy { font-size: 16px; }
            .cards { grid-template-columns: 1fr; }
            .card { min-height: auto; }
            .api-note, .footer-inner { align-items: flex-start; flex-direction: column; }
            .api-note { margin: 42px 0; }
        }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after { transition-duration: .01ms !important; }
        }
    </style>
</head>
<body>
    <header class="shell topbar">
        <a class="brand" href="#top" aria-label="eGaza home">
            <span class="brand-mark" aria-hidden="true">eG</span>
            <span>eGaza</span>
        </a>
        <a class="nav-link" href="https://github.com/MuntahaSh/eGaza-backend">View project on GitHub <span aria-hidden="true">&#8599;</span></a>
    </header>

    <main id="top">
        <section class="shell hero" aria-labelledby="hero-title">
            <div>
                <div class="eyebrow">A civic services platform</div>
                <h1 id="hero-title">Public services, closer to everyone.</h1>
                <p class="hero-copy">eGaza brings citizens, government institutes, and employees together in one place to share updates and make public services easier to request and manage.</p>
                <div class="actions">
                    <a class="button button-primary" href="#services">Explore the platform</a>
                    <a class="button button-secondary" href="https://github.com/MuntahaSh/eGaza-backend/blob/main/routes/api.php">Browse the API</a>
                </div>
            </div>
            <div class="preview" aria-label="Examples of services provided by eGaza">
                <div class="preview-card">
                    <div class="preview-head"><span>Services at a glance</span><span class="status">CONNECTED</span></div>
                    <div class="preview-item"><span class="preview-icon" aria-hidden="true">01</span><div><strong>Public announcements</strong><span>Updates from government institutes</span></div></div>
                    <div class="preview-item"><span class="preview-icon" aria-hidden="true">02</span><div><strong>Service requests</strong><span>Submit and follow requests</span></div></div>
                    <div class="preview-item"><span class="preview-icon" aria-hidden="true">03</span><div><strong>Complaints and support</strong><span>Track progress with the responsible team</span></div></div>
                </div>
            </div>
        </section>

        <section class="shell section" id="services" aria-labelledby="services-title">
            <div class="section-heading">
                <div class="eyebrow">What the platform supports</div>
                <h2 id="services-title">One connection for everyday civic needs.</h2>
                <p>The eGaza backend provides the API and workflows behind these services for a connected client application.</p>
            </div>
            <div class="cards">
                <article class="card"><span class="card-icon" aria-hidden="true">01</span><h3>Announcements</h3><p>Institutes publish updates; citizens can browse, like, and comment on announcements.</p></article>
                <article class="card"><span class="card-icon" aria-hidden="true">02</span><h3>Service requests</h3><p>Citizens submit requests and staff can assign them, manage them, and update their status.</p></article>
                <article class="card"><span class="card-icon" aria-hidden="true">03</span><h3>Complaints</h3><p>Submit complaints and support assignment and status tracking across institute teams.</p></article>
                <article class="card"><span class="card-icon" aria-hidden="true">04</span><h3>Community and bills</h3><p>Messaging, follows, notifications, and bill-management workflows help people stay connected.</p></article>
            </div>
        </section>

        <section class="shell how" aria-labelledby="how-title">
            <div>
                <div class="eyebrow">How it works</div>
                <h2 id="how-title">A backend that connects people and services.</h2>
                <p class="how-intro">This deployed page introduces the project. The backend exposes API endpoints used by the eGaza client application; it is not itself the citizen-facing dashboard.</p>
            </div>
            <div class="steps">
                <div class="step"><span class="step-number">1</span><div><strong>People access the platform</strong><p>Citizens, government institutes, and employees sign in with role-based access.</p></div></div>
                <div class="step"><span class="step-number">2</span><div><strong>Requests reach the right team</strong><p>Authenticated API workflows support service requests, complaints, and institute updates.</p></div></div>
                <div class="step"><span class="step-number">3</span><div><strong>Updates keep everyone informed</strong><p>Notifications and status changes help users follow what happens next.</p></div></div>
            </div>
        </section>

        <section class="shell api-note" aria-label="Developer information">
            <div><h2>For developers</h2><p>Explore the API routes and source code in the GitHub repository.</p></div>
            <a class="text-link" href="https://github.com/MuntahaSh/eGaza-backend">Open the eGaza backend repository <span aria-hidden="true">&#8594;</span></a>
        </section>
    </main>

    <footer>
        <div class="shell footer-inner"><span>eGaza Backend</span><span>Connecting citizens with public services.</span></div>
    </footer>
</body>
</html>
