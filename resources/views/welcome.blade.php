<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>TinyToes — Trusted, Verified Nanny Care in India</title>
    <meta
      name="description"
      content="TinyToes connects Indian families with verified, trained nannies for live-in, day, Japa and flexi childcare. Aadhaar-verified, police-checked, first-aid trained."
    />
    <meta property="og:title" content="TinyToes — Trusted Nanny Care" />
    <meta
      property="og:description"
      content="Verified, trained nannies for every stage of life."
    />
    <meta property="og:type" content="website" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}" />
    <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('favicon.png') }}" />
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&family=Nunito:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <style>
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }
      :root {
        --teal: #582888;
        --teal-dark: #582888;
        --teal-light: #f1edf7;
        --yellow: #f8c848;
        --peach: #f85880;
        --cream: #fffaf5;
        --grey: #4a4a4a;
        --white: #fff;
        --green: #782f28;
        --green-dark: #582888;
        --red: #783018;
        --red-dark: #582888;
        --shadow: 0 8px 24px rgba(88, 40, 136, 0.10);
        --shadow-sm: 0 3px 12px rgba(88, 40, 136, 0.07);
        --shadow-lg: 0 16px 40px rgba(88, 40, 136, 0.14);
        --radius: 18px;
      }
      body {
        font-family: "Nunito", sans-serif;
        color: var(--grey);
        background: #fffaf5;
        line-height: 1.6;
        -webkit-font-smoothing: antialiased;
      }
      h1,
      h2,
      h3,
      h4 {
        font-family: "Quicksand", sans-serif;
        color: var(--teal-dark);
      }
      a {
        text-decoration: none;
        color: inherit;
      }
      img {
        max-width: 100%;
        display: block;
      }
      .container {
        width: 90%;
        max-width: 1150px;
        margin: 0 auto;
      }
      .btn {
        display: inline-block;
        background: #f85880;
        color: #fff;
        padding: 12px 26px;
        border-radius: 50px;
        font-weight: 700;
        font-family: "Quicksand", sans-serif;
        transition: 0.25s;
        border: none;
        cursor: pointer;
        font-size: 0.95rem;
      }
      .btn:hover {
        background: #582888;
        transform: translateY(-2px);
      }
      .btn-outline {
        background: transparent;
        border: 2px solid var(--teal);
        color: var(--teal);
      }
      .btn-outline:hover {
        background: var(--teal);
        color: #fff;
      }
      .btn-wa {
        background: #25d366;
      }
      .btn-wa:hover {
        background: #1eb955;
      }
      section {
        padding: 70px 0;
      }
      .section-title {
        text-align: center;
        margin-bottom: 12px;
        font-size: 2rem;
      }
      .section-sub {
        text-align: center;
        max-width: 680px;
        margin: 0 auto 44px;
        color: #666;
      }

      /* HEADER */
      header {
        background: #fff;
        box-shadow: var(--shadow-sm);
        position: sticky;
        top: 0;
        z-index: 100;
      }
      .nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 14px 0;
      }
      .logo {
        font-family: "Quicksand", sans-serif;
        font-size: 1.55rem;
        font-weight: 700;
        color: var(--teal-dark);
        letter-spacing: -0.3px;
      }
      .logo img {
        height: 64px;
        width: auto;
        object-fit: contain;
      }
      .nav-links {
        display: flex;
        gap: 24px;
        font-weight: 600;
        font-size: 0.93rem;
      }
      .nav-links a:hover {
        color: #f85880;
      }
      .menu-toggle {
        display: none;
        font-size: 1.8rem;
        background: none;
        border: none;
        color: var(--teal);
        cursor: pointer;
      }

      /* HERO & TRUST BANNER CONTAINMENT FIX */
      .hero {
        position: relative;
        min-height: 520px;
        padding: 0;
        overflow: hidden;
        background: #fffaf5;
      }
      .hero-grid {
        position: relative;
        z-index: 3;
        min-height: 520px;
      }
      .hero-copy {
        position: relative;
        z-index: 20;
      }
      .testimonials {
        position: relative;
        height: 290px;
        padding: 0;
        background: #fff;
        overflow: hidden;
      }
      .trust-band {
        position: absolute;
        left: 0;
        right: 0;
        top: 48px;
        bottom: 38px;
        background: #19295e;
        overflow: visible;
        z-index: 1;
      }

      /* HERO */
      .hero {
        position: relative;
        min-height: 520px;
        padding: 0;
        overflow: hidden;
        background: #fffaf5;
      }
      .hero-grid {
        position: relative;
        z-index: 3;
        width: 92%;
        max-width: 1450px;
        min-height: 520px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 43% 57%;
        align-items: center;
      }
      .hero-copy {
        position: relative;
        z-index: 20;
        grid-column: 1;
        grid-row: 1;
        max-width: 590px;
        padding: 48px 36px 48px 0;
      }
      .hero .tagline {
        color: #b64a67;
        text-transform: uppercase;
        letter-spacing: 2.5px;
        font-size: .78rem;
        font-weight: 800;
        margin-bottom: 14px;
      }
      .hero h1 {
        max-width: 590px;
        font-family: Georgia, "Times New Roman", serif;
        color: #19295e;
        font-size: clamp(3rem, 4.2vw, 5.2rem);
        line-height: 1.02;
        letter-spacing: -2.5px;
        margin-bottom: 18px;
      }
      .hero h1 span { color: #a84c65; }
      .hero p {
        max-width: 520px;
        color: #697890;
        font-size: 1.08rem;
        line-height: 1.55;
        margin-bottom: 26px;
      }
      .hero-cta { display: flex; gap: 12px; margin-bottom: 20px; }
      .hero-cta .btn {
        min-width: 145px;
        text-align: center;
        padding: 14px 24px;
        background: #19295e;
        border-radius: 999px;
      }
      .hero-cta .btn:hover { background: #582888; }
      .hero-cta .btn-wa {
        min-width: 220px;
        background: #fff;
        color: #0aa65b;
        border: 2px solid #17bc68;
      }
      .badges { display: flex; flex-wrap: wrap; gap: 8px; }
      .badge {
        background: rgba(255,255,255,.92);
        box-shadow: 0 4px 14px rgba(31,48,73,.08);
        padding: 7px 11px;
        border-radius: 999px;
        font-size: .76rem;
        color: #43536d;
      }
      .badge::before { color: #582888; }

      /* SERVICES */
      .services {
        background:
          radial-gradient(circle at 10% 20%, rgba(248, 88, 128, .06), transparent 20%),
          linear-gradient(180deg, #fffaf5 0%, #fff 100%);
        padding: 84px 0;
      }
      .services .section-title {
        position: relative;
        display: table;
        margin: 0 auto 12px;
        font-size: 2.35rem;
        letter-spacing: -1px;
      }
      .services .section-title::before {
        content: "CARE FOR EVERY STAGE";
        display: block;
        margin-bottom: 8px;
        color: #b64a67;
        font-family: "Nunito", sans-serif;
        font-size: .72rem;
        font-weight: 800;
        letter-spacing: 2.4px;
        text-align: center;
      }
      .services .section-title::after {
        content: "";
        display: block;
        width: 54px;
        height: 4px;
        margin: 14px auto 0;
        border-radius: 999px;
        background: linear-gradient(90deg, #582888, #f85880);
      }
      .services .section-sub {
        margin-bottom: 38px;
      }
      .sgrid {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 22px;
      }
      .scard {
        grid-column: span 2;
        background: rgba(255,255,255,.96);
        border: 1px solid rgba(88,40,136,.07);
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 12px 35px rgba(88,40,136,.08);
        display: flex;
        flex-direction: column;
        transition: .35s ease;
      }
      .scard:nth-child(4),
      .scard:nth-child(5) {
        grid-column: span 3;
      }
      .scard:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 45px rgba(88,40,136,.14);
        border-color: rgba(248,88,128,.22);
      }
      .sfig {
        height: 210px;
        overflow: hidden;
        background: #f0f0f0;
        position: relative;
      }
      .sfig::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, transparent 55%, rgba(42,32,68,.18));
        pointer-events: none;
      }
      .sfig img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .55s ease;
      }
      .scard:hover .sfig img {
        transform: scale(1.06);
      }
      .sbody {
        padding: 22px;
        display: flex;
        flex-direction: column;
        flex: 1;
      }
      .scard h3 {
        font-size: 1.28rem;
        margin-bottom: 7px;
        line-height: 1.2;
      }
      .scard > p,
      .sbody > p {
        min-height: 44px;
        font-size: .92rem;
        color: #737786;
      }
      .sfee {
        background: linear-gradient(135deg, #fdf0f4, #f7f3fb);
        border: 1px solid rgba(248,88,128,.08);
        border-radius: 14px;
        padding: 12px 14px;
        margin-top: 14px;
        font-size: .82rem;
      }
      .sfee .row {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        padding: 4px 0;
        flex-wrap: wrap;
      }
      .sfee .label {
        color: #6d6673;
      }
      .sfee strong {
        color: #582888;
        white-space: nowrap;
      }
      .scard .btn {
        margin-top: 18px;
        width: 100%;
        padding: 11px;
        font-size: .88rem;
        text-align: center;
        border-radius: 999px;
        background: #fff;
      }
      .scard .btn:hover {
        background: #582888;
        color: #fff;
      }
      .soon {
        background: linear-gradient(145deg, #fbfafc, #f5f2f8);
      }
      .soon:hover {
        transform: none;
      }
      .soon .sfig {
        height: 210px;
        position: relative;
      }
      .soon-badge {
        position: absolute;
        top: 14px;
        left: 14px;
        z-index: 3;
        background: #fff;
        color: #582888;
        box-shadow: 0 6px 18px rgba(88,40,136,.12);
      }

      /* PRICING */
      .plans {
        background:
          radial-gradient(circle at 90% 15%, rgba(248,88,128,.07), transparent 24%),
          linear-gradient(180deg, #fff 0%, #fffaf5 100%);
        padding: 88px 0;
      }
      .plans > .container > .section-title {
        position: relative;
        display: table;
        margin: 0 auto 10px;
        font-size: 2.35rem;
        letter-spacing: -1px;
      }
      .plans > .container > .section-title::before {
        content: "PLANS & PRICING";
        display: block;
        margin-bottom: 10px;
        color: #b64a67;
        font-family: "Nunito", sans-serif;
        font-size: .72rem;
        font-weight: 800;
        letter-spacing: 2.5px;
        text-align: center;
      }
      .plans > .container > .section-title::after {
        content: "";
        display: block;
        width: 54px;
        height: 4px;
        margin: 14px auto 0;
        border-radius: 999px;
        background: linear-gradient(90deg, #582888, #f85880);
      }
      .plans .section-sub { margin-bottom: 8px; }
      .tabs {
        display: inline-flex;
        position: relative;
        left: 50%;
        transform: translateX(-50%);
        justify-content: center;
        gap: 4px;
        flex-wrap: nowrap;
        margin: 24px 0 42px;
        padding: 6px;
        border: 1px solid #ebe6ef;
        border-radius: 999px;
        background: #f8f5fa;
      }
      .tab {
        font-family: "Quicksand", sans-serif;
        font-weight: 700;
        font-size: .91rem;
        padding: 12px 22px;
        border-radius: 999px;
        border: 0;
        background: transparent;
        color: #706778;
        cursor: pointer;
        transition: .25s ease;
        white-space: nowrap;
      }
      .tab:hover { color: #582888; }
      .tab.active {
        background: #19295e;
        color: #fff;
        box-shadow: 0 8px 20px rgba(25,41,94,.16);
      }
      .panel { display: none; }
      .panel.active { display: block; }
      .panel-head {
        text-align: left;
        margin-bottom: 22px;
        padding: 22px 24px;
        border: 1px solid #eee8f1;
        border-radius: 18px;
        background: rgba(255,255,255,.78);
      }
      .panel-head h3 { font-size: 1.35rem; margin-bottom: 4px; }
      .panel-head p { color: #77717d; font-size: .93rem; }
      .pgrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 22px;
        align-items: stretch;
      }
      .pcard {
        background: rgba(255,255,255,.96);
        border: 1px solid #e9e3ed;
        border-radius: 22px;
        padding: 30px 26px 24px;
        box-shadow: 0 12px 35px rgba(88,40,136,.08);
        display: flex;
        flex-direction: column;
        position: relative;
        overflow: visible;
        transition: .35s ease;
      }
      .pcard:hover {
        transform: translateY(-8px);
        border-color: rgba(248,88,128,.35);
        box-shadow: 0 20px 45px rgba(88,40,136,.14);
      }
      .pcard.featured {
        border: 2px solid #f85880;
        background: linear-gradient(180deg, #fff 0%, #fff8fa 100%);
      }
      .pcard.featured::after {
        content: "Most Popular";
        position: absolute;
        top: -13px;
        right: 18px;
        background: #f85880;
        color: #fff;
        padding: 5px 14px;
        border-radius: 999px;
        font-size: .68rem;
        font-weight: 800;
        letter-spacing: .4px;
        box-shadow: 0 7px 18px rgba(248,88,128,.24);
      }
      .pname {
        font-family: "Quicksand", sans-serif;
        font-size: 1.28rem;
        font-weight: 800;
        color: #19295e;
      }
      .pvalid {
        display: inline-block;
        background: #f1edf7;
        color: #582888;
        font-size: .72rem;
        font-weight: 800;
        padding: 5px 11px;
        border-radius: 999px;
        margin: 10px 0 18px;
        align-self: flex-start;
      }
      .pprice {
        font-family: Georgia, "Times New Roman", serif;
        font-size: 2.45rem;
        font-weight: 700;
        color: #19295e;
        line-height: 1;
      }
      .pgst {
        font-size: .78rem;
        color: #92909a;
        margin: 8px 0 18px;
      }
      .pdesc {
        min-height: 48px;
        font-size: .91rem;
        color: #66636c;
        margin-bottom: 16px;
      }
      .psal {
        background: linear-gradient(135deg, #fff1f4, #f8f4fb);
        border: 1px solid rgba(248,88,128,.08);
        border-radius: 12px;
        padding: 12px 14px;
        font-size: .82rem;
        color: #776d78;
        margin-bottom: 20px;
      }
      .psal strong { color: #582888; }
      .pcard .btn {
        margin-top: auto;
        width: 100%;
        padding: 12px;
        border-radius: 999px;
        font-size: .88rem;
        background: #19295e;
      }
      .pcard.featured .btn { background: #f85880; }
      .pcard.featured .btn:hover { background: #582888; }
      .gst-note {
        text-align: center;
        font-size: .82rem;
        color: #8a8490;
        margin: 12px 0 34px;
      }

      .cost-explainer {
        max-width: 760px;
        margin: 22px auto 34px;
        padding: 14px 18px;
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        align-items: center;
        gap: 16px;
        border: 1px solid #eee8f1;
        border-radius: 18px;
        background: rgba(255,255,255,.86);
        box-shadow: 0 10px 28px rgba(88,40,136,.06);
      }
      .cost-item {
        display: flex;
        align-items: center;
        gap: 11px;
        color: #555;
      }
      .cost-item strong {
        display: block;
        color: #19295e;
        font-size: .9rem;
      }
      .cost-item p {
        margin: 2px 0 0;
        font-size: .76rem;
        color: #8a8490;
      }
      .cost-icon {
        flex: 0 0 38px;
        height: 38px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: #f1edf7;
        color: #582888;
        font-size: .72rem;
        font-weight: 800;
      }
      .cost-plus {
        width: 28px;
        height: 28px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: #f85880;
        color: #fff;
        font-size: 1.1rem;
        line-height: 1;
      }

      .calc-example {
        display: grid;
        grid-template-columns: 1fr auto;
        align-items: center;
        gap: 18px;
        max-width: 900px;
        margin: 38px auto 0;
        background: #19295e;
        border: 0;
        border-radius: 18px;
        padding: 22px 26px;
        color: #fff;
        box-shadow: 0 15px 32px rgba(25,41,94,.14);
      }
      .calc-example strong { color: #fff !important; }
      .calc-example .lines { color: #ccd3e8; }
      .calc-example .total {
        min-width: 150px;
        margin: 0;
        padding: 10px 14px;
        border-radius: 12px;
        background: rgba(255,255,255,.1);
        text-align: right;
        color: #fff;
      }

      .flexi {
        margin-top: 42px;
        background:
          radial-gradient(circle at 92% 20%, rgba(248,88,128,.12), transparent 22%),
          linear-gradient(135deg, #f7f3fb 0%, #fff4f6 100%);
        border: 1px solid #ebe5ef;
        border-radius: 22px;
        padding: 34px 38px;
        color: #555;
        box-shadow: 0 14px 34px rgba(88,40,136,.09);
      }
      .flexi-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 290px;
        align-items: center;
        gap: 38px;
      }
      .flexi h3 {
        color: #19295e;
        font-size: 1.55rem;
        margin-bottom: 8px;
      }
      .flexi p {
        color: #68636e;
        margin-bottom: 8px;
      }
      .flexi .fprice {
        color: #582888;
        font-size: 1.85rem;
        margin: 6px 0 4px;
      }
      .flexi .fsmall {
        color: #8a8490;
        font-size: .82rem;
        margin-top: 0;
      }
      .flexi-range {
        color: #582888;
        font-size: .88rem;
      }
      .flexi-points {
        color: #582888;
        gap: 12px;
        margin-top: 18px;
      }
      .flexi-points div::before {
        color: #f85880;
      }
      .flexi-actions {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 10px;
        padding: 22px;
        border-radius: 18px;
        background: rgba(255,255,255,.78);
        border: 1px solid rgba(88,40,136,.08);
        text-align: center;
      }
      .flexi-actions p {
        margin: 4px 0 2px;
        font-size: .82rem;
        color: #77717d;
      }
      .flexi-actions .btn {
        width: 100%;
        margin: 0;
      }

      /* FOOTER */
      footer {
        background:
          radial-gradient(circle at 85% 10%, rgba(248,88,128,.12), transparent 22%),
          linear-gradient(135deg, #172552 0%, #582888 100%);
        color: #fdf5f7;
        padding: 64px 0 22px;
      }
      .fgrid {
        display: grid;
        grid-template-columns: 1.55fr .75fr 1.25fr .9fr;
        gap: 44px;
        margin-bottom: 42px;
        align-items: start;
      }
      footer .logo img {
        height: 70px;
        margin-bottom: 14px;
      }
      footer h4 {
        margin-bottom: 16px;
        color: #fff;
        font-size: .78rem;
        font-weight: 800;
        letter-spacing: 1.7px;
        text-transform: uppercase;
      }
      footer p {
        max-width: 340px;
        color: #dcd6e7;
        font-size: .86rem;
        line-height: 1.75;
      }
      footer a {
        display: block;
        margin-bottom: 9px;
        color: #eeeaf4;
        font-size: .86rem;
        transition: .25s ease;
      }
      footer a:hover {
        color: #f8c848;
        transform: translateX(3px);
      }
      footer .item {
        display: grid;
        grid-template-columns: 36px 1fr;
        align-items: center;
        gap: 10px;
        margin-bottom: 10px;
        color: #eeeaf4;
        font-size: .84rem;
      }
      footer .item .ic {
        width: 36px;
        height: 36px;
        display: grid;
        place-items: center;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 10px;
        background: rgba(255,255,255,.08);
        font-size: .88rem;
      }
      footer .item .ic svg {
        width: 18px;
        height: 18px;
        fill: none;
        stroke: currentColor;
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
      }
      .footer-social {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
      }
      .footer-social a {
        width: 40px;
        height: 40px;
        display: grid;
        place-items: center;
        margin: 0;
        border: 1px solid rgba(255,255,255,.14);
        border-radius: 50%;
        background: rgba(255,255,255,.06);
        font-size: .78rem;
        font-weight: 800;
        text-align: center;
      }
      .footer-social a svg {
        width: 18px;
        height: 18px;
        fill: currentColor;
        stroke: currentColor;
        stroke-width: 1.8;
      }
      .footer-social a:nth-child(2) svg {
        fill: none;
      }
      .footer-social a:hover {
        background: #f85880;
        border-color: #f85880;
        color: #fff;
        transform: translateY(-3px);
      }
      .fbottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        border-top: 1px solid rgba(255,255,255,.14);
        padding-top: 20px;
        color: #ded6e7;
        font-size: .78rem;
        text-align: left;
      }
      .fbottom .legal {
        display: flex;
        gap: 18px;
        margin: 0;
        color: #cfc5da;
        font-size: .76rem;
      }
      .fbottom .legal a {
        display: inline;
        margin: 0;
      }
      @media (max-width: 900px) {
        .fgrid {
          grid-template-columns: 1fr 1fr;
          gap: 34px;
        }
      }
      @media (max-width: 600px) {
        footer { padding-top: 48px; }
        .fgrid { grid-template-columns: 1fr; gap: 28px; }
        .fbottom {
          flex-direction: column;
          align-items: flex-start;
        }
        .fbottom .legal {
          flex-wrap: wrap;
          gap: 10px 16px;
        }
      }

      /* WhatsApp float */
      .wa-float {
        position: fixed;
        bottom: 22px;
        right: 22px;
        z-index: 999;
        display: inline-flex;
        min-height: 56px;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 0 20px 0 16px;
        border: 1px solid rgba(255,255,255,.28);
        border-radius: 999px;
        background: #25d366;
        color: #fff;
        font-family: "Quicksand", sans-serif;
        font-size: .94rem;
        font-weight: 700;
        box-shadow: 0 8px 24px rgba(20, 120, 65, .3);
        transition: transform .2s ease, box-shadow .2s ease, background .2s ease;
      }
      .wa-float:hover {
        transform: translateY(-3px);
        background: #20c45e;
        box-shadow: 0 12px 28px rgba(20, 120, 65, .38);
      }
      .wa-float svg {
        flex: 0 0 28px;
        width: 28px;
        height: 28px;
        fill: currentColor;
      }
      .wa-float:focus-visible {
        outline: 3px solid #582888;
        outline-offset: 4px;
      }
      @media (max-width: 600px) {
        .wa-float { right: 16px; bottom: 16px; min-height: 52px; padding: 0 16px 0 13px; }
        .wa-float svg { width: 26px; height: 26px; flex-basis: 26px; }
      }

      /* PROCESS, FAQ & FINAL CTA */
      .process-section {
        background: #fffaf5;
        padding: 80px 0 70px;
      }
      .process-card {
        border: 1px solid #e8e4dc;
        border-radius: 28px;
        background: #fff;
        padding: 34px 34px 32px;
        box-shadow: 0 18px 38px rgba(31,48,73,.06);
      }
      .process-eyebrow {
        color: #b64a67;
        font-size: .72rem;
        font-weight: 800;
        letter-spacing: 2.2px;
        text-transform: uppercase;
      }
      .process-card h2 {
        margin: 8px 0 2px;
        color: #19295e;
        font-family: Georgia, "Times New Roman", serif;
        font-size: 2.25rem;
        line-height: 1.1;
      }
      .process-card > p {
        color: #72798a;
        font-size: .92rem;
      }
      .process-grid {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 14px;
        margin-top: 26px;
      }
      .process-step {
        min-height: 165px;
        padding: 20px 17px 16px;
        border: 1px solid #eee8dc;
        border-radius: 17px;
        background: linear-gradient(145deg, #fff 0%, #fffaf7 100%);
      }
      .step-top {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 18px;
      }
      .step-icon {
        width: 38px;
        height: 38px;
        display: grid;
        place-items: center;
        border-radius: 10px;
        background: #f1edf7;
        color: #582888;
        font-size: 1.1rem;
      }
      .step-number {
        color: #b64a67;
        font-family: Georgia, serif;
        font-size: 1.08rem;
        font-weight: 700;
      }
      .process-step h3 {
        margin: 0 0 6px;
        color: #19295e;
        font-size: .92rem;
      }
      .process-step p {
        margin: 0;
        color: #777e8d;
        font-size: .76rem;
        line-height: 1.45;
      }
      .brighter-banner {
        min-height: 270px;
        margin-top: 68px;
        display: grid;
        grid-template-columns: 280px 1fr 150px;
        align-items: center;
        gap: 34px;
        border-radius: 28px;
        background:
          radial-gradient(circle at 50% 20%, rgba(255,255,255,.9), transparent 20%),
          linear-gradient(135deg, #fff0f3 0%, #fff1e7 100%);
        overflow: hidden;
      }
      .brighter-art {
        height: 240px;
        margin: 30px 0 0 42px;
        border-radius: 80px 80px 22px 22px;
        background:
          linear-gradient(90deg, rgba(255,255,255,.5), transparent),
          #f9d8df;
        display: grid;
        place-items: center;
        color: #582888;
        font-size: 5.8rem;
      }
      .brighter-copy .eyebrow {
        color: #b64a67;
        font-size: .72rem;
        font-weight: 800;
        letter-spacing: 2.2px;
        text-transform: uppercase;
      }
      .brighter-copy h2 {
        margin: 9px 0 10px;
        color: #19295e;
        font-family: Georgia, "Times New Roman", serif;
        font-size: 2.15rem;
        line-height: 1.12;
      }
      .brighter-copy p {
        max-width: 590px;
        margin: 0 0 20px;
        color: #697890;
      }
      .brighter-scribble {
        color: #19295e;
        font-family: "Comic Sans MS", cursive;
        font-size: 1rem;
        line-height: 1.5;
        transform: rotate(-4deg);
        text-align: center;
      }
      .brighter-scribble span { color: #f85880; }

      .faq-section {
        background: #fff;
        padding: 72px 0 64px;
      }
      .faq-grid {
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 44px;
        align-items: start;
      }
      .faq-heading h2 {
        margin: 0 0 7px;
        color: #19295e;
        font-family: Georgia, "Times New Roman", serif;
        font-size: 2.1rem;
        line-height: 1.1;
      }
      .faq-heading p {
        color: #72798a;
        font-size: .88rem;
      }
      .faq-heading .btn-wa {
        margin-top: 12px;
        border: 2px solid #25d366;
        background: #fff;
        color: #168b4a;
      }
      .faq-list { display: grid; gap: 10px; }
      .faq-item {
        border: 1px solid #f0eee7;
        border-radius: 13px;
        background: #fff;
        box-shadow: 0 7px 18px rgba(31,48,73,.05);
        overflow: hidden;
      }
      .faq-question {
        width: 100%;
        min-height: 62px;
        display: grid;
        grid-template-columns: 10px 1fr 28px;
        align-items: center;
        gap: 12px;
        border: 0;
        background: #fff;
        padding: 12px 16px;
        color: #19295e;
        font-family: "Nunito", sans-serif;
        font-size: .88rem;
        font-weight: 700;
        text-align: left;
        cursor: pointer;
      }
      .faq-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #19295e;
      }
      .faq-toggle {
        width: 28px;
        height: 28px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        color: #697890;
        font-size: 1.1rem;
        transition: transform .25s ease;
      }
      .faq-answer {
        max-height: 0;
        overflow: hidden;
        color: #697890;
        font-size: .84rem;
        line-height: 1.65;
        transition: max-height .35s ease, padding .35s ease;
      }
      .faq-answer p { margin: 0; padding: 0 56px 16px 38px; }
      .faq-item.open .faq-answer { max-height: 180px; }
      .faq-item.open .faq-toggle { transform: rotate(180deg); }

      .final-cta {
        background: #fff;
        padding: 28px 0 70px;
      }
      .final-cta-card {
        min-height: 230px;
        border-radius: 28px;
        background:
          radial-gradient(circle at 18% 90%, rgba(248,88,128,.15), transparent 18%),
          #19295e;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: #fff;
      }
      .final-cta-card h2 {
        margin: 0 0 7px;
        color: #fff;
        font-family: Georgia, "Times New Roman", serif;
        font-size: 2.25rem;
      }
      .final-cta-card p { margin: 0 0 20px; color: #bfc6d8; }
      .final-cta-actions { display: flex; gap: 12px; }
      .final-cta-actions .btn { background: #fff; color: #19295e; }
      .final-cta-actions .btn-wa { background: transparent; color: #fff; border: 2px solid #fff; }

      @media (max-width: 1100px) {
        .process-grid { grid-template-columns: repeat(3, 1fr); }
        .brighter-banner { grid-template-columns: 230px 1fr; }
        .brighter-scribble { display: none; }
      }
      @media (max-width: 900px) {
        html, body { max-width: 100%; overflow-x: hidden; }
        img, svg, video, canvas { max-width: 100%; }

        .nav { position: relative; }
        .menu-toggle { display: block; }
        .nav-links {
          position: absolute;
          top: calc(100% + 8px);
          left: 5%;
          right: 5%;
          display: none;
          flex-direction: column;
          gap: 0;
          padding: 10px;
          border: 1px solid #eee8f1;
          border-radius: 16px;
          background: #fff;
          box-shadow: 0 14px 34px rgba(31,48,73,.14);
          z-index: 1000;
        }
        .nav-links.active { display: flex; }
        .nav-links a { padding: 11px 14px; border-radius: 10px; }
        .hero { min-height: 680px; }
        .hero-grid { min-height: 680px; grid-template-columns: 1fr; align-content: start; }
        .hero-copy { max-width: 620px; width: 100%; padding: 40px 0 20px; }
        .services .container, .plans .container, .scope .container,
        .why .container, .contact .container, .faq-section .container,
        .final-cta .container, footer .container { width: 90%; }
        .pgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .sgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .scard, .scard:nth-child(4), .scard:nth-child(5) { grid-column: span 1; }
        .scope-grid, .compare, .contact-grid { grid-template-columns: 1fr; }
        .faq-grid { grid-template-columns: 260px 1fr; }
        .fgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
      }

      @media (max-width: 700px) {
        .container { width: 90%; }
        section { padding: 56px 0; }
        .nav { padding: 10px 0; }
        .logo img { height: 54px; }
        .hero { min-height: 760px; }
        .hero-grid { width: 90%; min-height: 760px; }
        .hero-copy { padding: 28px 0 16px; }
        .hero h1 { font-size: 2.45rem; letter-spacing: -1.5px; }
        .hero p { font-size: .95rem; }
        .hero-cta { flex-direction: column; width: 100%; }
        .hero-cta .btn, .hero-cta .btn-wa { width: 100%; min-width: 0; }
        .badges { gap: 6px; }
        .badge { font-size: .68rem; }

        .section-title { font-size: 1.85rem !important; }
        .section-sub { margin-bottom: 30px; }
        .sgrid, .pgrid { grid-template-columns: 1fr; }
        .scard, .scard:nth-child(4), .scard:nth-child(5) { grid-column: 1; }
        .tabs { width: 100%; max-width: 100%; overflow-x: auto; justify-content: flex-start; }
        .tab { flex: 0 0 auto; }
        .pgrid { gap: 18px; }
        .pcard { width: 100%; }
        .calc-example { grid-template-columns: 1fr; }
        .flexi-grid { grid-template-columns: 1fr; }
        .flexi-actions { width: 100%; }

        .scope-grid, .compare, .contact-grid,
        .scope .slist { padding: 20px 16px; }
        .scope-grid { gap: 16px; }
        .scope-note { grid-template-columns: 34px 1fr; }

        .trust-grid { width: 94%; grid-template-columns: repeat(2, 1fr); row-gap: 18px; }
        .trust-content .section-title { font-size: 1.55rem; margin-bottom: 20px; }
        .trust-number { font-size: 1.55rem; }

        .process-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
        .process-card { padding: 24px 16px; }
        .process-card h2 { font-size: 1.7rem; }
        .process-step { min-height: 155px; padding: 16px 12px; }
        .brighter-banner { grid-template-columns: 1fr; min-height: auto; margin-top: 38px; padding: 24px 18px; text-align: center; }
        .brighter-art { width: 220px; height: 180px; margin: 0 auto; }
        .brighter-copy h2 { font-size: 1.65rem; }
        .brighter-scribble { display: none; }
        .faq-heading { text-align: center; }
        .faq-answer p { padding: 0 18px 16px 38px; }
        .final-cta-card { padding: 34px 18px; }
        .final-cta-actions { width: 100%; flex-direction: column; }
        .final-cta-actions .btn { width: 100%; }

        .fgrid { grid-template-columns: 1fr; gap: 28px; }
        .fbottom { flex-direction: column; align-items: flex-start; }
        .fbottom .legal { flex-wrap: wrap; gap: 10px 14px; }
      }

      @media (max-width: 380px) {
        .hero h1 { font-size: 2.2rem; }
        .process-grid { grid-template-columns: 1fr; }
        .process-step { min-height: 120px; }
        .trust-grid { width: 100%; }
        .trust-number { font-size: 1.35rem; }
        .trust-label { font-size: .72rem; }
      }
    </style>
    <style>
      /* FINAL SECTION RESTORE */
      .scope { background: #fffaf5; padding: 72px 0; }
      .scope .section-title { font-size: 2.35rem; }
      .scope-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 22px; }
      .scope .slist { min-height: 100%; border: 1px solid #ebe5ef; border-radius: 20px; background: #fff; box-shadow: 0 12px 30px rgba(88,40,136,.07); }
      .scope .slist li { background: transparent; border: 0; padding-left: 24px; }
      .scope .slist li::before { left: 0; background: transparent !important; width: auto; height: auto; }

      .why { padding: 72px 0; background: #fff; }
      .compare { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 22px; }
      .ccol { border-radius: 22px; box-shadow: 0 12px 30px rgba(88,40,136,.07); }
      .citem { box-shadow: none; }

      .contact { padding: 72px 0; background: linear-gradient(135deg, #f7f3fb 0%, #fff6f8 100%); }
      .contact-grid { display: grid; grid-template-columns: 380px 1fr; gap: 24px; }
    </style>
    <style>
      /* Focused polish for Scope, Why, Founder, Trust and Contact */
      .scope {
        background: linear-gradient(180deg, #fffaf5 0%, #fff 100%);
      }
      .scope .section-title,
      .why .section-title,
      .contact .section-title {
        letter-spacing: -0.04em;
      }
      .scope .section-sub,
      .why .section-sub,
      .contact .section-sub {
        line-height: 1.75;
      }
      .scope .tabs {
        display: flex;
        width: fit-content;
        max-width: 100%;
        gap: 8px;
        margin: 0 auto 26px;
        padding: 6px;
        border: 1px solid #eee5f2;
        border-radius: 999px;
        background: #fff;
        box-shadow: var(--shadow-sm);
      }
      .scope .tab {
        border-radius: 999px;
        transition: background .2s ease, color .2s ease, box-shadow .2s ease;
      }
      .scope .tab.active {
        background: var(--teal);
        color: #fff;
        box-shadow: 0 5px 14px rgba(88, 40, 136, .2);
      }
      .scope .panel {
        padding: 26px;
        border: 1px solid #eee7f0;
        border-radius: 24px;
        background: rgba(255,255,255,.82);
        box-shadow: var(--shadow-sm);
      }
      .scope .panel-head { margin-bottom: 20px; }
      .scope .panel-head h3 { font-size: 1.5rem; }
      .scope .slist { padding: 24px; }
      .scope .slist h4 { margin-bottom: 12px; }
      .scope .slist ul { list-style: none; margin: 0; padding: 0; }
      .scope .slist li {
        position: relative;
        margin: 0;
        padding: 7px 0 7px 22px;
        color: #514b56;
        line-height: 1.55;
      }
      .scope .slist li::before {
        content: "";
        position: absolute;
        top: .78em;
        left: 2px;
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #b69acb;
        box-shadow: 0 0 0 3px #f4eef8;
      }
      .scope .slist.exc li::before {
        background: #df9aa8;
        box-shadow: 0 0 0 3px #fbf0f2;
      }
      .scope .scope-note {
        margin-top: 22px;
        padding: 18px 20px;
        border: 1px solid #e8def0;
        border-radius: 16px;
        background: #f7f3fb;
        line-height: 1.65;
      }

      .why { background: #fff; }
      .why .compare { align-items: stretch; }
      .why .ccol {
        padding: 28px;
        border: 1px solid #eee8f1;
        background: #fff;
      }
      .why .cprob { background: #fcfafc; }
      .why .csol {
        border-color: #e5d8ef;
        background: linear-gradient(145deg, #f8f4fb, #fff);
      }
      .why .ccol h3 { margin-bottom: 20px; font-size: 1.3rem; }
      .why .citem {
        min-height: 76px;
        align-items: flex-start;
        padding: 14px 0;
        border-bottom: 1px solid #eee8f1;
      }
      .why .citem:last-child { border-bottom: 0; }
      .why .citem h4 { margin-bottom: 3px; }
      .why .citem p { line-height: 1.55; }

      .testimonials { height: auto; min-height: 290px; padding: 0; background: #fff; }
      .testimonials .trust-band {
        position: relative;
        inset: auto;
        display: grid;
        min-height: 250px;
        padding: 40px 5%;
        align-items: center;
        background: linear-gradient(120deg, #472170, #673697 58%, #7d4a9c);
      }
      .trust-content { width: 100%; max-width: 1150px; margin: 0 auto; }
      .trust-content .section-title { margin-bottom: 28px; color: #fff; letter-spacing: -.03em; }
      .trust-grid { width: 100%; margin: 0 auto; }
      .testimonials .trust-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        align-items: center;
      }
      .trust-stat { padding: 8px 12px; text-align: center; }
      .trust-icon { margin-bottom: 6px; color: #f8c848; font-size: 1.45rem; }
      .trust-number { color: #fff; font-family: "Quicksand", sans-serif; font-size: 2rem; font-weight: 800; }
      .trust-label { color: rgba(255,255,255,.82); font-size: .9rem; }

      .contact { background: linear-gradient(135deg, #f7f3fb 0%, #fff6f8 100%); }
      .contact-grid { align-items: stretch; gap: 28px; }
      .contact .cinfo,
      .contact #contact-form {
        padding: clamp(22px, 3vw, 34px);
        border: 1px solid #eee5f2;
        border-radius: 22px;
        background: #fff;
        box-shadow: var(--shadow);
      }
      .contact .cinfo h3 { margin-bottom: 22px; font-size: 1.35rem; }
      .contact .cinfo .item { gap: 14px; margin-bottom: 18px; align-items: center; }
      .contact .cinfo .item:last-child { margin-bottom: 0; }
      .contact .cinfo .ic {
        display: grid;
        flex: 0 0 44px;
        width: 44px;
        height: 44px;
        place-items: center;
        border-radius: 14px;
        background: #f1edf7;
        color: var(--teal);
      }
      .contact .cinfo .ic svg { width: 21px; height: 21px; fill: none; stroke: currentColor; stroke-width: 1.8; }
      .contact #contact-form { display: grid; align-content: start; gap: 9px; }
      .contact #contact-form label { margin-top: 4px; color: #39244a; font-size: .9rem; font-weight: 700; }
      .contact #contact-form input:not([type="hidden"]),
      .contact #contact-form textarea {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #e5dce9;
        border-radius: 12px;
        background: #fff;
        color: #3d3542;
        font: inherit;
        transition: border-color .2s ease, box-shadow .2s ease;
      }
      .contact #contact-form input:focus,
      .contact #contact-form textarea:focus { outline: none; border-color: var(--teal); box-shadow: 0 0 0 3px rgba(88,40,136,.12); }
      .contact #contact-form textarea { resize: vertical; min-height: 120px; }
      .contact #contact-form .btn { justify-self: start; margin-top: 8px; }
      .contact .form-feedback { padding: 12px 14px; border-radius: 12px; font-size: .9rem; }
      .contact .form-feedback.success { border: 1px solid #c6ead5; background: #effaf3; color: #23633b; }
      .contact .form-feedback.error { border: 1px solid #f0c9d1; background: #fff3f5; color: #92364a; }
      .contact .field-error { color: #a43850; font-size: .82rem; }
      .contact .is-invalid { border-color: #c45b70 !important; }
      .contact .hp { position: absolute; left: -10000px; width: 1px; height: 1px; overflow: hidden; }

      @media (max-width: 900px) {
        .scope .scope-grid, .why .compare, .contact .contact-grid { grid-template-columns: 1fr; }
        .contact-grid { grid-template-columns: minmax(0, 1fr) minmax(0, 1.4fr); }
      }
      @media (max-width: 700px) {
        .scope, .why, .contact { padding: 56px 0; }
        .scope .panel { padding: 18px 14px; }
        .scope .tabs { width: 100%; justify-content: flex-start; overflow-x: auto; }
        .scope .tab { flex: 0 0 auto; }
        .scope .slist { padding: 20px 16px; }
        .why .ccol { padding: 22px 18px; }
        .testimonials { min-height: 290px; }
        .testimonials .trust-band { min-height: 290px; padding: 34px 5%; }
        .trust-content .section-title { font-size: 1.55rem !important; margin-bottom: 20px; }
        .testimonials .trust-grid { width: 100%; grid-template-columns: repeat(2, minmax(0, 1fr)); row-gap: 14px; }
        .trust-number { font-size: 1.55rem; }
        .contact .contact-grid { grid-template-columns: 1fr; }
        .contact .cinfo, .contact #contact-form { padding: 22px 18px; }
        .contact #contact-form .btn { width: 100%; }
      }

      /* TinyToes visual refresh */
      :root {
        --ink: #302047;
        --muted: #766d80;
        --lavender: #f4eff9;
        --lavender-deep: #e8dcf2;
        --coral: #f17883;
        --cream: #fffaf2;
        --line: rgba(79, 45, 109, .11);
        --shadow-card: 0 18px 48px rgba(55, 31, 78, .09);
        --shadow-hover: 0 25px 58px rgba(55, 31, 78, .16);
      }
      html { scroll-behavior: smooth; scroll-padding-top: 92px; }
      body { background: #fffdf9; color: var(--ink); }
      section { position: relative; scroll-margin-top: 88px; }
      .container { width: min(90%, 1180px); }
      .section-title {
        color: var(--ink);
        font-size: clamp(2rem, 4vw, 2.8rem);
        letter-spacing: -.055em;
        line-height: 1.1;
      }
      .section-sub { color: var(--muted); font-size: 1.03rem; line-height: 1.75; }
      .btn {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #f17883, #e95f7b);
        box-shadow: 0 9px 22px rgba(233, 95, 123, .22);
        transition: transform .24s ease, box-shadow .24s ease, background .24s ease;
      }
      .btn:hover { transform: translateY(-3px); box-shadow: 0 14px 28px rgba(233, 95, 123, .3); }
      .btn:active { transform: translateY(-1px) scale(.99); }
      :focus-visible { outline: 3px solid #b58bd1; outline-offset: 4px; }

      header {
        background: rgba(255, 253, 249, .88);
        border-bottom: 1px solid rgba(79, 45, 109, .07);
        box-shadow: 0 5px 24px rgba(55, 31, 78, .05);
        backdrop-filter: blur(18px);
      }
      .nav { min-height: 82px; padding: 8px 0; }
      .logo img { height: 62px; }
      .nav-links { align-items: center; gap: 5px; font-size: .88rem; }
      .nav-links a {
        padding: 10px 13px;
        border-radius: 999px;
        color: #554665;
        transition: color .2s ease, background .2s ease, transform .2s ease;
      }
      .nav-links a:hover { color: #582888; background: var(--lavender); transform: translateY(-1px); }
      .nav-links a:last-child { background: #582888; color: white; box-shadow: 0 6px 16px rgba(88,40,136,.18); }
      .nav-links a:last-child:hover { background: #432064; color: white; }

      .hero {
        min-height: 650px;
        overflow: clip;
        background:
          radial-gradient(ellipse at 82% 18%, rgba(207, 182, 229, .32), transparent 32%),
          radial-gradient(ellipse at 15% 88%, rgba(255, 205, 183, .24), transparent 30%),
          linear-gradient(135deg, #fffaf2, #fbf6fc 62%, #f8f2fb);
      }
      .hero::before, .hero::after {
        content: "";
        position: absolute;
        z-index: 1;
        pointer-events: none;
        border-radius: 50%;
      }
      .hero::before {
        width: 250px; height: 250px; top: -110px; left: 46%;
        border: 1px solid rgba(120, 76, 153, .12);
        box-shadow: 0 0 0 22px rgba(255,255,255,.14), 0 0 0 52px rgba(120,76,153,.035);
        animation: orbit-drift 16s ease-in-out infinite alternate;
      }
      .hero::after {
        width: 12px; height: 12px; top: 25%; left: 48%;
        background: #f1bd72; box-shadow: 0 0 0 8px rgba(241,189,114,.16);
        animation: gentle-pulse 3.6s ease-in-out infinite;
      }
      .hero-grid { min-height: 650px; grid-template-columns: minmax(390px, .88fr) 1.12fr; }
      .hero-copy { padding: 56px 22px 56px 0; }
      .hero .tagline {
        display: inline-flex; align-items: center; gap: 9px;
        padding: 8px 13px; margin-bottom: 19px;
        border: 1px solid rgba(88,40,136,.12); border-radius: 999px;
        background: rgba(255,255,255,.72); color: #774d95;
        font-size: .72rem; letter-spacing: 1.7px;
      }
      .hero .tagline::before { content: "✦"; color: #f0ad68; font-size: .9rem; }
      .hero h1 {
        color: var(--ink); font-size: clamp(3.25rem, 5.2vw, 5.6rem);
        line-height: .99; letter-spacing: -.065em;
        text-wrap: balance;
      }
      .hero h1 span { position: relative; z-index: 0; color: #a45e83; white-space: nowrap; }
      .hero h1 span::after {
        content: ""; position: absolute; z-index: -1; left: -2%; right: -2%; bottom: .03em;
        height: .2em; border-radius: 50%; background: rgba(244,177,127,.42); transform: rotate(-2deg);
      }
      .hero p { color: #70677c; font-size: 1.08rem; line-height: 1.75; }
      .hero-cta { align-items: center; gap: 14px; margin: 28px 0 22px; }
      .hero-cta .btn { min-width: 158px; background: #582888; box-shadow: 0 10px 25px rgba(88,40,136,.22); }
      .hero-cta .btn:hover { background: #432064; }
      .hero-cta .btn-wa { min-width: 208px; border: 1px solid rgba(31,153,94,.3); background: rgba(255,255,255,.8); color: #168d56; box-shadow: none; }
      .hero-cta .btn-wa:hover { background: #eaf8f0; }
      .badge { padding: 8px 12px; border: 1px solid rgba(88,40,136,.08); background: rgba(255,255,255,.77); color: #5e526b; }
      .badge::before { content: "✓"; margin-right: 6px; color: #549b76; font-weight: 800; }

      .services {
        padding: 104px 0;
        background: radial-gradient(ellipse at 50% 0, rgba(233,220,243,.55), transparent 45%), #fffdf9;
      }
      .services .section-title, .plans > .container > .section-title { color: var(--ink); }
      .services .section-title::after, .plans > .container > .section-title::after {
        width: 72px; height: 5px; border-radius: 999px;
        background: linear-gradient(90deg, #9d72bb, #f17883, #f3bd76);
      }
      .services .section-sub { margin-bottom: 46px; }
      .sgrid { gap: 24px; }
      .scard {
        position: relative; border-color: rgba(85,50,111,.08); border-radius: 26px;
        background: #fff; box-shadow: 0 12px 38px rgba(55,31,78,.075);
        transition: transform .38s cubic-bezier(.2,.8,.2,1), box-shadow .38s ease, border-color .38s ease;
      }
      .scard:hover { transform: translateY(-9px); border-color: rgba(160,112,190,.3); box-shadow: var(--shadow-hover); }
      .sfig { height: 225px; background: var(--lavender); }
      .sfig img { transition: transform .8s cubic-bezier(.2,.8,.2,1), filter .5s ease; }
      .scard:hover .sfig img { transform: scale(1.07); filter: saturate(1.08); }
      .sbody { padding: 24px; }
      .scard h3 { color: var(--ink); font-size: 1.35rem; }
      .scard > p, .sbody > p { color: var(--muted); line-height: 1.65; }
      .sfee { border-color: rgba(141,102,170,.1); background: linear-gradient(135deg, #faf6fd, #fff8f4); }
      .sfee strong { color: #6b408d; }
      .scard .btn { margin-top: auto; padding: 12px; border: 1px solid rgba(88,40,136,.18); color: #582888; }
      .scard .btn:hover { color: #fff; }
      .soon { background: linear-gradient(145deg, #fbf8fd, #f5f0fa); }

      .plans { padding: 100px 0; background: linear-gradient(180deg, #fbf7fd, #fffaf3 88%); }
      .plans .section-sub { margin-bottom: 20px; }
      .cost-explainer { border-color: var(--line); border-radius: 22px; box-shadow: 0 12px 32px rgba(55,31,78,.065); }
      .cost-plus { background: #f17883; box-shadow: 0 5px 12px rgba(241,120,131,.25); }
      .plans .tabs {
        border-color: rgba(88,40,136,.12); background: rgba(255,255,255,.76);
        box-shadow: 0 8px 26px rgba(55,31,78,.07); backdrop-filter: blur(12px);
      }
      .plans .tab { transition: color .2s ease, background .25s ease, box-shadow .25s ease, transform .25s ease; }
      .plans .tab.active { background: #582888; box-shadow: 0 8px 18px rgba(88,40,136,.2); }
      .plans .tab:hover { transform: translateY(-1px); }
      .pcard { border-radius: 26px; box-shadow: 0 14px 38px rgba(55,31,78,.08); transition: transform .32s ease, box-shadow .32s ease; }
      .pcard:hover { transform: translateY(-7px); box-shadow: var(--shadow-hover); }
      .pcard.featured { border-color: #e57b91; background: linear-gradient(160deg, #fff, #fff6f7); }
      .pcard .btn { background: linear-gradient(135deg, #582888, #74439a); }
      .pcard .btn:hover { background: #432064; }
      .pcard.featured .btn { background: linear-gradient(135deg, #f17883, #e95f7b); }
      .pname { color: #754899; }
      .pprice { color: var(--ink); }
      .pvalid { color: #8a7d91; }
      .calc-example { border-radius: 22px; background: linear-gradient(120deg, #432064, #65408a); box-shadow: 0 18px 38px rgba(67,32,100,.18); }
      .calc-example .total { background: rgba(255,255,255,.16); }
      .flexi { border-radius: 28px; box-shadow: var(--shadow-card); }

      .scope {
        padding: 100px 0;
        background: linear-gradient(180deg, rgba(250, 248, 241, .94), rgba(246, 249, 242, .96)),
          url('{{ asset('images/page/indian-caregiver-baby.jpg') }}') center / cover;
      }
      .scope .section-title::after, .why .section-title::after, .contact .section-title::after {
        content: ""; display: block; width: 64px; height: 5px; margin: 14px auto 0;
        border-radius: 999px; background: linear-gradient(90deg, #9d72bb, #f17883);
      }
      .scope .panel { border-radius: 28px; border-color: rgba(88,40,136,.1); background: rgba(255,255,255,.72); }
      .scope .panel-head { border: 0; border-radius: 20px; background: linear-gradient(110deg, #f5effa, #fff8f3); }
      .scope .slist { border-radius: 22px; box-shadow: 0 12px 30px rgba(55,31,78,.055); transition: transform .28s ease, box-shadow .28s ease; }
      .scope .slist:hover { transform: translateY(-3px); box-shadow: 0 18px 40px rgba(55,31,78,.1); }
      .scope .slist.inc { border-top: 4px solid #76b995; }
      .scope .slist.exc { border-top: 4px solid #e4a1a7; }
      .scope .scope-note { border-color: rgba(88,40,136,.1); background: linear-gradient(120deg, #f4eff9, #fff8f2); }

      .why { padding: 116px 0; background: linear-gradient(120deg, #f1f6ed, #fff8f0 72%, #fbf6eb); }
      .why-layout { display: grid; grid-template-columns: minmax(0, .92fr) minmax(0, 1.08fr); align-items: center; gap: clamp(44px, 7vw, 96px); }
      .why-visual { position: relative; min-width: 0; padding: 0 18px 28px 0; }
      .why-visual::before { content: ""; position: absolute; z-index: 0; inset: 28px -2px 0 28px; border-radius: 230px 230px 32px 32px; background: #dce8d8; transform: rotate(3deg); }
      .why-visual > img { position: relative; z-index: 1; width: 100%; height: 610px; object-fit: cover; border: 8px solid rgba(255,255,255,.86); border-radius: 230px 230px 32px 32px; box-shadow: 0 30px 70px rgba(54,74,51,.2); }
      .why-photo-caption { position: absolute; z-index: 2; left: 28px; bottom: 58px; display: grid; gap: 4px; max-width: 280px; padding: 15px 18px; border: 1px solid rgba(255,255,255,.72); border-radius: 16px; background: rgba(255,255,255,.87); color: #52634d; box-shadow: 0 12px 30px rgba(41,57,39,.12); backdrop-filter: blur(12px); }
      .why-photo-caption span { color: #77866e; font-size: .7rem; font-weight: 800; letter-spacing: 1.2px; text-transform: uppercase; }
      .why-photo-caption strong { color: #364b37; font: 700 1rem "Quicksand", sans-serif; }
      .why-rating-card { position: absolute; z-index: 3; right: 0; bottom: 0; display: grid; min-width: 150px; padding: 15px 18px; border: 1px solid rgba(255,255,255,.8); border-radius: 18px; background: #fff; box-shadow: 0 18px 42px rgba(55,52,38,.15); text-align: center; }
      .why-rating-stars { color: #e5a847; font-size: .88rem; letter-spacing: 2px; }
      .why-rating-card strong { color: #344a3a; font: 800 1.8rem "Quicksand", sans-serif; line-height: 1.15; }
      .why-rating-card strong small { color: #8a9484; font-size: .85rem; }
      .why-rating-card > span:last-child { color: #7a8475; font-size: .76rem; }
      .why-copy { min-width: 0; }
      .why-kicker { display: flex; align-items: center; gap: 12px; margin-bottom: 17px; color: #718363; font-size: .72rem; font-weight: 800; letter-spacing: 2px; }
      .why-kicker span { white-space: nowrap; }
      .why-kicker i { display: block; width: 48px; height: 1px; background: #c9a567; }
      .why-copy h2 { margin: 0 0 16px; color: #263d31; font: 700 clamp(2.25rem, 4.2vw, 3.65rem)/1.06 Georgia, "Times New Roman", serif; letter-spacing: -.055em; }
      .why-copy h2 em { color: #b36f67; font-weight: 500; }
      .why-intro { max-width: 550px; margin-bottom: 26px; color: #697569; font-size: 1rem; line-height: 1.75; }
      .why-features { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
      .why-feature { display: flex; align-items: flex-start; gap: 12px; min-width: 0; padding: 15px 13px; border: 1px solid rgba(84,105,75,.1); border-radius: 17px; background: rgba(255,255,255,.75); transition: transform .25s ease, box-shadow .25s ease, background .25s ease; }
      .why-feature:hover { transform: translateY(-3px); background: #fff; box-shadow: 0 12px 28px rgba(54,74,51,.1); }
      .why-feature-icon { display: grid; flex: 0 0 38px; width: 38px; height: 38px; place-items: center; border-radius: 13px; background: #e6efe1; color: #55734e; font-size: 1.15rem; font-weight: 800; }
      .why-feature:nth-child(2) .why-feature-icon { background: #faeadb; color: #b7793e; }
      .why-feature:nth-child(3) .why-feature-icon { background: #e4edf2; color: #557e91; }
      .why-feature:nth-child(4) .why-feature-icon { background: #f7e5e5; color: #bb7277; }
      .why-feature h3 { margin: 0 0 4px; color: #354b3a; font: 700 .93rem "Quicksand", sans-serif; }
      .why-feature p { margin: 0; color: #788174; font-size: .78rem; line-height: 1.5; }
      .why-link { display: inline-flex; align-items: center; gap: 18px; margin-top: 25px; color: #582888; font-weight: 800; }
      .why-link span { display: grid; width: 34px; height: 34px; place-items: center; border-radius: 50%; background: #582888; color: white; transition: transform .2s ease; }
      .why-link:hover span { transform: translateX(4px); }

      .testimonials { min-height: 0; padding: 42px 0; background: #fffdf9; }
      .testimonials .trust-band {
        min-height: 310px; padding: 52px 5%; border-radius: 0;
        background: radial-gradient(circle at 12% 15%, rgba(255,255,255,.12), transparent 23%),
          radial-gradient(circle at 88% 90%, rgba(240,184,138,.18), transparent 28%),
          linear-gradient(120deg, #3b1d57, #5e347e 57%, #77468e);
      }
      .trust-content .section-title { font-size: clamp(2rem, 4vw, 2.7rem); }
      .trust-stat {
        position: relative; padding: 20px 12px; border-right: 1px solid rgba(255,255,255,.15);
        transition: transform .3s ease;
      }
      .trust-stat:last-child { border: 0; }
      .trust-stat:hover { transform: translateY(-5px); }
      .trust-icon { color: #f4c77f; font-size: 1.7rem; }
      .trust-number { font-size: clamp(1.9rem, 3vw, 2.5rem); letter-spacing: -.04em; }
      .trust-label { font-size: .84rem; letter-spacing: .02em; }

      .contact {
        padding: 100px 0;
        background: linear-gradient(120deg, rgba(255, 249, 242, .95), rgba(246, 243, 249, .94)),
          url('{{ asset('images/page/indian-mother-newborn.jpg') }}') center / cover;
      }
      .contact .cinfo, .contact #contact-form { border-color: rgba(88,40,136,.09); border-radius: 26px; box-shadow: 0 18px 48px rgba(55,31,78,.085); }
      .contact .cinfo { background: linear-gradient(145deg, #fff, #fffaf5); }
      .contact .cinfo .ic { border-radius: 15px; background: #f1e8f7; }
      .contact #contact-form { border-top: 4px solid #a279bc; }
      .contact #contact-form input:not([type="hidden"]), .contact #contact-form textarea { border-color: rgba(88,40,136,.15); border-radius: 13px; background: #fffefa; }
      .contact #contact-form .btn { justify-self: stretch; }

      .process-section {
        padding: 94px 0;
        background: linear-gradient(rgba(255, 253, 249, .92), rgba(255, 250, 243, .95)),
          url('{{ asset('images/page/indian-nanny-toddler.jpg') }}') center / cover;
      }
      .process-card { border: 1px solid rgba(88,40,136,.1); border-radius: 34px; background: linear-gradient(145deg, #fff, #fbf7fc); box-shadow: var(--shadow-card); }
      .process-eyebrow, .brighter-copy .eyebrow { color: #a45e83; }
      .process-card h2, .brighter-copy h2 { color: var(--ink); letter-spacing: -.045em; }
      .process-step { border-color: rgba(88,40,136,.09); border-radius: 20px; background: linear-gradient(150deg, #fff, #faf6fb); transition: transform .28s ease, box-shadow .28s ease, border-color .28s ease; }
      .process-step:hover { transform: translateY(-5px); border-color: rgba(151,108,179,.34); box-shadow: 0 15px 32px rgba(55,31,78,.1); }
      .step-icon { border-radius: 13px; background: #f0e8f6; color: #714592; }
      .step-number { color: #d17487; }
      .brighter-banner { margin-top: 62px; border: 1px solid rgba(231,177,146,.28); box-shadow: 0 18px 42px rgba(94,57,75,.08); }
      .brighter-art { border-radius: 120px 120px 24px 24px; background: radial-gradient(circle at 50% 28%, #fff8d9, transparent 36%), linear-gradient(145deg, #f7d5d7, #e5d9f0); animation: gentle-float 5s ease-in-out infinite; }

      .faq-section {
        padding: 100px 0;
        background: linear-gradient(115deg, rgba(246, 248, 244, .95), rgba(255, 253, 249, .93)),
          url('{{ asset('images/page/indian-postnatal-care.jpg') }}') center / cover;
      }
      .faq-heading h2 { color: var(--ink); font-size: clamp(2rem, 3.3vw, 2.55rem); letter-spacing: -.05em; }
      .faq-item { border-color: rgba(88,40,136,.1); border-radius: 17px; box-shadow: 0 8px 22px rgba(55,31,78,.045); transition: transform .24s ease, box-shadow .24s ease; }
      .faq-item:hover { transform: translateX(3px); box-shadow: 0 12px 28px rgba(55,31,78,.085); }
      .faq-item.open { border-color: rgba(130,89,161,.22); background: #fff; }
      .faq-question { color: #39284b; }
      .faq-dot { background: #a47abb; box-shadow: 0 0 0 4px #f2ebf7; }
      .faq-toggle { background: #f4eff8; color: #754899; }

      .final-cta { padding: 35px 0 88px; background: #fffdf9; }
      .final-cta-card {
        position: relative; isolation: isolate; overflow: hidden; min-height: 300px;
        padding: 44px 24px; border: 1px solid rgba(255,255,255,.14); border-radius: 34px;
        background: radial-gradient(circle at 16% 85%, rgba(241,120,131,.25), transparent 25%),
          radial-gradient(circle at 88% 18%, rgba(244,199,127,.18), transparent 25%),
          linear-gradient(120deg, #3c1d58, #582888 72%, #71428b);
        box-shadow: 0 25px 65px rgba(67,32,100,.2);
      }
      .final-cta-card::before { content: ""; position: absolute; z-index: -1; width: 340px; height: 340px; right: -80px; top: -190px; border: 1px solid rgba(255,255,255,.17); border-radius: 50%; box-shadow: 0 0 0 28px rgba(255,255,255,.035), 0 0 0 64px rgba(255,255,255,.025); }
      .final-cta-card h2 { font-size: clamp(2rem, 4vw, 2.8rem); letter-spacing: -.05em; }
      .final-cta-card p { color: rgba(255,255,255,.76); }
      .final-cta-actions .btn { color: #432064; box-shadow: none; }
      .final-cta-actions .btn-wa { color: #fff; border-color: rgba(255,255,255,.5); }

      footer { padding-top: 72px; background: radial-gradient(circle at 84% 0, rgba(180,137,204,.2), transparent 28%), linear-gradient(135deg, #29183a, #432064 62%, #512c70); }
      footer .container { width: min(90%, 1180px); }
      footer h4 { color: #f3cb98; }
      footer .fbottom { width: min(90%, 1180px); margin: 0 auto; color: rgba(255,255,255,.74); }
      .footer-social a { transition: transform .22s ease, background .22s ease, border-color .22s ease; }
      .footer-social a:hover { transform: translateY(-4px); }
      .wa-float { box-shadow: 0 10px 28px rgba(20,120,65,.26); animation: button-arrive .8s 1s both cubic-bezier(.2,.8,.2,1); }
      .wa-float:hover { transform: translateY(-4px) scale(1.015); }

      /* Services: editorial feature with a compact care menu */
      #services.services { position: relative; overflow: hidden; padding: 112px 0; background: linear-gradient(135deg, #f8f5ee 0%, #fffdf9 52%, #f0f5f1 100%); }
      #services.services::before { content: ""; position: absolute; width: 390px; height: 390px; top: -220px; right: -90px; border: 1px solid rgba(111,145,122,.17); border-radius: 50%; box-shadow: 0 0 0 36px rgba(111,145,122,.035), 0 0 0 78px rgba(111,145,122,.025); pointer-events: none; }
      #services .container { position: relative; }
      #services .services-heading { display: flex; align-items: end; justify-content: space-between; gap: 32px; margin-bottom: 38px; }
      #services .services-heading-copy { max-width: 620px; }
      #services .services-eyebrow { display: flex; align-items: center; gap: 10px; margin-bottom: 13px; color: #758b72; font-size: .72rem; font-weight: 800; letter-spacing: 2px; }
      #services .services-eyebrow::before { content: ""; width: 28px; height: 2px; border-radius: 9px; background: #d49473; }
      #services .section-title { display: block; margin: 0 0 10px; color: #263b32; font: 700 clamp(2.4rem, 5vw, 4.2rem)/1 Georgia, "Times New Roman", serif; letter-spacing: -.055em; text-align: left; }
      #services .section-title::before { content: none; }
      #services .section-title::after { display: none; }
      #services .section-sub { max-width: 560px; margin: 0; color: #747b70; font-size: 1rem; line-height: 1.7; text-align: left; }
      #services .services-note { display: flex; align-items: center; gap: 12px; max-width: 225px; padding: 14px 17px; border: 1px solid rgba(99,127,98,.14); border-radius: 18px; background: rgba(255,255,255,.72); color: #647662; font-size: .78rem; line-height: 1.45; box-shadow: 0 10px 28px rgba(44,60,44,.05); }
      #services .services-note span { display: grid; flex: 0 0 34px; width: 34px; height: 34px; place-items: center; border-radius: 12px; background: #e7eee1; color: #597250; font-size: 1rem; }
      #services .services-layout { display: grid; grid-template-columns: minmax(0, .92fr) minmax(0, 1.08fr); align-items: stretch; gap: 22px; }
      #services .service-feature { position: relative; display: flex; min-height: 570px; flex-direction: column; justify-content: end; overflow: hidden; border-radius: 30px; background: #d9d5c8; box-shadow: 0 24px 55px rgba(44,54,42,.13); isolation: isolate; }
      #services .service-feature::before { content: ""; position: absolute; z-index: -1; inset: 0; background: linear-gradient(180deg, rgba(26,37,30,.03) 20%, rgba(22,34,28,.78) 100%); }
      #services .service-feature > img { position: absolute; z-index: -2; inset: 0; width: 100%; height: 100%; object-fit: cover; transition: transform .8s cubic-bezier(.2,.8,.2,1); }
      #services .service-feature:hover > img { transform: scale(1.045); }
      #services .service-feature-content { padding: 30px; color: white; }
      #services .service-tag { display: inline-flex; align-items: center; gap: 7px; width: fit-content; margin-bottom: 13px; padding: 8px 12px; border: 1px solid rgba(255,255,255,.35); border-radius: 99px; background: rgba(255,255,255,.17); color: #fff; font-size: .68rem; font-weight: 800; letter-spacing: .8px; text-transform: uppercase; backdrop-filter: blur(10px); }
      #services .service-feature h3 { margin: 0 0 8px; color: #fff; font: 700 clamp(1.9rem, 3vw, 2.7rem)/1.05 Georgia, "Times New Roman", serif; }
      #services .service-feature p { max-width: 400px; margin: 0 0 20px; color: rgba(255,255,255,.82); line-height: 1.65; }
      #services .feature-bottom { display: flex; align-items: center; justify-content: space-between; gap: 14px; padding-top: 17px; border-top: 1px solid rgba(255,255,255,.27); }
      #services .feature-price { display: grid; gap: 3px; }
      #services .feature-price span { color: rgba(255,255,255,.72); font-size: .7rem; }
      #services .feature-price strong { color: #fff; font-size: 1rem; }
      #services .feature-link { display: inline-flex; align-items: center; gap: 10px; flex: 0 0 auto; color: #fff; font-size: .82rem; font-weight: 800; }
      #services .feature-link span { display: grid; width: 34px; height: 34px; place-items: center; border: 1px solid rgba(255,255,255,.48); border-radius: 50%; transition: transform .2s ease, background .2s ease; }
      #services .feature-link:hover span { transform: translateX(3px); background: rgba(255,255,255,.18); }
      #services .service-menu { display: grid; grid-template-rows: repeat(3, minmax(0, 1fr)); gap: 14px; min-width: 0; }
      #services .service-row { display: grid; grid-template-columns: 145px minmax(0, 1fr); align-items: stretch; min-width: 0; overflow: hidden; border: 1px solid rgba(82,105,78,.11); border-radius: 23px; background: rgba(255,255,255,.82); box-shadow: 0 10px 30px rgba(44,60,44,.055); transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease; }
      #services .service-row:hover { transform: translateY(-3px); border-color: rgba(115,145,110,.3); box-shadow: 0 17px 38px rgba(44,60,44,.1); }
      #services .service-row > img { width: 145px; height: 100%; min-height: 164px; object-fit: cover; }
      #services .service-row-copy { display: flex; min-width: 0; flex-direction: column; justify-content: center; padding: 19px 21px; }
      #services .service-row-top { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
      #services .service-row h3 { margin: 0; color: #354639; font: 700 1.23rem "Quicksand", sans-serif; }
      #services .service-row p { margin: 5px 0 12px; color: #777f73; font-size: .84rem; line-height: 1.5; }
      #services .service-price-list { display: flex; flex-wrap: wrap; gap: 6px 14px; color: #7e8177; font-size: .7rem; }
      #services .service-price-list strong { color: #688064; font-size: .74rem; }
      #services .service-row-link { display: inline-flex; align-items: center; gap: 6px; width: fit-content; margin-top: 10px; color: #63805f; font-size: .76rem; font-weight: 800; }
      #services .service-row-link span { transition: transform .2s ease; }
      #services .service-row-link:hover span { transform: translateX(4px); }
      #services .service-coming { display: inline-flex; flex: 0 0 auto; padding: 6px 9px; border-radius: 99px; background: #fbefe0; color: #a76e40; font-size: .62rem; font-weight: 800; letter-spacing: .3px; }
      #services .elderly-teaser { display: grid; grid-template-columns: 150px minmax(0, 1fr) auto; align-items: center; gap: 22px; margin-top: 18px; padding: 14px 20px 14px 14px; border: 1px solid rgba(82,105,78,.1); border-radius: 23px; background: linear-gradient(100deg, #f4eee3, #fff 48%, #f1f5ee); }
      #services .elderly-teaser img { width: 150px; height: 98px; border-radius: 15px; object-fit: cover; }
      #services .elderly-teaser h3 { margin: 0 0 4px; color: #435947; font: 700 1.15rem "Quicksand", sans-serif; }
      #services .elderly-teaser p { margin: 0; color: #7a8075; font-size: .83rem; line-height: 1.5; }
      #services .elderly-teaser .service-coming { justify-self: end; }
      @media (max-width: 900px) {
        #services .services-layout { grid-template-columns: minmax(0, .85fr) minmax(0, 1.15fr); gap: 14px; }
        #services .service-feature { min-height: 555px; }
        #services .service-feature-content { padding: 23px; }
        #services .service-row { grid-template-columns: 112px minmax(0, 1fr); }
        #services .service-row > img { width: 112px; }
        #services .service-row-copy { padding: 15px; }
        #services .service-price-list { gap: 4px 9px; }
      }
      @media (max-width: 700px) {
        #services.services { padding: 78px 0; }
        #services .services-heading { align-items: flex-start; flex-direction: column; gap: 18px; margin-bottom: 26px; }
        #services .services-note { max-width: none; }
        #services .services-layout { grid-template-columns: 1fr; }
        #services .service-feature { min-height: 490px; }
        #services .service-menu { grid-template-rows: auto; }
        #services .service-row { grid-template-columns: 108px minmax(0, 1fr); }
        #services .service-row > img { width: 108px; min-height: 160px; }
        #services .service-row h3 { font-size: 1.08rem; }
        #services .service-row-copy { padding: 14px 13px; }
        #services .service-row p { font-size: .78rem; }
        #services .elderly-teaser { grid-template-columns: 88px minmax(0, 1fr); gap: 13px; padding: 12px; }
        #services .elderly-teaser img { width: 88px; height: 82px; }
        #services .elderly-teaser .service-coming { grid-column: 2; justify-self: start; }
      }
      @media (max-width: 380px) {
        #services .service-row { grid-template-columns: 84px minmax(0, 1fr); }
        #services .service-row > img { width: 84px; }
        #services .service-row-copy { padding: 12px 10px; }
        #services .service-price-list { flex-direction: column; gap: 3px; }
      }

      @keyframes gentle-float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-8px); } }
      @keyframes gentle-pulse { 0%, 100% { transform: scale(.9); opacity: .7; } 50% { transform: scale(1.15); opacity: 1; } }
      @keyframes orbit-drift { from { transform: translate3d(0, 0, 0) rotate(0); } to { transform: translate3d(20px, 14px, 0) rotate(20deg); } }
      @keyframes card-settle { from { opacity: 0; transform: translateY(18px) rotate(1deg); } to { opacity: 1; transform: translateY(0) rotate(0); } }
      @keyframes marker-breathe { 0%, 100% { box-shadow: 0 8px 22px rgba(48,55,95,.2); } 50% { box-shadow: 0 8px 28px rgba(88,40,136,.34); } }
      @keyframes button-arrive { from { opacity: 0; transform: translateY(12px) scale(.94); } to { opacity: 1; transform: translateY(0) scale(1); } }
      .motion-ready .reveal-on-scroll { opacity: 0; translate: 0 24px; transition: opacity .7s ease var(--reveal-delay, 0ms), translate .7s cubic-bezier(.2,.8,.2,1) var(--reveal-delay, 0ms); }
      .motion-ready .reveal-on-scroll.is-visible { opacity: 1; translate: 0 0; }

      @media (max-width: 900px) {
        .hero { min-height: 720px; }
        .hero-grid { min-height: 720px; grid-template-columns: minmax(0, .9fr) 1.1fr; }
        .hero-copy { padding-right: 14px; }
        .hero h1 { font-size: clamp(3rem, 6vw, 4.4rem); }
        .nav-links { gap: 1px; font-size: .8rem; }
        .nav-links a { padding: 9px 10px; }
        .trust-stat { padding-inline: 8px; }
        .why-layout { grid-template-columns: minmax(0, .82fr) minmax(0, 1.18fr); gap: 34px; }
        .why-visual > img { height: 540px; }
        .why-features { gap: 9px; }
        .why-feature { gap: 9px; padding: 13px 10px; }
      }
      @media (max-width: 700px) {
        html { scroll-padding-top: 72px; }
        section { scroll-margin-top: 70px; }
        .nav { min-height: 68px; }
        .logo img { height: 52px; }
        .menu-toggle { display: block; width: 44px; height: 44px; border-radius: 50%; background: #f2ebf7; font-size: 1.45rem; }
        .nav-links { top: calc(100% + 8px); left: 0; right: 0; padding: 12px; border-color: var(--line); }
        .nav-links a:last-child { text-align: center; margin-top: 5px; }
        .hero { min-height: 850px; }
        .hero-grid { min-height: 850px; grid-template-columns: 1fr; align-content: start; }
        .hero-copy { padding: 36px 0 18px; }
        .hero h1 { max-width: 520px; font-size: clamp(2.9rem, 11vw, 4.2rem); }
        .hero p { font-size: 1rem; }
        .hero-cta { gap: 10px; }
        .services, .plans, .scope, .why, .contact, .faq-section { padding: 72px 0; }
        .sgrid { gap: 18px; }
        .sfig { height: 205px; }
        .cost-explainer { gap: 10px; padding: 14px; }
        .cost-item { gap: 8px; }
        .cost-item p { line-height: 1.4; }
        .plans .tabs { max-width: 100%; overflow-x: auto; justify-content: flex-start; }
        .plans .tab { padding: 11px 15px; }
        .pcard { padding: 25px 21px 22px; }
        .scope .panel { padding: 16px 12px; }
        .scope .panel-head { padding: 19px 16px; }
        .scope .tabs { max-width: 100%; }
        .scope .scope-note { padding: 16px; }
        .why-layout { grid-template-columns: 1fr; gap: 34px; }
        .why-visual { width: min(100%, 430px); margin: 0 auto; padding-right: 12px; }
        .why-visual > img { height: min(112vw, 480px); }
        .why-copy { max-width: 600px; margin: 0 auto; }
        .why-features { grid-template-columns: 1fr; }
        .why-photo-caption { left: 20px; bottom: 49px; }
        .testimonials { padding: 24px 0; }
        .testimonials .trust-band { min-height: 340px; padding: 35px 5%; }
        .trust-stat { border-right: 0; padding: 12px 4px; }
        .trust-icon { font-size: 1.35rem; }
        .contact-grid { gap: 18px; }
        .process-section, .final-cta { padding: 70px 0; }
        .process-card { padding: 26px 18px; border-radius: 26px; }
        .process-grid { gap: 12px; }
        .brighter-banner { gap: 22px; }
        .faq-item:hover { transform: none; }
        footer .fbottom { width: 90%; }
      }

      /* Location-free interactive story banner */
      .hero-story { min-height: 700px; padding: 35px 0; background: radial-gradient(ellipse at 70% 50%, #f3eadc 0, transparent 49%), linear-gradient(110deg, #fffaf1, #f5f2e9 55%, #e9efe7); }
      .hero-story::before { inset: 8% auto auto -11%; width: 38vw; height: 38vw; border: 1px solid rgba(115,139,108,.12); border-radius: 50%; box-shadow: 0 0 0 35px rgba(115,139,108,.025), 0 0 0 82px rgba(115,139,108,.02); }
      .hero-story::after { inset: auto -14% -53% auto; width: 50vw; height: 50vw; background: radial-gradient(circle, rgba(224,167,126,.19), transparent 70%); }
      .hero-story .hero-grid { width: min(90%, 1280px); min-height: 620px; grid-template-columns: minmax(0, .94fr) minmax(0, 1.06fr); gap: clamp(32px, 6vw, 82px); align-items: center; }
      .hero-story .hero-copy { grid-column: 1; max-width: 580px; padding: 35px 0; }
      .hero-story .tagline { margin-bottom: 19px; color: #7a8f70; font-size: .72rem; letter-spacing: 2px; }
      .hero-story h1 { margin-bottom: 18px; color: #263a30; font: 700 clamp(2.6rem, 4.4vw, 4rem)/1.01 Georgia, "Times New Roman", serif; letter-spacing: -.055em; }
      .hero-story h1 span { color: #b8755e; white-space: nowrap; }
      .hero-story h1 span::after { content: none; }
      .hero-story .hero-copy > p { margin-bottom: 23px; color: #72786d; font-size: 1rem; line-height: 1.7; }
      .hero-care-picker { margin: 0 0 12px; }
      .hero-picker-label { display: block; margin-bottom: 9px; color: #465549; font-size: .76rem; font-weight: 800; }
      .hero-care-options { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 8px; }
      .hero-care-option { display: flex; align-items: center; justify-content: center; gap: 6px; min-width: 0; min-height: 43px; padding: 8px 9px; border: 1px solid rgba(83,104,78,.16); border-radius: 13px; background: rgba(255,255,255,.68); color: #65705f; font: 700 .74rem "Nunito", sans-serif; cursor: pointer; transition: transform .2s ease, border-color .2s ease, background .2s ease, color .2s ease, box-shadow .2s ease; }
      .hero-care-option span { color: #bc8065; font-size: .95rem; }
      .hero-care-option:hover { transform: translateY(-2px); border-color: rgba(120,143,111,.45); }
      .hero-care-option.active { border-color: #688162; background: #688162; color: #fff; box-shadow: 0 7px 18px rgba(83,112,77,.19); }
      .hero-care-option.active span { color: #f5d39c; }
      .hero-selection { display: flex; align-items: flex-start; gap: 11px; min-height: 64px; margin: 9px 0 14px; padding: 12px 14px; border-left: 3px solid #d19c70; border-radius: 0 13px 13px 0; background: rgba(255,255,255,.53); }
      .hero-selection-mark { color: #bd805f; }
      .hero-selection strong { color: #3e5142; font: 700 .82rem "Quicksand", sans-serif; }
      .hero-selection p { margin: 2px 0 0; color: #7b8076; font-size: .75rem; line-height: 1.4; }
      .hero-story .hero-cta { align-items: center; gap: 11px; margin: 16px 0 17px; }
      .hero-story .hero-cta .btn { min-width: auto; padding: 13px 20px; border-radius: 999px; background: #582888; color: white; box-shadow: 0 10px 24px rgba(88,40,136,.2); }
      .hero-story .hero-cta .btn span { margin-left: 8px; transition: transform .2s ease; }
      .hero-story .hero-cta .btn:hover span { display: inline-block; transform: translateX(3px); }
      .hero-story .hero-cta .btn-wa { min-width: auto; padding: 12px 17px; border: 1px solid rgba(40,143,96,.24); background: rgba(255,255,255,.7); color: #23875c; box-shadow: none; }
      .hero-story .badges { gap: 7px; }
      .hero-story .badge { padding: 6px 10px; background: rgba(255,255,255,.64); color: #6f796e; font-size: .68rem; box-shadow: none; }
      .hero-story .badge::before { color: #6c8a66; }
      .hero-visual { position: relative; width: 100%; height: min(62vw, 590px); min-height: 450px; isolation: isolate; }
      .hero-visual::before { content: ""; position: absolute; z-index: -1; inset: 22px -15px -15px 24px; border-radius: 46% 46% 34px 34px; background: #dce5d4; transform: rotate(3deg); }
      .hero-visual > img { position: relative; width: 100%; height: 100%; border: 9px solid rgba(255,255,255,.85); border-radius: 46% 46% 34px 34px; object-fit: cover; object-position: 50% 44%; box-shadow: 0 28px 70px rgba(49,64,47,.18); }
      .hero-visual-orbit { position: absolute; z-index: 1; top: 12%; right: -17px; width: 76px; height: 76px; border: 1px solid rgba(186,133,89,.45); border-radius: 50%; box-shadow: 0 0 0 9px rgba(255,255,255,.28); }
      .hero-visual-orbit::after { content: ""; position: absolute; top: 11px; right: 8px; width: 10px; height: 10px; border-radius: 50%; background: #d4a66c; }
      .hero-visual-note { position: absolute; z-index: 2; right: -20px; bottom: 52px; display: flex; align-items: center; gap: 11px; padding: 14px 17px; border: 1px solid rgba(255,255,255,.8); border-radius: 17px; background: rgba(255,255,255,.9); box-shadow: 0 14px 35px rgba(47,58,42,.15); backdrop-filter: blur(12px); }
      .hero-visual-note > span { display: grid; width: 37px; height: 37px; place-items: center; border-radius: 13px; background: #f7e9dc; color: #b57460; font-size: 1.2rem; }
      .hero-visual-note div { display: grid; }
      .hero-visual-note strong { color: #435346; font: 700 .78rem "Quicksand", sans-serif; }
      .hero-visual-note small { color: #899084; font-size: .67rem; }
      .hero-visual-stamp { position: absolute; z-index: 2; bottom: 34px; left: -28px; display: grid; width: 94px; height: 94px; align-content: center; border: 1px solid rgba(255,255,255,.55); border-radius: 50%; background: #b77660; color: #fffaf1; font: 700 .62rem/1.3 "Quicksand", sans-serif; letter-spacing: 1px; text-align: center; transform: rotate(-9deg); box-shadow: 0 13px 26px rgba(101,62,51,.2); }
      .hero-visual-stamp span { color: #f5d39c; font-size: .53rem; }
      @media (max-width: 900px) {
        .hero-story { min-height: 0; }
        .hero-story .hero-grid { min-height: 590px; gap: 28px; grid-template-columns: minmax(0, 1fr) minmax(0, .9fr); }
        .hero-story .hero-copy { padding-right: 0; }
        .hero-story h1 { font-size: clamp(2rem, 4.4vw, 4rem); }
        .hero-care-options { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .hero-visual { height: 510px; min-height: 0; }
        .hero-visual-note { right: -7px; }
      }
      @media (max-width: 700px) {
        .hero-story { min-height: 0; padding: 28px 0 54px; }
        .hero-story .hero-grid { width: 90%; min-height: 0; grid-template-columns: 1fr; gap: 28px; }
        .hero-story .hero-copy { max-width: none; padding: 24px 0 0; }
        .hero-story h1 { font-size: clamp(1.75rem, 10vw, 4rem); }
        .hero-story .hero-copy > p { font-size: .94rem; }
        .hero-story .hero-cta { flex-direction: column; align-items: stretch; width: 100%; }
        .hero-story .hero-cta .btn, .hero-story .hero-cta .btn-wa { width: 100%; min-width: 0; text-align: center; }
        .hero-visual { width: min(100% - 20px, 470px); height: min(115vw, 480px); min-height: 340px; margin: 0 auto; }
        .hero-visual-note { right: -13px; bottom: 38px; }
        .hero-visual-stamp { left: -16px; bottom: 20px; width: 79px; height: 79px; }
      }
      @media (max-width: 380px) {
        .hero-care-options { gap: 6px; }
        .hero-care-option { min-height: 41px; padding: 7px 6px; font-size: .7rem; }
        .hero-visual { min-height: 300px; }
        .hero-visual-note { right: -9px; padding: 10px 12px; }
      }
      .faq-grid, .faq-grid > * { min-width: 0; }
      @media (max-width: 900px) {
        .faq-grid { grid-template-columns: minmax(0, .8fr) minmax(0, 1.2fr); gap: 28px; }
      }
      @media (max-width: 700px) {
        .faq-section { padding: 68px 0; }
        .faq-grid { grid-template-columns: minmax(0, 1fr); gap: 22px; }
        .faq-heading { max-width: 560px; margin: 0; text-align: left; }
        .faq-heading h2 { max-width: 14ch; margin-bottom: 10px; font-size: clamp(1.9rem, 8vw, 2.3rem); line-height: 1.06; }
        .faq-heading p { font-size: .94rem; }
        .faq-heading .btn-wa { display: grid; width: 100%; min-height: 48px; place-items: center; margin-top: 14px; }
        .faq-list { gap: 10px; }
        .faq-item { border-radius: 15px; }
        .faq-question { grid-template-columns: 8px minmax(0, 1fr) 30px; min-height: 58px; gap: 9px; padding: 13px 12px; font-size: .9rem; line-height: 1.35; }
        .faq-toggle { width: 30px; height: 30px; }
        .faq-answer { font-size: .86rem; }
        .faq-answer p { padding: 0 13px 16px 29px; }
        .faq-item.open .faq-answer { max-height: 500px; }
        .faq-item:hover { transform: none; }
      }
      @media (max-width: 380px) {
        .faq-section { padding: 58px 0; }
        .faq-grid { gap: 18px; }
        .faq-question { grid-template-columns: 7px minmax(0, 1fr) 28px; gap: 8px; padding: 12px 10px; font-size: .86rem; }
        .faq-toggle { width: 28px; height: 28px; }
        .faq-answer p { padding: 0 11px 15px 25px; }
      }
      @media (prefers-reduced-motion: reduce) {
        html { scroll-behavior: auto; }
        *, *::before, *::after { animation-duration: .01ms !important; animation-iteration-count: 1 !important; scroll-behavior: auto !important; transition-duration: .01ms !important; }
        .motion-ready .reveal-on-scroll { opacity: 1; translate: none; }
      }

      /* Refund & Cancellation Policy popup */
      .policy-modal { position: fixed; inset: 0; margin: auto; height: fit-content; width: min(92vw, 820px); max-height: 88vh; padding: 0; border: 0; border-radius: 22px; background: #fff; color: var(--ink); box-shadow: 0 30px 80px rgba(48, 32, 71, .35); overflow: hidden; }
      .policy-modal[open] { display: flex; flex-direction: column; animation: policyIn .22s ease-out; }
      .policy-modal::backdrop { background: rgba(48, 32, 71, .55); backdrop-filter: blur(3px); }
      @keyframes policyIn { from { opacity: 0; transform: translateY(14px) scale(.98); } to { opacity: 1; transform: none; } }
      .policy-modal-head { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 20px 26px; background: var(--lavender); border-bottom: 1px solid var(--line); }
      .policy-modal-head h2 { margin: 0; font-size: 1.3rem; color: var(--teal); }
      .policy-close { flex: none; width: 38px; height: 38px; border: 0; border-radius: 50%; background: #fff; color: var(--teal); font-size: 1.5rem; line-height: 1; cursor: pointer; box-shadow: var(--shadow-sm); }
      .policy-close:hover, .policy-close:focus-visible { background: var(--teal); color: #fff; }
      .policy-modal-body { padding: 8px 26px 28px; overflow-y: auto; line-height: 1.65; font-size: .96rem; }
      .policy-modal-body h3 { margin: 24px 0 8px; font-size: 1.05rem; color: var(--teal); }
      .policy-modal-body h4 { margin: 16px 0 6px; font-size: .98rem; color: var(--ink); }
      .policy-modal-body p { margin: 0 0 10px; }
      .policy-modal-body ul, .policy-modal-body ol { margin: 0 0 12px; padding-left: 22px; }
      .policy-modal-body li { margin-bottom: 4px; }
      .policy-modal-body a { color: var(--teal); font-weight: 600; }
      .policy-table-wrap { overflow-x: auto; margin: 12px 0 14px; }
      .policy-table { width: 100%; border-collapse: collapse; font-size: .93rem; }
      .policy-table th, .policy-table td { padding: 9px 12px; border: 1px solid var(--line); text-align: left; }
      .policy-table th { background: var(--lavender); color: var(--teal); }
      body.policy-open { overflow: hidden; }
      @media (max-width: 600px) {
        .policy-modal { width: 100vw; max-width: 100vw; max-height: 100dvh; height: 100dvh; border-radius: 0; }
        .policy-modal-head, .policy-modal-body { padding-left: 18px; padding-right: 18px; }
      }
    </style>
  </head>
  <body>
    <header>
      <div class="container nav">
        <a href="#" class="logo" aria-label="TinyToes home">
          <img
            src="{{ asset('images/logo_bg.png') }}"
            alt="TinyToes — Little Steps. Big Care."
          />
        </a>
        <button
          class="menu-toggle"
          aria-label="Menu"
          aria-controls="site-navigation"
          aria-expanded="false"
          type="button"
        >
          ☰
        </button>
        <nav class="nav-links" id="site-navigation">
          <a href="#services">Services</a>
          <a href="#pricing">Plans &amp; Pricing</a>
          <a href="#scope">Scope</a>
          <a href="#why">Why TinyToes</a>
          <a href="#contact">Book Now</a>
        </nav>
      </div>
    </header>

    <!-- HERO -->
    <section class="hero hero-story">
      <div class="container hero-grid">
        <div class="hero-copy">
          <div class="tagline">A little more care in every day</div>
          <h1>Your Child’s Comfort, <span>Our Commitment.</span></h1>
          <p>Choose the kind of support your family needs. We’ll help you find a trusted caregiver who makes home feel a little easier.</p>
          <div class="hero-care-picker">
            <span class="hero-picker-label">What kind of care are you looking for?</span>
            <div class="hero-care-options" role="group" aria-label="Choose a care type">
              <button class="hero-care-option active" type="button" data-care="livein" aria-pressed="true"><span aria-hidden="true">⌂</span> Live-In</button>
              <button class="hero-care-option" type="button" data-care="day" aria-pressed="false"><span aria-hidden="true">☀</span> Day Nanny</button>
              <button class="hero-care-option" type="button" data-care="japa" aria-pressed="false"><span aria-hidden="true">♡</span> Newborn</button>
              <button class="hero-care-option" type="button" data-care="flexi" aria-pressed="false"><span aria-hidden="true">✳</span> Flexi</button>
            </div>
          </div>
          <div class="hero-selection" aria-live="polite">
            <span class="hero-selection-mark" aria-hidden="true">✦</span>
            <div><strong id="hero-care-title">Live-In care, made personal</strong><p id="hero-care-description">Steady, round-the-clock help in the comfort of your home.</p></div>
          </div>
          <div class="hero-cta">
            <a href="#pricing" class="btn" id="hero-care-cta">Explore plans <span aria-hidden="true">→</span></a>
            <a
              href="https://wa.me/918750285865?text=Hi%20TinyToes%2C%20I%27m%20looking%20for%20a%20nanny."
              class="btn btn-wa"
              target="_blank"
              rel="noopener"
              >Chat on WhatsApp</a
            >
          </div>
          <div class="badges"><div class="badge">Aadhaar verified</div><div class="badge">Police checked</div><div class="badge">First-aid trained</div></div>
        </div>

        <div class="hero-visual" aria-label="An Indian mother holding her newborn">
          <img src="{{ asset('images/page/indian-mother-newborn.jpg') }}" alt="Indian mother in a sari holding her newborn close" fetchpriority="high" />
          <div class="hero-visual-orbit" aria-hidden="true"></div>
          <div class="hero-visual-note"><span aria-hidden="true">♡</span><div><strong>Care, close to home</strong><small>For all the little moments</small></div></div>
          <div class="hero-visual-stamp" aria-hidden="true">LITTLE<br />STEPS<br /><span>BIG CARE</span></div>
        </div>
      </div>
    </section>

    <!-- SERVICES -->
    <section id="services" class="services">
      <div class="container">
        <div class="services-heading">
          <div class="services-heading-copy">
            <div class="services-eyebrow">THOUGHTFUL CARE, MADE PERSONAL</div>
            <h2 class="section-title">Care for your<br />kind of family.</h2>
            <p class="section-sub">From newborn days to your everyday rhythm, find the support that fits your home and your life.</p>
          </div>
          <div class="services-note"><span aria-hidden="true">✳</span><div>One trusted team.<br /><strong>Care at every stage.</strong></div></div>
        </div>

        <div class="services-layout">
          <article class="service-feature">
            <img src="{{ asset('images/page/indian-mother-newborn.jpg') }}" alt="Indian mother in a sari holding her newborn close" loading="lazy" />
            <div class="service-feature-content">
              <span class="service-tag">✿ &nbsp; Mother &amp; newborn care</span>
              <h3>Japa Care</h3>
              <p>Gentle, specialised support for new mothers and their little ones in those first precious months.</p>
              <div class="feature-bottom">
                <div class="feature-price"><span>TinyToes fee from</span><strong>₹15,999 + GST</strong><span>Nanny salary from ₹37,000/mo</span></div>
                <a href="#pricing" class="feature-link">Explore care <span aria-hidden="true">→</span></a>
              </div>
            </div>
          </article>

          <div class="service-menu" aria-label="More care options">
            <article class="service-row">
              <img src="{{ asset('images/page/indian-nanny-toddler.jpg') }}" alt="Indian nanny helping a toddler play with a shape toy" loading="lazy" />
              <div class="service-row-copy">
                <div class="service-row-top"><h3>Live-In Nanny</h3></div>
                <p>Round-the-clock care, right at home.</p>
                <div class="service-price-list"><span>Service <strong>₹14,999 + GST</strong></span><span>Salary <strong>₹26,000/mo</strong></span></div>
                <a href="#pricing" class="service-row-link">View plans <span aria-hidden="true">→</span></a>
              </div>
            </article>
            <article class="service-row">
              <img src="{{ asset('images/page/indian-caregiver-baby.jpg') }}" alt="Indian caregiver in a sari playing with a crawling baby" loading="lazy" />
              <div class="service-row-copy">
                <div class="service-row-top"><h3>Day Nanny</h3></div>
                <p>Reliable daytime care for your little one.</p>
                <div class="service-price-list"><span>Service <strong>₹6,999 + GST</strong></span><span>Salary <strong>₹15,000/mo</strong></span></div>
                <a href="#pricing" class="service-row-link">View plans <span aria-hidden="true">→</span></a>
              </div>
            </article>
            <article class="service-row">
              <img src="{{ asset('images/page/flexi-care.jpeg') }}" alt="Caregiver playing with a smiling baby and stacking rings" loading="lazy" />
              <div class="service-row-copy">
                <div class="service-row-top"><h3>Flexi Care</h3></div>
                <p>Flexible childcare when your plans need it.</p>
                <div class="service-price-list"><span>Price <strong>₹2,000 – ₹3,500 + GST</strong></span><span>Billed <strong>per day</strong></span></div>
                <a href="#contact" class="service-row-link">Book a day <span aria-hidden="true">→</span></a>
              </div>
            </article>
          </div>
        </div>

        <article class="elderly-teaser">
          <img src="{{ asset('images/page/indian-elder-care.jpg') }}" alt="Indian caregiver supporting an older woman in a sari" loading="lazy" />
          <div><h3>Elderly Care</h3><p>Compassionate support for the people who have always cared for you.</p></div>
          <span class="service-coming">COMING SOON</span>
        </article>
      </div>
    </section>

    <!-- PLANS & PRICING -->
    <section id="pricing" class="plans">
      <div class="container">
        <h2 class="section-title">Plans &amp; Pricing</h2>
        <p class="section-sub" style="margin-bottom: 8px">
          Simple plans for every stage. Choose how long you'd like care.
        </p>
        <p class="gst-note">
          Prices are before 18% GST, which is shown at checkout.
        </p>

        <div class="cost-explainer">
          <div class="cost-item">
            <span class="cost-icon">01</span>
            <div>
              <strong>TinyToes service fee</strong>
              <p>One-time, +18% GST</p>
            </div>
          </div>
          <span class="cost-plus">+</span>
          <div class="cost-item">
            <span class="cost-icon">02</span>
            <div>
              <strong>Nanny salary</strong>
              <p>Paid directly to your nanny</p>
            </div>
          </div>
        </div>

        <div class="tabs">
          <button class="tab active" data-tab="livein">Live-In Nanny</button>
          <button class="tab" data-tab="day">Day Nanny</button>
          <button class="tab" data-tab="japa">Japa Care</button>
        </div>

        <!-- LIVE-IN -->
        <div class="panel active" id="livein">
          <div class="panel-head">
            <h3>Live-In Nanny plans</h3>
            <p>Round-the-clock care, living with your family.</p>
          </div>
          <div class="pgrid">
            <div class="pcard">
              <div class="pname">Premium</div>
              <div class="pvalid">Valid 6 months</div>
              <div class="pprice">₹14,999</div>
              <div class="pgst">+ 18% GST · one-time TinyToes fee</div>
              <p class="pdesc">Consistent care for your baby's development.</p>
              <div class="psal">
                + Nanny salary from <strong>₹26,000/month</strong>, paid
                directly to her
              </div>
              <button
                class="btn choose"
                data-plan="Live-In Nanny — Premium (6 months)"
              >
                Choose Premium
              </button>
            </div>

            <div class="pcard featured">
              <div class="pname">Signature</div>
              <div class="pvalid">Valid 12 months</div>
              <div class="pprice">₹28,999</div>
              <div class="pgst">+ 18% GST · one-time TinyToes fee</div>
              <p class="pdesc">
                Long-term care for a happier, healthier tomorrow.
              </p>
              <div class="psal">
                + Nanny salary from <strong>₹26,000/month</strong>, paid
                directly to her
              </div>
              <button
                class="btn choose"
                data-plan="Live-In Nanny — Signature (12 months)"
              >
                Choose Signature
              </button>
            </div>
          </div>
        </div>

        <!-- DAY -->
        <div class="panel" id="day">
          <div class="panel-head">
            <h3>Day Nanny plans</h3>
            <p>Reliable daytime care for your little one.</p>
          </div>
          <div class="pgrid">
            <div class="pcard">
              <div class="pname">Essential</div>
              <div class="pvalid">Valid 1 month</div>
              <div class="pprice">₹6,999</div>
              <div class="pgst">+ 18% GST · one-time TinyToes fee</div>
              <p class="pdesc">A great way to get started with trusted care.</p>
              <div class="psal">
                + Nanny salary from <strong>₹15,000/month</strong>, paid
                directly to her
              </div>
              <button
                class="btn choose"
                data-plan="Day Nanny — Essential (1 month)"
              >
                Choose Essential
              </button>
            </div>

            <div class="pcard">
              <div class="pname">Comfort</div>
              <div class="pvalid">Valid 3 months</div>
              <div class="pprice">₹8,999</div>
              <div class="pgst">+ 18% GST · one-time TinyToes fee</div>
              <p class="pdesc">
                More time for stronger bonds and greater comfort.
              </p>
              <div class="psal">
                + Nanny salary from <strong>₹15,000/month</strong>, paid
                directly to her
              </div>
              <button
                class="btn choose"
                data-plan="Day Nanny — Comfort (3 months)"
              >
                Choose Comfort
              </button>
            </div>

            <div class="pcard">
              <div class="pname">Premium</div>
              <div class="pvalid">Valid 6 months</div>
              <div class="pprice">₹14,999</div>
              <div class="pgst">+ 18% GST · one-time TinyToes fee</div>
              <p class="pdesc">
                Consistent daytime care for your child's development.
              </p>
              <div class="psal">
                + Nanny salary from <strong>₹15,000/month</strong>, paid
                directly to her
              </div>
              <button
                class="btn choose"
                data-plan="Day Nanny — Premium (6 months)"
              >
                Choose Premium
              </button>
            </div>

            <div class="pcard featured">
              <div class="pname">Signature</div>
              <div class="pvalid">Valid 12 months</div>
              <div class="pprice">₹28,999</div>
              <div class="pgst">+ 18% GST · one-time TinyToes fee</div>
              <p class="pdesc">
                Long-term daytime care for a happier, healthier tomorrow.
              </p>
              <div class="psal">
                + Nanny salary from <strong>₹15,000/month</strong>, paid
                directly to her
              </div>
              <button
                class="btn choose"
                data-plan="Day Nanny — Signature (12 months)"
              >
                Choose Signature
              </button>
            </div>
          </div>
        </div>

        <!-- JAPA -->
        <div class="panel" id="japa">
          <div class="panel-head">
            <h3>Japa Care plans</h3>
            <p>Specialised care for new mothers and newborns.</p>
          </div>
          <div class="pgrid">
            <div class="pcard">
              <div class="pname">Comfort</div>
              <div class="pvalid">Valid 3 months</div>
              <div class="pprice">₹15,999</div>
              <div class="pgst">+ 18% GST · one-time TinyToes fee</div>
              <p class="pdesc">
                Expert support during your most important days.
              </p>
              <div class="psal">
                + Nanny salary <strong>₹37,000/month</strong>, paid directly to
                her
              </div>
              <button
                class="btn choose"
                data-plan="Japa Care — Comfort (3 months)"
              >
                Choose Comfort
              </button>
            </div>

            <div class="pcard featured">
              <div class="pname">Premium</div>
              <div class="pvalid">Valid 6 months</div>
              <div class="pprice">₹23,999</div>
              <div class="pgst">+ 18% GST · one-time TinyToes fee</div>
              <p class="pdesc">
                Extended support for a confident postpartum journey.
              </p>
              <div class="psal">
                + Nanny salary <strong>₹37,000/month</strong>, paid directly to
                her
              </div>
              <button
                class="btn choose"
                data-plan="Japa Care — Premium (6 months)"
              >
                Choose Premium
              </button>
            </div>
          </div>
        </div>

        <!-- Worked example -->
        {{-- <div class="calc-example">
          <strong>Example — Day Nanny · Premium plan (6 months):</strong>
          <div class="lines">
            ₹14,999 TinyToes fee + ₹2,700 (18% GST) + ₹90,000 nanny salary
            (₹15,000 × 6 months)
          </div>
                   <span class="total">Total: ₹1,07,699</span>
        </div> --}}

        <!-- FLEXI -->
        <div class="flexi">
          <div class="flexi-grid">
            <div>
              <h3>Flexi Care</h3>
              <p>
                Need a helping hand for just one day? Convenient, short-duration
                childcare support without a long-term service plan.
              </p>
              <p class="flexi-range">
                <strong>Day, Live-In, Japa</strong> · starting at
              </p>
              <div class="fprice">₹2,000 + GST / day</div>
              <div class="fsmall">
                ₹2,000 – ₹3,500 + GST depending on requirement · confirmed before
                booking
              </div>
              <div class="flexi-points">
                <div>Transparent pricing</div>
                <div>Flexible options</div>
                <div>Verified caregivers</div>
              </div>
            </div>
            <div class="flexi-actions">
              <a href="#contact" class="btn">Book a Day</a>
              <p>Not sure which plan suits your family?</p>
              <a
                href="https://wa.me/918750285865?text=Hi%20TinyToes%2C%20which%20plan%20suits%20my%20family%3F"
                class="btn btn-wa"
                target="_blank"
                rel="noopener"
              >Ask us on WhatsApp</a>
            </div>
          </div>
        </div>

        <div class="pricing-note">
          <strong>What the TinyToes fee covers:</strong> Sourcing &amp;
          screening, Aadhaar verification, police verification, first-aid
          training, and our 48-hour replacement guarantee. Nanny salary is paid
          directly by you to the nanny each month. 18% GST applies on the
          TinyToes fee and is shown at checkout.
        </div>
      </div>
    </section>

    <!-- SCOPE -->
    <section id="scope" class="scope">
      <div class="container">
        <h2 class="section-title">Scope of Work</h2>
        <p class="section-sub">
          What your nanny will do — clear duties from day one, so everyone knows
          what to expect.
        </p>

        <div class="tabs">
          <button class="tab active" data-scope="sjapa">Japa Nanny</button>
          <button class="tab" data-scope="slivein">Live-In Nanny</button>
          <button class="tab" data-scope="sday">Day Nanny</button>
        </div>

        <div class="panel active" id="sjapa">
          <div class="panel-head">
            <h3>Japa Nanny</h3>
            <p>Specialised care for new mothers and newborns (0 – 6 months)</p>
          </div>
          <div class="scope-grid">
            <div class="slist inc">
              <h4>✔ Included</h4>
              <ul>
                <li>Newborn bathing, gentle oil massage and grooming</li>
                <li>
                  Feeding support, including breastfeeding positions, burping
                  and bottle sterilisation
                </li>
                <li>Diaper changes, hygiene and prevention of diaper rashes</li>
                <li>
                  Swaddling and helping establish a safe, comfortable sleep

                  routine
                </li>
                <li>
                  Postpartum support, including gentle massage and assistance
                  with the mother's rest and recovery
                </li>
                <li>Washing and folding the baby's and mother's clothes</li>
                <li>
                  Keeping the baby's room, cot and feeding essentials clean
                </li>
                <li>
                  Monitoring feeding, sleeping and diaper routines and sharing
                  daily updates
                </li>
                <li>
                  Supporting the mother with newborn handling and basic baby
                  care guidance
                </li>
              </ul>
            </div>
            <div class="slist exc">
              <h4>✕ Not included</h4>
              <ul>
                <li>Cooking for the family or general household cleaning</li>
                <li>Medical treatments, injections or nursing procedures</li>
                <li>Care of other children or elderly family members</li>
                <li>
                  Heavy household work, laundry for the entire family or grocery
                  shopping
                </li>
              </ul>
            </div>
          </div>
        </div>

        <div class="panel" id="slivein">
          <div class="panel-head">
            <h3>Live-In Nanny</h3>
            <p>Comprehensive care, living with your family (0 – 12 hours)</p>
          </div>
          <div class="scope-grid">
            <div class="slist inc">
              <h4>✔ Included</h4>
              <ul>
                <li>All Japa Nanny duties</li>
                <li>Meal preparation for the baby and family</li>
                <li>Grocery shopping and running errands</li>
                <li>Light household chores related to the baby</li>
                <li>Maintaining a clean and safe environment for the baby</li>
                <li>Daily updates on baby's activities and needs</li>
                <li>24/7 availability for emergencies or urgent needs</li>
              </ul>
            </div>
            <div class="slist exc">
              <h4>✕ Not included</h4>
              <ul>
                <li>Medical treatments, injections or nursing procedures</li>
                <li>Care of other children or elderly family members</li>
                <li>Heavy household work or deep cleaning</li>
                <li>Cooking specialized meals (e.g., diabetic, gluten-free)</li>
              </ul>
            </div>
          </div>
        </div>

        <div class="panel" id="sday">
          <div class="panel-head">
            <h3>Day Nanny</h3>
            <p>Flexible daytime care, tailored to your needs</p>
          </div>
          <div class="scope-grid">
            <div class="slist inc">
              <h4>✔ Included</h4>
              <ul>
                <li>All Japa Nanny duties</li>
                <li>Meal preparation for the baby</li>
                <li>Grocery shopping and running errands (within reason)</li>
                <li>Light household chores related to the baby</li>
                <li>Maintaining a clean and safe environment for the baby</li>
                <li>Daily updates on baby's activities and needs</li>
              </ul>
            </div>
            <div class="slist exc">
              <h4>✕ Not included</h4>
              <ul>
                <li>Cooking for the family</li>
                <li>Medical treatments, injections or nursing procedures</li>
                <li>Care of other children or elderly family members</li>
                <li>Heavy household work or deep cleaning</li>
                <li>Grocery shopping outside agreed hours</li>
              </ul>
            </div>
          </div>
        </div>

        <div class="scope-note">
          <div class="scope-note-icon">i</div>
          <div>
            <strong>For a clear and comfortable experience:</strong>
            Duties, hours and any special requirements should be confirmed before the nanny joins. If a task falls outside the scope above, discuss it in advance so expectations remain transparent for everyone.
          </div>
        </div>
      </div>
    </section>

    <!-- WHY TINYTOES -->
    <section id="why" class="why">
      <div class="container why-layout">
        <div class="why-visual">
          <img
            src="{{ asset('images/page/indian-caregiver-baby.jpg') }}"
            alt="Indian caregiver in a sari engaging a baby at home"
            loading="lazy"
          />
          <div class="why-photo-caption">
            <span>Care that feels like family</span>
            <strong>Little moments. Lasting trust.</strong>
          </div>
          <div class="why-rating-card">
            <span class="why-rating-stars" aria-label="Five stars">★★★★★</span>
            <strong>4.9 <small>/ 5</small></strong>
            <span>parent rating</span>
          </div>
        </div>

        <div class="why-copy">
          <div class="why-kicker"><span>WHY FAMILIES CHOOSE US</span><i></i></div>
          <h2>More than a match.<br /><em>Peace of mind.</em></h2>
          <p class="why-intro">
            The right care brings a little more ease to every day. We help you find a caregiver you can welcome into your family with confidence.
          </p>

          <div class="why-features">
            <article class="why-feature">
              <span class="why-feature-icon" aria-hidden="true">✓</span>
              <div>
                <h3>Carefully vetted</h3>
                <p>Aadhaar-verified, police-checked and trained in childcare.</p>
              </div>
            </article>
            <article class="why-feature">
              <span class="why-feature-icon" aria-hidden="true">₹</span>
              <div>
                <h3>Clear from day one</h3>
                <p>Upfront fees make it easier to plan with confidence.</p>
              </div>
            </article>
            <article class="why-feature">
              <span class="why-feature-icon" aria-hidden="true">↔</span>
              <div>
                <h3>Plans that fit your life</h3>
                <p>Choose the care you need, with flexibility to change plans.</p>
              </div>
            </article>
            <article class="why-feature">
              <span class="why-feature-icon" aria-hidden="true">♡</span>
              <div>
                <h3>Here when you need us</h3>
                <p>Our support team is available around the clock.</p>
              </div>
            </article>
          </div>

          <a class="why-link" href="#contact">Find care for your family <span aria-hidden="true">→</span></a>
        </div>
      </div>
    </section>

    <!-- TESTIMONIALS -->
    <section class="testimonials">
      <div class="trust-band">
        <div class="trust-content">
          <h2 class="section-title">Trusted by families across the city</h2>
          <div class="trust-grid">
            <div class="trust-stat">
              <div class="trust-icon">◎</div>
              <div class="trust-number">50K<sup>+</sup></div>
              <div class="trust-label">Verified nannies</div>
            </div>
            <div class="trust-stat">
              <div class="trust-icon">♡</div>
              <div class="trust-number">1K<sup>+</sup></div>
              <div class="trust-label">Happy families</div>
            </div>
            <div class="trust-stat">
              <div class="trust-icon">☆</div>
              <div class="trust-number">4.9<sup>★</sup></div>
              <div class="trust-label">Parent rating</div>
            </div>
            <div class="trust-stat">
              <div class="trust-icon">⌖</div>
              <div class="trust-number">100<sup>%</sup></div>
              <div class="trust-label">Safety focused</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- CONTACT -->
    <section id="contact" class="contact">
      <div class="container">
        <h2 class="section-title">Get In Touch</h2>
        <p class="section-sub">
          Have questions? Ready to book? We're here to help.
        </p>

        <div class="contact-grid">
          <div class="cinfo">
            <h3>Contact Information</h3>
            <div class="item">
              <div class="ic">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7.2 3.5 10 8.2 8.3 10c1 2.1 2.7 3.8 4.8 4.8l1.8-1.7 4.7 2.8-.7 3.2c-.2.9-1 1.5-1.9 1.4C9.9 19.7 4.3 14.1 3.5 7c-.1-.9.5-1.7 1.4-1.9l2.3-.6Z"/></svg>
              </div>
              <div>+91 87503 85865</div>
            </div>
            <div class="item">
              <div class="ic">
                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg>
              </div>
              <div>tinytoes.care@hotmail.com</div>
            </div>
            <div class="item">
              <div class="ic">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>
              </div>
              <div>Bengaluru, India</div>
            </div>
          </div>

          <form id="contact-form" method="POST" action="{{ route('contact.store') }}">
            @csrf
            <input type="hidden" id="plan" name="plan" value="{{ old('plan') }}" />
            @if (session('contact-success'))
              <div class="form-feedback success" role="status">{{ session('contact-success') }}</div>
            @endif
            @error('mail')
              <div class="form-feedback error" role="alert">{{ $message }}</div>
            @enderror
            <label for="name">Your Name</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" autocomplete="name" required class="@error('name') is-invalid @enderror" />
            @error('name') <span class="field-error">{{ $message }}</span> @enderror

            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" required class="@error('email') is-invalid @enderror" />
            @error('email') <span class="field-error">{{ $message }}</span> @enderror

            <label for="message">Message</label>
            <textarea id="message" name="message" rows="4" required class="@error('message') is-invalid @enderror">{{ old('message') }}</textarea>
            @error('message') <span class="field-error">{{ $message }}</span> @enderror

            <button type="submit" class="btn">Send Message</button>

            <div class="hp">
              <label for="honey">Leave this field empty</label>
              <input type="text" id="honey" name="honey" tabindex="-1" autocomplete="off" />
            </div>
          </form>
        </div>
      </div>
    </section>

    <!-- PROCESS -->
    <section class="process-section">
      <div class="container">
        <div class="process-card">
          <div class="process-eyebrow">Our Process</div>
          <h2>From your need to the right care</h2>
          <p>A simple, transparent and trusted process, in six steps.</p>

          <div class="process-grid">
            <article class="process-step">
              <div class="step-top"><span class="step-icon">▤</span><span class="step-number">01</span></div>
              <h3>Requirement</h3>
              <p>Share your child's age, care type, location and preferences.</p>
            </article>
            <article class="process-step">
              <div class="step-top"><span class="step-icon">⌖</span><span class="step-number">02</span></div>
              <h3>Matching</h3>
              <p>Our team builds a curated shortlist from our verified pool.</p>
            </article>
            <article class="process-step">
              <div class="step-top"><span class="step-icon">✓</span><span class="step-number">03</span></div>
              <h3>Verification</h3>
              <p>Identity, background and references are checked.</p>
            </article>
            <article class="process-step">
              <div class="step-top"><span class="step-icon">◉</span><span class="step-number">04</span></div>
              <h3>Interview</h3>
              <p>Meet shortlisted caregivers in a secure video call.</p>
            </article>
            <article class="process-step">
              <div class="step-top"><span class="step-icon">♙</span><span class="step-number">05</span></div>
              <h3>Joining</h3>
              <p>We handle contract, documentation and onboarding.</p>
            </article>
            <article class="process-step">
              <div class="step-top"><span class="step-icon">◌</span><span class="step-number">06</span></div>
              <h3>Support</h3>
              <p>A dedicated team supports replacement and ongoing needs.</p>
            </article>
          </div>
        </div>

        <div class="brighter-banner">
          <div class="brighter-art">☀</div>
          <div class="brighter-copy">
            <div class="eyebrow">Care today. Brighter tomorrows.</div>
            <h2>Give your child a brighter tomorrow</h2>
            <p>When care is there, life moves forward: you can pursue your dreams while your child grows with trusted care.</p>
            <a href="#contact" class="btn">Book a Nanny &nbsp;→</a>
          </div>
          <div class="brighter-scribble">Care<br />Play<br />Grow<br />Together <span>♡</span></div>
        </div>
      </div>
    </section>

    <!-- FAQ -->
    <section class="faq-section">
      <div class="container faq-grid">
        <aside class="faq-heading">
          <h2>Frequently asked questions</h2>
          <p>Everything you need to know before booking.</p>
          <p>Still have a question?</p>
          <a href="https://wa.me/918750285865?text=Hi%20TinyToes%2C%20I%20have%20a%20question." class="btn btn-wa" target="_blank" rel="noopener">Chat on WhatsApp</a>
        </aside>

        <div class="faq-list">
          <article class="faq-item open">
            <button class="faq-question" type="button" aria-expanded="true"><span class="faq-dot"></span><span>What plans do you offer?</span><span class="faq-toggle">⌄</span></button>
            <div class="faq-answer"><p>We offer Live-In, Day Nanny and Japa Care plans, along with short-duration Flexi Care options.</p></div>
          </article>
          <article class="faq-item">
            <button class="faq-question" type="button" aria-expanded="false"><span class="faq-dot"></span><span>Are prices inclusive of GST?</span><span class="faq-toggle">⌄</span></button>
            <div class="faq-answer"><p>Our listed service fees are before 18% GST. The GST amount is clearly shown before checkout.</p></div>
          </article>
          <article class="faq-item">
            <button class="faq-question" type="button" aria-expanded="false"><span class="faq-dot"></span><span>How are caregivers verified?</span><span class="faq-toggle">⌄</span></button>
            <div class="faq-answer"><p>Caregivers go through identity, Aadhaar, background and police verification, plus interviews and reference checks.</p></div>
          </article>
          <article class="faq-item">
            <button class="faq-question" type="button" aria-expanded="false"><span class="faq-dot"></span><span>Can I meet the caregiver before she joins?</span><span class="faq-toggle">⌄</span></button>
            <div class="faq-answer"><p>Yes. You can meet shortlisted caregivers through a secure video interview before making your choice.</p></div>
          </article>
          <article class="faq-item">
            <button class="faq-question" type="button" aria-expanded="false"><span class="faq-dot"></span><span>What if a caregiver leaves or isn't the right fit?</span><span class="faq-toggle">⌄</span></button>
            <div class="faq-answer"><p>Our support team can help with a suitable replacement according to the plan's replacement policy.</p></div>
          </article>
          <article class="faq-item">
            <button class="faq-question" type="button" aria-expanded="false"><span class="faq-dot"></span><span>What is Flexi Care?</span><span class="faq-toggle">⌄</span></button>
            <div class="faq-answer"><p>Flexi Care provides short-duration care for families who need a verified caregiver for a day or a few days.</p></div>
          </article>
          <article class="faq-item">
            <button class="faq-question" type="button" aria-expanded="false"><span class="faq-dot"></span><span>Is elderly care available?</span><span class="faq-toggle">⌄</span></button>
            <div class="faq-answer"><p>Elderly Care is coming soon. Please contact us to register your interest and receive updates.</p></div>
          </article>
          <article class="faq-item">
            <button class="faq-question" type="button" aria-expanded="false"><span class="faq-dot"></span><span>Which cities do you serve?</span><span class="faq-toggle">⌄</span></button>
            <div class="faq-answer"><p>We currently focus on Bengaluru and are expanding services to more Indian cities.</p></div>
          </article>
          <article class="faq-item">
            <button class="faq-question" type="button" aria-expanded="false"><span class="faq-dot"></span><span>How does payment work?</span><span class="faq-toggle">⌄</span></button>
            <div class="faq-answer"><p>The TinyToes service fee is paid to TinyToes, while the nanny's monthly salary is paid directly to the nanny.</p></div>
          </article>
        </div>
      </div>
    </section>

    <!-- FINAL CTA -->
    <section class="final-cta">
      <div class="container">
        <div class="final-cta-card">
          <h2>Ready to find your nanny?</h2>
          <p>Trusted childcare is just a few steps away.</p>
          <div class="final-cta-actions">
            <a href="#contact" class="btn">Find a Nanny &nbsp;→</a>
            <a href="https://wa.me/918750285865?text=Hi%20TinyToes%2C%20I%27m%20looking%20for%20a%20nanny." class="btn btn-wa" target="_blank" rel="noopener">Chat on WhatsApp</a>
          </div>
        </div>
      </div>
    </section>

    <!-- FOOTER -->
    <footer>
      <div class="container fgrid">
        <div>
          <a href="#" class="logo" aria-label="TinyToes home">
            <img
              src="{{ asset('images/logo_bg.png') }}"
              alt="TinyToes — Little Steps. Big Care."
            />
          </a>
          <p>Trusted, verified and trained nannies for safer, happier care at every stage of family life.</p>
        </div>

        <div>
          <h4>Quick Links</h4>
          <a href="#services">Services</a>
          <a href="#pricing">Plans &amp; Pricing</a>
          <a href="#scope">Scope</a>
          <a href="#why">Why TinyToes</a>
          <a href="#contact">Book Now</a>
        </div>

        <div>
          <h4>Contact Us</h4>
          <div class="item">
            <div class="ic">
              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7.2 3.5 10 8.2 8.3 10c1 2.1 2.7 3.8 4.8 4.8l1.8-1.7 4.7 2.8-.7 3.2c-.2.9-1 1.5-1.9 1.4C9.9 19.7 4.3 14.1 3.5 7c-.1-.9.5-1.7 1.4-1.9l2.3-.6Z"/></svg>
            </div>
            <div>+91 87503 85865</div>
          </div>
          <div class="item">
            <div class="ic">
              <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg>
            </div>
            <div>tinytoes.care@hotmail.com</div>
          </div>
          <div class="item">
            <div class="ic">
              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>
            </div>
            <div>Bengaluru, India</div>
          </div>
        </div>

        <div>
          <h4>Follow Us</h4>
          <div class="footer-social">
            <a href="https://www.facebook.com/tinytoesindia" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 8h3V4h-3c-3.3 0-5 1.8-5 5v2H6v4h3v5h4v-5h3l1-4h-4V9c0-.7.3-1 1-1Z"/></svg>
            </a>
            <a href="https://www.instagram.com/tinytoesindia" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
              <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1"/></svg>
            </a>
            <a href="https://www.linkedin.com/company/tinytoesindia" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">
              <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="9" width="4" height="12"/><circle cx="5" cy="5" r="2"/><path d="M11 21V9h4v2c1-1.5 2.3-2.2 4-2.2 2.8 0 4 1.8 4 5V21h-4v-6c0-1.7-.6-2.5-2-2.5-1.5 0-2 1-2 3v5.5Z"/></svg>
            </a>
          </div>
        </div>
      </div>

      <div class="fbottom">
        <div>© 2026 TinyToes. Made with care in Bengaluru.</div>
        <div class="legal">
          <a href="#refund-policy" data-open-policy="refund-policy">Refund & Cancellation Policy</a>
        </div>
      </div>
    </footer>

    <!-- Refund & Cancellation Policy popup -->
    <dialog id="refund-policy" class="policy-modal" aria-labelledby="refund-policy-title">
      <div class="policy-modal-head">
        <h2 id="refund-policy-title">TinyToes – Refund &amp; Cancellation Policy</h2>
        <button type="button" class="policy-close" data-close-policy aria-label="Close policy">&times;</button>
      </div>
      <div class="policy-modal-body">
        <h3>1. Introduction</h3>
        <p>At TinyToes, we strive to provide reliable, transparent, and professional caregiving services.</p>
        <p>This Refund &amp; Cancellation Policy outlines the conditions under which customers may request a refund, cancel their service booking, or opt for caregiver replacement.</p>
        <p>This Policy applies to services booked through TinyToes.</p>
        <p>All refund decisions will be subject to the terms communicated at booking and applicable Indian consumer protection laws.</p>

        <h3>2. Service Facilitation Fee and Enrollment Fee</h3>
        <p>TinyToes charges a Service Facilitation Fee (SFF) for caregiver sourcing, matching, coordination, and support during the selected plan validity.</p>
        <p>A plan-specific Enrollment Fee is collected to initiate the caregiver matching process.</p>
        <p>The Enrollment Fee forms part of the total SFF and is adjusted against the selected plan amount.</p>
        <h4>Enrollment Fee Structure</h4>
        <div class="policy-table-wrap">
          <table class="policy-table">
            <thead>
              <tr><th>Plan</th><th>Total SFF (Excl. GST)</th><th>Enrollment Fee</th></tr>
            </thead>
            <tbody>
              <tr><td>Essential (1 month)</td><td>₹7,999</td><td>₹2,000</td></tr>
              <tr><td>Comfort (3 months)</td><td>₹9,999</td><td>₹3,000</td></tr>
              <tr><td>Premium (6 months)</td><td>₹15,999</td><td>₹4,000</td></tr>
              <tr><td>Signature (12 months)</td><td>₹29,999</td><td>₹5,000</td></tr>
              <tr><td>Japa Care — Comfort (3 months)</td><td>₹16,999</td><td>₹4,000</td></tr>
              <tr><td>Japa Care — Premium (6 months)</td><td>₹24,999</td><td>₹5,000</td></tr>
            </tbody>
          </table>
        </div>
        <p>The Enrollment Fee is ordinarily non-refundable, except where applicable law requires otherwise.</p>
        <p>All fees are subject to applicable GST.</p>

        <h3>3. Full Refund Eligibility</h3>
        <p>A customer may be eligible for a refund of 100% of the SFF excluding the Enrollment Fee under the following circumstances.</p>
        <h4>3.1 No Caregiver Profiles Shared</h4>
        <p>If TinyToes is unable to share any suitable caregiver profiles and the customer decides to cancel the booking, the customer will be eligible for a refund of the SFF paid, including the Enrollment Fee.</p>
        <h4>3.2 No Caregiver Selected</h4>
        <p>If TinyToes shares caregiver profiles but the customer does not select any caregiver, the customer may request cancellation.</p>
        <p>In such cases, the customer will be eligible for a refund of 100% of the SFF paid, excluding the Enrollment Fee, provided no caregiver has joined.</p>
        <h4>3.3 Caregiver No-Show on Joining</h4>
        <p>If a selected caregiver fails to report on the mutually confirmed joining date, the customer may choose either:</p>
        <ul>
          <li>A replacement caregiver without an additional SFF.</li>
          <li>Cancellation and a refund of 100% of the SFF paid, excluding the Enrollment Fee.</li>
        </ul>
        <p>The customer must communicate their preferred resolution to TinyToes.</p>
        <p>These provisions do not restrict any greater refund or other remedy required under applicable law.</p>

        <h3>4. Cancellation Before Caregiver Joining</h3>
        <p>If a customer cancels the booking after initiating the selection process, and the cancellation does not qualify for a full refund under Clause 3, a deduction of 50% of the total plan SFF may apply.</p>
        <p>This includes cancellation after confirming a caregiver or withdrawing from an agreed selection or interview arrangement for personal reasons.</p>
        <p>The 50% deduction will be calculated on the entire plan SFF, excluding GST.</p>
        <p>The Enrollment Fee is already included in the total SFF and will not be deducted again.</p>

        <h3>5. Cancellation After Caregiver Joining</h3>
        <p>Refund eligibility after caregiver joining depends on the total number of service days completed.</p>
        <h4>5.1 Fewer Than 15 Service Days</h4>
        <p>If the caregiver has completed fewer than 15 service days, the customer may choose:</p>
        <ul>
          <li>A replacement caregiver under the active service plan; or</li>
          <li>Cancellation with a deduction of 50% of the total plan SFF, excluding GST.</li>
        </ul>
        <p>The remaining eligible amount will be refunded, subject to the payment received and applicable tax adjustments.</p>
        <h4>5.2 15 or More Service Days</h4>
        <p>If the caregiver has completed 15 or more service days, the SFF will ordinarily be non-refundable.</p>
        <p>The customer may continue requesting eligible caregiver replacements during the remaining plan validity or opt for a Credit Note which allows them to avail service at a future date.</p>
        <h4>5.3 Calculation of Service Days</h4>
        <p>For the purpose of determining refund eligibility:</p>
        <ul>
          <li>Service days completed by the first caregiver and any replacement caregivers will be combined.</li>
          <li>Only days on which caregiving services were actually provided will count.</li>
          <li>A change of caregiver will not reset the accumulated service-day count.</li>
        </ul>
        <p>For example, if the first caregiver completes 8 service days and the replacement completes 7 service days, the total will be considered 15 service days.</p>
        <p>These provisions remain subject to applicable statutory rights and remedies for deficient services.</p>

        <h3>6. Customer-Initiated Cancellation</h3>
        <p>If a customer chooses to discontinue the service for personal reasons, a 50% deduction of the total plan SFF may apply, subject to the other eligibility conditions in this Policy.</p>
        <p>Examples include:</p>
        <ul>
          <li>Relocation to another location or city.</li>
          <li>Changes in childcare requirements.</li>
          <li>Independently hiring another caregiver.</li>
          <li>No longer requiring caregiving services.</li>
          <li>Changes in personal or family circumstances.</li>
        </ul>
        <p>The deduction will be calculated on the entire plan amount excluding GST.</p>
        <p>The Enrollment Fee will not be deducted separately again.</p>
        <p>Where another provision of this Policy provides a greater refund entitlement, or applicable law requires a different outcome, that provision or legal requirement will prevail.</p>

        <h3>7. Refund Calculation</h3>
        <p>Where a 50% deduction applies, the deduction will be calculated on the entire plan SFF, including GST.</p>
        <h4>Important Conditions</h4>
        <ol>
          <li>The 50% deduction is calculated on the entire plan SFF, not on the amount remaining after the Enrollment Fee.</li>
          <li>The Enrollment Fee is included in the deduction calculation and is not deducted twice.</li>
          <li>Any refund payable cannot exceed the eligible amount actually received from the customer.</li>
          <li>For partially paid bookings, any unpaid balance, applicable cancellation liability, and refund eligibility will be reconciled according to the agreed payment terms and applicable law.</li>
          <li>GST adjustments will be handled separately in accordance with applicable tax requirements.</li>
        </ol>

        <h3>8. Caregiver Replacement Instead of Refund</h3>
        <p>Customers may choose to continue their active plan by requesting a replacement caregiver rather than cancelling the service.</p>
        <p>TinyToes will make reasonable efforts to identify and share suitable replacement profiles based on:</p>
        <ul>
          <li>Service location.</li>
          <li>Working hours.</li>
          <li>Caregiver availability.</li>
          <li>Required experience and language.</li>
          <li>Nature of the caregiving requirement.</li>
        </ul>
        <p>Eligible replacements will not attract an additional SFF during the active plan validity.</p>
        <p>Replacement timelines may vary depending on the availability of suitable caregivers.</p>

        <h3>9. Flexi-Care Refund Policy</h3>
        <p>For Flexi-Care or on-demand caregiving services, the following conditions will ordinarily apply:</p>
        <h4>9.1 Service Not Provided</h4>
        <p>If TinyToes fails to provide the booked service, the customer will be eligible for a 100% refund of the amount paid for the unprovided service.</p>
        <h4>9.2 Cancellation After Service Commencement</h4>
        <p>If the customer cancels after the service has commenced, a 50% refund of the applicable service fee may be offered, subject to the service already delivered, booking terms, and applicable law.</p>
        <p>Any specific Flexi-Care cancellation conditions will be disclosed before booking.</p>

        <h3>10. Refund Request Procedure</h3>
        <p>Customers must submit refund requests through the official TinyToes support channel.</p>
        <p>Email: <a href="mailto:tinytoes.care@hotmail.com">tinytoes.care@hotmail.com</a></p>
        <p>The request should include:</p>
        <ul>
          <li>Customer's registered name and mobile number.</li>
          <li>Booking or transaction reference.</li>
          <li>Selected service plan.</li>
          <li>Reason for cancellation.</li>
          <li>Relevant supporting details, where applicable.</li>
        </ul>
        <p>TinyToes may request additional information to verify the booking and determine refund eligibility.</p>

        <h3>11. Refund Review and Approval</h3>
        <p>Upon receiving a refund request, TinyToes will review:</p>
        <ul>
          <li>Booking and payment records.</li>
          <li>Caregiver profiles shared.</li>
          <li>Interview and selection status.</li>
          <li>Joining confirmation.</li>
          <li>Total service days completed.</li>
          <li>Previous replacement history.</li>
          <li>Reason for cancellation.</li>
          <li>Applicable contractual and statutory obligations.</li>
        </ul>
        <p>Customers will be informed of the outcome and the approved refund amount.</p>

        <h3>12. Refund Processing Timeline</h3>
        <p>Approved refunds will ordinarily be processed within 7–10 working days of the refund confirmation date.</p>
        <p>Where applicable law requires an earlier refund, the legally required timeline will take precedence.</p>
        <p>Refunds will ordinarily be issued to the original payment method.</p>
        <p>The time required for the amount to reflect in the customer's account may depend on the relevant bank or payment provider.</p>

        <h3>13. Taxes and Payment Adjustments</h3>
        <p>Refunds will be calculated on the eligible SFF amount.</p>
        <p>Any GST reversal, adjustment, or credit note will be handled in accordance with applicable Indian tax laws.</p>
        <p>TinyToes will provide relevant refund and payment documentation where required.</p>

        <h3>14. Exceptional Circumstances</h3>
        <p>TinyToes may review exceptional circumstances on a case-by-case basis.</p>
        <p>These may include:</p>
        <ul>
          <li>Serious caregiver misconduct.</li>
          <li>Material misrepresentation.</li>
          <li>Significant failure to deliver agreed services.</li>
          <li>Safety-related incidents.</li>
          <li>Other circumstances requiring special consideration.</li>
        </ul>
        <p>TinyToes may offer a replacement, refund, or another appropriate resolution depending on the circumstances and applicable law.</p>
        <p>Nothing in this Policy restricts customers from pursuing remedies available under applicable consumer protection legislation.</p>

        <h3>15. Changes to the Refund Policy</h3>
        <p>TinyToes may revise this Refund &amp; Cancellation Policy periodically.</p>
        <p>Updated versions will be published on the official website.</p>
        <p>For existing bookings, the policy communicated at the time of booking will ordinarily continue to apply unless a change is required by law or otherwise validly agreed upon.</p>

        <h3>16. Contact Information</h3>
        <p>For refund requests, cancellations, or related concerns, please contact TinyToes through its official customer support channels.</p>
        <p>Email: <a href="mailto:tinytoes.care@hotmail.com">tinytoes.care@hotmail.com</a></p>
        <p>Website: <a href="{{ url('/') }}">{{ url('/') }}</a></p>
        <p>Phone: <a href="tel:+918750285865">+91 87503 85865</a></p>
      </div>
    </dialog>

    <!-- WhatsApp float -->
    <a
      class="wa-float"
      href="https://wa.me/918750285865?text=Hi%20TinyToes%2C%20I%27m%20interested%20in%20your%20services."
      target="_blank"
      rel="noopener noreferrer"
      aria-label="Chat with TinyToes on WhatsApp"
    >
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true">
        <path d="M20.52 3.48A11.86 11.86 0 0 0 12.08 0C5.5 0 .15 5.35.15 11.93c0 2.1.55 4.15 1.6 5.96L.05 24l6.26-1.64a11.9 11.9 0 0 0 5.77 1.47h.01c6.57 0 11.92-5.35 11.92-11.93 0-3.18-1.24-6.17-3.49-8.42ZM12.09 21.8a9.9 9.9 0 0 1-5.04-1.38l-.36-.21-3.72.98.99-3.63-.23-.37a9.85 9.85 0 0 1-1.51-5.26c0-5.45 4.43-9.88 9.88-9.88 2.64 0 5.12 1.03 6.99 2.9a9.82 9.82 0 0 1 2.89 6.99c0 5.45-4.43 9.88-9.89 9.88Zm5.42-7.4c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.47-.89-.79-1.49-1.76-1.67-2.06-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.49s1.07 2.89 1.22 3.09c.15.2 2.1 3.2 5.08 4.48.71.31 1.26.5 1.69.64.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2.01-1.42.25-.7.25-1.29.17-1.42-.07-.13-.27-.2-.57-.35Z"/>
      </svg>
      <span>Chat with us</span>
    </a>

    <!-- Scripts -->
    <script>
      // Let families preview the care option that fits them.
      var heroCareOptions = {
        livein: { title: "Live-In care, made personal", description: "Steady, round-the-clock help in the comfort of your home.", action: "Explore plans", target: "pricing", plan: "livein" },
        day: { title: "A helping hand through the day", description: "Reliable daytime care that fits your family’s routine.", action: "Explore plans", target: "pricing", plan: "day" },
        japa: { title: "Gentle care for new beginnings", description: "Thoughtful support for new mothers and their newborns.", action: "Explore plans", target: "pricing", plan: "japa" },
        flexi: { title: "Care when you need it", description: "Flexible support for a day or a few days, arranged around you.", action: "Ask about Flexi Care", target: "contact", plan: null }
      };
      var heroCareTitle = document.getElementById("hero-care-title");
      var heroCareDescription = document.getElementById("hero-care-description");
      var heroCareCta = document.getElementById("hero-care-cta");
      var selectedHeroCare = "livein";
      document.querySelectorAll(".hero-care-option").forEach(function (button) {
        button.addEventListener("click", function () {
          var care = heroCareOptions[button.dataset.care];
          if (!care) return;
          selectedHeroCare = button.dataset.care;
          document.querySelectorAll(".hero-care-option").forEach(function (option) {
            var isSelected = option === button;
            option.classList.toggle("active", isSelected);
            option.setAttribute("aria-pressed", String(isSelected));
          });
          heroCareTitle.textContent = care.title;
          heroCareDescription.textContent = care.description;
          heroCareCta.textContent = care.action + " →";
          heroCareCta.href = "#" + care.target;
        });
      });
      heroCareCta.addEventListener("click", function () {
        var care = heroCareOptions[selectedHeroCare];
        if (!care || !care.plan) return;
        var matchingPlanTab = document.querySelector('.plans .tabs [data-tab="' + care.plan + '"]');
        if (matchingPlanTab) matchingPlanTab.click();
      });

      // Pricing tab interactions
      document.querySelectorAll(".plans .tabs .tab").forEach(function (tab) {
        tab.addEventListener("click", function () {
          document.querySelectorAll(".plans .tabs .tab").forEach(function (item) {
            item.classList.remove("active");
          });
          document.querySelectorAll(".plans .panel").forEach(function (panel) {
            panel.classList.remove("active");
          });
          tab.classList.add("active");
          var panel = document.getElementById(tab.dataset.tab);
          if (panel) panel.classList.add("active");
        });
      });

      document.querySelectorAll(".choose").forEach(function (button) {
        button.addEventListener("click", function () {
          var planInput = document.getElementById("plan");
          var serviceInput = document.getElementById("service");
          if (planInput) {
            planInput.value = button.dataset.plan;
            var messageInput = document.getElementById("message");
            if (messageInput) messageInput.value = "I'm interested in " + button.dataset.plan + ". Please share the next steps.";
          }
          if (serviceInput) serviceInput.value = button.dataset.plan.split(" — ")[0];
          var contact = document.getElementById("contact");
          if (contact) contact.scrollIntoView({ behavior: "smooth" });
        });
      });

      // Scope of Work tab interactions
      document.querySelectorAll(".scope [data-scope]").forEach(function (tab) {
        tab.addEventListener("click", function () {
          document.querySelectorAll(".scope [data-scope]").forEach(function (item) {
            item.classList.remove("active");
          });
          document.querySelectorAll(".scope .panel").forEach(function (panel) {
            panel.classList.remove("active");
          });
          tab.classList.add("active");
          var panel = document.getElementById(tab.dataset.scope);
          if (panel) panel.classList.add("active");
        });
      });

      // FAQ accordion
      document.querySelectorAll(".faq-question").forEach(function (button) {
        button.addEventListener("click", function () {
          var item = button.closest(".faq-item");
          if (!item) return;
          var wasOpen = item.classList.contains("open");
          document.querySelectorAll(".faq-item").forEach(function (other) {
            other.classList.remove("open");
            other.querySelector(".faq-question").setAttribute("aria-expanded", "false");
          });
          if (!wasOpen) {
            item.classList.add("open");
            button.setAttribute("aria-expanded", "true");
          }
        });
      });

      document.querySelectorAll("[data-open-policy]").forEach(function (trigger) {
        var policyDialog = document.getElementById(trigger.getAttribute("data-open-policy"));
        if (!policyDialog || typeof policyDialog.showModal !== "function") {
          return;
        }
        trigger.addEventListener("click", function (event) {
          event.preventDefault();
          policyDialog.showModal();
          document.body.classList.add("policy-open");
          policyDialog.querySelector(".policy-modal-body").scrollTop = 0;
        });
        policyDialog.addEventListener("close", function () {
          document.body.classList.remove("policy-open");
        });
        policyDialog.addEventListener("click", function (event) {
          if (event.target === policyDialog || event.target.closest("[data-close-policy]")) {
            policyDialog.close();
          }
        });
      });

      var menuToggle = document.querySelector(".menu-toggle");
      var navigation = document.querySelector(".nav-links");
      if (menuToggle && navigation) {
        menuToggle.addEventListener("click", function () {
          var isOpen = navigation.classList.toggle("active");
          menuToggle.setAttribute("aria-expanded", String(isOpen));
        });
        navigation.querySelectorAll("a").forEach(function (link) {
          link.addEventListener("click", function () {
            navigation.classList.remove("active");
            menuToggle.setAttribute("aria-expanded", "false");
          });
        });
      }

      if ("IntersectionObserver" in window && !window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
        var revealTargets = document.querySelectorAll([
          ".services .service-feature", ".services .service-row", ".services .elderly-teaser", ".plans .cost-explainer", ".plans .tabs", ".plans .panel.active",
          ".plans .calc-example", ".plans .flexi", ".scope .tabs", ".scope .panel.active",
          ".scope .scope-note", ".why-visual", ".why-copy", ".why-feature",
          ".trust-stat", ".contact .cinfo", ".contact #contact-form", ".process-card", ".process-step",
          ".brighter-banner", ".faq-heading", ".faq-item", ".final-cta-card"
        ].join(", "));

        document.documentElement.classList.add("motion-ready");
        var revealObserver = new IntersectionObserver(function (entries, observer) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              entry.target.classList.add("is-visible");
              observer.unobserve(entry.target);
            }
          });
        }, { threshold: 0.12, rootMargin: "0px 0px -36px 0px" });

        revealTargets.forEach(function (element, index) {
          element.classList.add("reveal-on-scroll");
          element.style.setProperty("--reveal-delay", (index % 4) * 75 + "ms");
          revealObserver.observe(element);
        });
      }
    </script>
    @if (session('contact-success') || $errors->any())
      <script>
        document.getElementById("contact").scrollIntoView();
      </script>
    @endif
  </body>
</html>
