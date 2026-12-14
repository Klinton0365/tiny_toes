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
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&family=Nunito:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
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
      .hero-map {
        position: absolute;
        inset: 0;
        z-index: 0;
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
      .map-stage {
        position: relative;
        z-index: 5;
        height: 520px;
        pointer-events: none;
      }
      .nanny-card,
      .nanny-cluster,
      .nearby-card { pointer-events: auto; }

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

      /* MAP HERO */
      .hero {
        position: relative;
        min-height: 520px;
        padding: 0;
        overflow: hidden;
        background: #fffaf5;
      }
      .hero-map {
        position: absolute;
        inset: 0;
        z-index: 0;
      }
      .hero-map::after {
        content: "";
        position: absolute;
        inset: 0;
        z-index: 400;
        pointer-events: none;
        background:
          linear-gradient(90deg, rgba(255,250,245,.98) 0%, rgba(255,250,245,.82) 25%, rgba(255,250,245,.12) 48%, rgba(255,250,245,0) 68%),
          linear-gradient(0deg, rgba(255,250,245,.18), rgba(255,250,245,0) 35%);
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

      .map-stage { height: 520px; position: relative; pointer-events: none; }
      .leaflet-container {
        background: #eef0ef;
        font-family: "Nunito", sans-serif;
      }
      .leaflet-tile-pane {
        filter: grayscale(100%) sepia(8%) saturate(70%) brightness(1.04);
        opacity: .82;
      }
      .leaflet-control-attribution { display: none; }
      .leaflet-control-zoom {
        border: 0 !important;
        box-shadow: none !important;
        position: absolute;
        right: 28px;
        bottom: 90px;
        left: auto !important;
        top: auto !important;
      }
      .leaflet-control-zoom a {
        width: 44px !important;
        height: 44px !important;
        line-height: 42px !important;
        border: 1px solid #eee !important;
        border-radius: 50% !important;
        color: #43536d !important;
        font-size: 22px !important;
        margin: 0 0 8px;
        box-shadow: 0 5px 16px rgba(31,48,73,.12);
      }
      .leaflet-control-zoom a:last-child { margin-bottom: 0; }
      .nanny-marker {
        width: 64px !important;
        height: 64px !important;
        border: 5px solid #fff;
        border-radius: 50%;
        background: #f1bfd1;
        box-shadow: 0 8px 22px rgba(48,55,95,.22);
        overflow: hidden;
        cursor: pointer;
        transition: transform .2s, box-shadow .2s;
      }
      .nanny-marker:hover, .nanny-marker.active {
        transform: scale(1.12);
        box-shadow: 0 10px 26px rgba(88,40,136,.28);
      }
      .nanny-marker img { width: 100%; height: 100%; object-fit: cover; }

      .nanny-card {
        position: absolute;
        z-index: 500;
        right: 24%;
        top: 18%;
        width: 225px;
        background: rgba(255,255,255,.97);
        border: 1px solid rgba(88,40,136,.08);
        border-radius: 24px;
        padding: 12px;
        box-shadow: 0 18px 45px rgba(51,61,89,.18);
        pointer-events: auto;
        transition: opacity .2s, transform .2s;
      }
      .nanny-card.hidden { opacity: 0; transform: translateY(8px); pointer-events: none; }
      .nanny-photo {
        width: 100%;
        height: 145px;
        border-radius: 18px;
        object-fit: cover;
        background: #edc9d8;
      }
      .nanny-card-head { display: flex; justify-content: space-between; align-items: center; padding: 10px 4px 4px; }
      .nanny-card h3 { font-size: 1.08rem; margin: 0; }
      .nanny-card .age { color: #f85880; font-size: .83rem; }
      .heart-btn { width: 32px; height: 32px; border: 1px solid #f2cfda; border-radius: 50%; background: #fff; color: #d95b7d; cursor: pointer; }
      .heart-btn.liked { background: #f85880; color: #fff; }
      .nanny-meta { list-style: none; padding: 5px 4px 8px; margin: 0; }
      .nanny-meta li { display: flex; align-items: center; gap: 7px; font-size: .78rem; color: #667078; margin: 5px 0; }
      .nanny-meta li b { color: #b64a67; }
      .nanny-card .profile-btn {
        display: block;
        width: 100%;
        border: 0;
        border-radius: 999px;
        padding: 10px;
        background: #19295e;
        color: #fff;
        font-weight: 700;
        text-align: center;
        cursor: pointer;
      }
      .nanny-cluster {
        position: absolute;
        z-index: 499;
        right: 5%;
        top: 37%;
        display: flex;
        align-items: flex-end;
        gap: 12px;
        pointer-events: auto;
      }
      .mini-nanny {
        width: 86px;
        background: #fff;
        border: 1px solid rgba(88,40,136,.08);
        border-radius: 18px;
        padding: 8px;
        box-shadow: 0 12px 28px rgba(51,61,89,.14);
        cursor: pointer;
        transition: transform .2s;
      }
      .mini-nanny:hover { transform: translateY(-5px); }
      .mini-nanny img { width: 100%; height: 84px; border-radius: 12px; object-fit: cover; background: #e8dbea; }
      .mini-nanny strong { display: block; font-size: .73rem; color: #30364c; margin-top: 6px; line-height: 1.25; }
      .mini-nanny small { color: #67906f; font-size: .67rem; }

      .nearby-card {
        position: absolute;
        z-index: 501;
        left: 3%;
        bottom: 45px;
        width: 330px;
        background: rgba(255,255,255,.96);
        border: 1px solid rgba(88,40,136,.08);
        border-radius: 20px;
        padding: 16px 18px;
        box-shadow: 0 12px 28px rgba(51,61,89,.13);
        pointer-events: auto;
      }
      .nearby-card .online { color: #1a9b62; font-weight: 800; font-size: .82rem; }
      .nearby-card .online::before { content: ""; display: inline-block; width: 8px; height: 8px; margin-right: 8px; border-radius: 50%; background: #32b67a; }
      .nearby-card p { font-size: .75rem; color: #8190a0; margin: 5px 0 10px; }
      .nearby-bottom { display: flex; align-items: center; justify-content: space-between; }
      .avatar-stack { display: flex; align-items: center; }
      .avatar-stack img, .avatar-stack span { width: 38px; height: 38px; border: 3px solid #fff; border-radius: 50%; margin-left: -7px; object-fit: cover; }
      .avatar-stack img:first-child { margin-left: 0; }
      .avatar-stack span { display: grid; place-items: center; background: #ede7f3; color: #582888; font-weight: 800; font-size: .68rem; }
      .nearby-link { border: 0; background: none; color: #19295e; font-weight: 800; cursor: pointer; }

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
        .map-stage { position: absolute; right: 0; bottom: 0; width: 58%; height: 390px; }
        .nanny-card { right: 4%; top: 8%; }
        .nanny-cluster { display: none; }
        .services .container, .plans .container, .scope .container,
        .why .container, .contact .container, .faq-section .container,
        .process-section .container, .founder .container, .testimonials .trust-content,
        .final-cta .container, footer .container { width: 90%; }
        .pgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .sgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .scard, .scard:nth-child(4), .scard:nth-child(5) { grid-column: span 1; }
        .scope-grid, .compare, .contact-grid { grid-template-columns: 1fr; }
        .founder-grid { grid-template-columns: 300px 1fr; gap: 28px; }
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
        .map-stage { width: 100%; height: 390px; }
        .nanny-card { width: 190px; right: 10px; top: 10px; }
        .nanny-photo { height: 112px; }
        .nearby-card { left: 10px; right: 10px; bottom: 12px; width: auto; }
        .leaflet-control-zoom { right: 10px !important; bottom: 170px !important; }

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
        .founder-grid, .faq-grid { grid-template-columns: 1fr; }
        .scope .slist { padding: 20px 16px; }
        .scope-grid { gap: 16px; }
        .scope-note { grid-template-columns: 34px 1fr; }
        .founder-grid { gap: 24px; }
        .founder-img { width: min(320px, 90%); min-height: 390px; margin: 0 auto; }
        .founder-img img { height: 390px; }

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
        .nanny-card { width: 176px; }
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

      .founder { background: linear-gradient(135deg, #fff 0%, #f8f4fb 100%); }
      .founder .founder-grid { align-items: center; gap: clamp(36px, 7vw, 88px); }
      .founder .founder-img {
        position: relative;
        overflow: hidden;
        min-height: 440px;
        border: 8px solid #fff;
        border-radius: 170px 170px 28px 28px;
        background: #eee5f2;
        box-shadow: var(--shadow-lg);
      }
      .founder .founder-img img { width: 100%; height: 440px; object-fit: cover; }
      .founder .founder-grid > div:last-child { max-width: 620px; }
      .founder h2 { margin-bottom: 8px; font-size: clamp(2rem, 4vw, 2.65rem); letter-spacing: -.04em; }
      .founder .lead { margin-bottom: 20px; color: #b64a67; font-size: 1.08rem; font-weight: 700; }
      .founder .founder-grid > div:last-child > p:not(.lead) { margin-bottom: 14px; line-height: 1.8; }
      .founder .sig { margin-top: 24px; padding-left: 16px; border-left: 3px solid var(--peach); }
      .founder .sig span { font-family: "Quicksand", sans-serif; font-size: 1.15rem; font-weight: 700; color: var(--teal-dark); }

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
        .founder .founder-grid { grid-template-columns: minmax(220px, 300px) 1fr; gap: 30px; }
        .contact-grid { grid-template-columns: minmax(0, 1fr) minmax(0, 1.4fr); }
      }
      @media (max-width: 700px) {
        .scope, .why, .founder, .contact { padding: 56px 0; }
        .scope .panel { padding: 18px 14px; }
        .scope .tabs { width: 100%; justify-content: flex-start; overflow-x: auto; }
        .scope .tab { flex: 0 0 auto; }
        .scope .slist { padding: 20px 16px; }
        .why .ccol { padding: 22px 18px; }
        .founder .founder-grid { grid-template-columns: 1fr; gap: 28px; }
        .founder .founder-img { width: min(320px, 90%); min-height: 360px; margin: 0 auto; }
        .founder .founder-img img { height: 360px; }
        .testimonials { min-height: 290px; }
        .testimonials .trust-band { min-height: 290px; padding: 34px 5%; }
        .trust-content .section-title { font-size: 1.55rem !important; margin-bottom: 20px; }
        .testimonials .trust-grid { width: 100%; grid-template-columns: repeat(2, minmax(0, 1fr)); row-gap: 14px; }
        .trust-number { font-size: 1.55rem; }
        .contact .contact-grid { grid-template-columns: 1fr; }
        .contact .cinfo, .contact #contact-form { padding: 22px 18px; }
        .contact #contact-form .btn { width: 100%; }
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
          onclick="
            document.querySelector('.nav-links').classList.toggle('active')
          "
          aria-label="Menu"
        >
          ☰
        </button>
        <nav class="nav-links">
          <a href="#services">Services</a>
          <a href="#pricing">Plans &amp; Pricing</a>
          <a href="#scope">Scope</a>
          <a href="#why">Why TinyToes</a>
          <a href="#founder">Our Story</a>
          <a href="#contact">Book Now</a>
        </nav>
      </div>
    </header>

    <!-- HERO -->
    <section class="hero">
      <div id="nanny-map" class="hero-map" aria-label="Map of available nannies in Bengaluru"></div>
      <div class="container hero-grid">
        <div class="hero-copy">
          <div class="tagline">Always by your side</div>
          <h1>Trusted <span>nannies</span><br />near you in Bengaluru</h1>
          <p>
            Find trusted, verified nannies near you in Bengaluru for live-in,
            day and Japa care, and a safer, happier tomorrow.
          </p>
          <div class="hero-cta">
            <a href="#contact" class="btn">Book Now</a>
            <a
              href="https://wa.me/919876543210?text=Hi%20TinyToes%2C%20I%27m%20looking%20for%20a%20nanny."
              class="btn btn-wa"
              target="_blank"
              rel="noopener"
              >Chat on WhatsApp</a
            >
          </div>
          <div class="badges">
            <div class="badge">Aadhaar Verified</div>
            <div class="badge">Police Checked</div>
            <div class="badge">First-Aid Trained</div>
          </div>
        </div>

        <div class="map-stage">
          <article class="nanny-card" id="nanny-card">
            <img class="nanny-photo" id="nanny-photo" src="https://i.pravatar.cc/500?img=47" alt="Uma GP" />
            <div class="nanny-card-head">
              <div><h3 id="nanny-name">Uma GP</h3><span class="age" id="nanny-age">Nanny · 27 yrs</span></div>
              <button class="heart-btn" id="heart-btn" aria-label="Save nanny">♡</button>
            </div>
            <ul class="nanny-meta">
              <li><b>♥</b> <span id="nanny-training">HeyNanny-trained</span></li>
              <li><b>✓</b> Background verified</li>
              <li><b>✦</b> New on TinyToes</li>
              <li>▣ <span id="nanny-experience">4 years experience</span></li>
              <li>◷ 8–10 hours</li>
              <li>⌖ <span id="nanny-distance">0.7 km away</span></li>
            </ul>
            <button class="profile-btn" id="profile-btn">View Profile &nbsp;→</button>
          </article>

          <div class="nanny-cluster" aria-label="More nannies nearby">
            <article class="mini-nanny" data-nanny="akka">
              <img src="https://i.pravatar.cc/300?img=32" alt="Akka Mahadevi" />
              <strong>Akka Mahadevi B.</strong>
              <small>✓ Available</small>
            </article>
            <article class="mini-nanny" data-nanny="paravva">
              <img src="https://i.pravatar.cc/300?img=44" alt="Paravva" />
              <strong>Paravva</strong>
              <small>✓ 1.4 km</small>
            </article>
          </div>

          <aside class="nearby-card">
            <div class="online">15 nannies around you</div>
            <p>Trusted, verified and available near your location.</p>
            <div class="nearby-bottom">
              <div class="avatar-stack">
                <img src="https://i.pravatar.cc/100?img=47" alt="" />
                <img src="https://i.pravatar.cc/100?img=32" alt="" />
                <img src="https://i.pravatar.cc/100?img=44" alt="" />
                <span>+12</span>
              </div>
              <button class="nearby-link" id="show-nannies">View Nannies →</button>
            </div>
          </aside>
        </div>
      </div>
    </section>

    <!-- SERVICES -->
    <section id="services" class="services">
      <div class="container">
        <h2 class="section-title">Our Services</h2>
        <p class="section-sub">
          Right care. Right people. Right support. For every stage of life.
        </p>

        <div class="sgrid">
          <div class="scard">
            <div class="sfig">
              <img
                src="https://images.unsplash.com/photo-1544717305-2782549b5136?auto=format&fit=crop&w=900&q=85"
                alt="Indian family with a baby at home"
                loading="lazy"
              />
            </div>
            <div class="sbody">
              <h3>Live-In Nanny</h3>
              <p>Round-the-clock care, living with your family.</p>
              <div class="sfee">
                <div class="row">
                  <span class="label">TinyToes fee from</span
                  ><strong>₹15,999 + GST</strong>
                </div>
                <div class="row">
                  <span class="label">Nanny salary from</span
                  ><strong>₹26,000/mo</strong>
                </div>
              </div>
              <a href="#pricing" class="btn btn-outline">View Plans</a>
            </div>
          </div>

          <div class="scard">
            <div class="sfig">
              <img
                src="https://images.unsplash.com/photo-1576765608866-5b51046431be?auto=format&fit=crop&w=900&q=85"
                alt="Indian woman caring for a small child in Pune"
                loading="lazy"
              />
            </div>
            <div class="sbody">
              <h3>Day Nanny</h3>
              <p>Reliable daytime care for your little one.</p>
              <div class="sfee">
                <div class="row">
                  <span class="label">TinyToes fee from</span
                  ><strong>₹7,999 + GST</strong>
                </div>
                <div class="row">
                  <span class="label">Nanny salary from</span
                  ><strong>₹15,000/mo</strong>
                </div>
              </div>
              <a href="#pricing" class="btn btn-outline">View Plans</a>
            </div>
          </div>

          <div class="scard">
            <div class="sfig">
              <img
                src="https://images.unsplash.com/photo-1494386346843-e1228450714e?auto=format&fit=crop&w=900&q=85"
                alt="Indian newborn baby sleeping peacefully"
                loading="lazy"
              />
            </div>
            <div class="sbody">
              <h3>Japa Care</h3>
              <p>Specialised care for new mothers and newborns.</p>
              <div class="sfee">
                <div class="row">
                  <span class="label">TinyToes fee from</span
                  ><strong>₹16,999 + GST</strong>
                </div>
                <div class="row">
                  <span class="label">Nanny salary</span
                  ><strong>₹37,000/mo</strong>
                </div>
              </div>
              <a href="#pricing" class="btn btn-outline">View Plans</a>
            </div>
          </div>

          <div class="scard">
            <div class="sfig">
              <img
                src="https://images.unsplash.com/photo-1544776193-352d25ca82cd?auto=format&fit=crop&w=900&q=85"
                alt="Indian mother and child spending time together"
                loading="lazy"
              />
            </div>
            <div class="sbody">
              <h3>Flexi Care</h3>
              <p>Flexible childcare, whenever you need it.</p>
              <div class="sfee">
                <div class="row">
                  <span class="label">Starting from</span
                  ><strong>₹2,000 + GST</strong>
                </div>
                <div class="row">
                  <span class="label">Billed per</span><strong>Day</strong>
                </div>
              </div>
              <a href="#contact" class="btn btn-outline">Book a Day</a>
            </div>
          </div>

          <div class="scard soon">
            <div class="sfig">
              <span class="soon-badge">Coming Soon</span>
              <img
                src="https://images.unsplash.com/photo-1581579185169-cf2c487c8a1d?auto=format&fit=crop&w=900&q=85"
                alt="Elderly care"
                loading="lazy"
              />
            </div>
            <div class="sbody">
              <h3>Elderly Care</h3>
              <p>Compassionate care for your loved ones.</p>
              <div style="margin-top: 16px">
                <span
                  style="
                    display: inline-block;
                    background: #e8e8e8;
                    color: #888;
                    font-size: 0.72rem;
                    font-weight: 700;
                    padding: 4px 12px;
                    border-radius: 50px;
                  "
                  >Coming Soon</span
                >
              </div>
            </div>
          </div>
        </div>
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
              <div class="pname">Family</div>
              <div class="pvalid">Valid 6 months</div>
              <div class="pprice">₹15,999</div>
              <div class="pgst">+ 18% GST · one-time TinyToes fee</div>
              <p class="pdesc">Consistent care for your baby's development.</p>
              <div class="psal">
                + Nanny salary from <strong>₹26,000/month</strong>, paid
                directly to her
              </div>
              <button
                class="btn choose"
                data-plan="Live-In Nanny — Family (6 months)"
              >
                Choose Family
              </button>
            </div>

            <div class="pcard featured">
              <div class="pname">Forever</div>
              <div class="pvalid">Valid 12 months</div>
              <div class="pprice">₹29,999</div>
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
                data-plan="Live-In Nanny — Forever (12 months)"
              >
                Choose Forever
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
              <div class="pname">Hello</div>
              <div class="pvalid">Valid 1 month</div>
              <div class="pprice">₹7,999</div>
              <div class="pgst">+ 18% GST · one-time TinyToes fee</div>
              <p class="pdesc">A great way to get started with trusted care.</p>
              <div class="psal">
                + Nanny salary from <strong>₹15,000/month</strong>, paid
                directly to her
              </div>
              <button
                class="btn choose"
                data-plan="Day Nanny — Hello (1 month)"
              >
                Choose Hello
              </button>
            </div>

            <div class="pcard">
              <div class="pname">Together</div>
              <div class="pvalid">Valid 3 months</div>
              <div class="pprice">₹9,999</div>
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
                data-plan="Day Nanny — Together (3 months)"
              >
                Choose Together
              </button>
            </div>

            <div class="pcard">
              <div class="pname">Family</div>
              <div class="pvalid">Valid 6 months</div>
              <div class="pprice">₹15,999</div>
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
                data-plan="Day Nanny — Family (6 months)"
              >
                Choose Family
              </button>
            </div>

            <div class="pcard featured">
              <div class="pname">Forever</div>
              <div class="pvalid">Valid 12 months</div>
              <div class="pprice">₹29,999</div>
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
                data-plan="Day Nanny — Forever (12 months)"
              >
                Choose Forever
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
              <div class="pprice">₹16,999</div>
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
              <div class="pname">Complete</div>
              <div class="pvalid">Valid 6 months</div>
              <div class="pprice">₹24,999</div>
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
                data-plan="Japa Care — Complete (6 months)"
              >
                Choose Complete
              </button>
            </div>
          </div>
        </div>

        <!-- Worked example -->
        <div class="calc-example">
          <strong>Example — Day Nanny · Family plan (6 months):</strong>
          <div class="lines">
            ₹15,999 TinyToes fee + ₹2,880 (18% GST) + ₹90,000 nanny salary
            (₹15,000 × 6 months)
          </div>
                   <span class="total">Total: ₹1,08,879</span>
        </div>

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
                ₹2,000 – ₹3,500 depending on requirement · confirmed before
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
                href="https://wa.me/919876543210?text=Hi%20TinyToes%2C%20which%20plan%20suits%20my%20family%3F"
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
      <div class="container">
        <h2 class="section-title">Why TinyToes?</h2>
        <p class="section-sub">
          The trusted choice for nanny care in India.
        </p>

        <div class="compare">
          <div class="ccol cprob">
            <h3>Traditional Care</h3>
            <div class="citem">
              <div class="mark">1</div>
              <div>
                <h4>Unverified caregivers</h4>
                <p>Anyone can apply, no thorough checks.</p>
              </div>
            </div>
            <div class="citem">
              <div class="mark">2</div>
              <div>
                <h4>Hidden fees</h4>
                <p>Prices can increase unexpectedly.</p>
              </div>
            </div>
            <div class="citem">
              <div class="mark">3</div>
              <div>
                <h4>Inflexible contracts</h4>
                <p>Long-term commitments with no trial period.</p>
              </div>
            </div>
            <div class="citem">
              <div class="mark">4</div>
              <div>
                <h4>Limited support</h4>
                <p>Help is not always available when you need it.</p>
              </div>
            </div>
          </div>

          <div class="ccol csol">
            <h3>With TinyToes</h3>
            <div class="citem">
              <div class="mark">✔</div>
              <div>
                <h4>Thoroughly vetted nannies</h4>
                <p>Aadhaar-verified, police-checked, trained in childcare.</p>
              </div>
            </div>
            <div class="citem">
              <div class="mark">✔</div>
              <div>
                <h4>Transparent pricing</h4>
                <p>Clear, upfront about fees. No hidden charges.</p>
              </div>
            </div>
            <div class="citem">
              <div class="mark">✔</div>
              <div>
                <h4>Flexible plans</h4>
                <p>Choose from various plans. Change or cancel anytime.</p>
              </div>
            </div>
            <div class="citem">
              <div class="mark">✔</div>
              <div>
                <h4>24/7 support</h4>
                <p>We're here for you, day or night.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- FOUNDER -->
    <section id="founder" class="founder">
      <div class="container founder-grid">
        <div class="founder-img">
          <img
            src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=900&q=85"
            alt="Priya Sharma, Founder of TinyToes"
            loading="lazy"
          />
        </div>
        <div>
          <h2>Meet Our Founder</h2>
          <p class="lead">
            Committed to bringing you the best in nanny care.
          </p>
          <p>
            With a background in early childhood education and years of
            experience as a caregiver, I founded TinyToes to provide trusted,
            high-quality nanny services to families in India. We understand that
            choosing a nanny is a big decision, and we're here to support you
            every step of the way.
          </p>
          <p>
            At TinyToes, we believe in a personal touch. That's why we get to
            know each family and nanny personally, ensuring a perfect match for
            your unique needs.
          </p>
          <div class="sig">
            <span>— Priya Sharma</span>
            <div>Founder, TinyToes</div>
          </div>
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
              <div>+91 98765 43210</div>
            </div>
            <div class="item">
              <div class="ic">
                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg>
              </div>
              <div>hello@tinytoes.in</div>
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
          <a href="https://wa.me/919876543210?text=Hi%20TinyToes%2C%20I%20have%20a%20question." class="btn btn-wa" target="_blank" rel="noopener">Chat on WhatsApp</a>
        </aside>

        <div class="faq-list">
          <article class="faq-item open">
            <button class="faq-question" type="button"><span class="faq-dot"></span><span>What plans do you offer?</span><span class="faq-toggle">⌄</span></button>
            <div class="faq-answer"><p>We offer Live-In, Day Nanny and Japa Care plans, along with short-duration Flexi Care options.</p></div>
          </article>
          <article class="faq-item">
            <button class="faq-question" type="button"><span class="faq-dot"></span><span>Are prices inclusive of GST?</span><span class="faq-toggle">⌄</span></button>
            <div class="faq-answer"><p>Our listed service fees are before 18% GST. The GST amount is clearly shown before checkout.</p></div>
          </article>
          <article class="faq-item">
            <button class="faq-question" type="button"><span class="faq-dot"></span><span>How are caregivers verified?</span><span class="faq-toggle">⌄</span></button>
            <div class="faq-answer"><p>Caregivers go through identity, Aadhaar, background and police verification, plus interviews and reference checks.</p></div>
          </article>
          <article class="faq-item">
            <button class="faq-question" type="button"><span class="faq-dot"></span><span>Can I meet the caregiver before she joins?</span><span class="faq-toggle">⌄</span></button>
            <div class="faq-answer"><p>Yes. You can meet shortlisted caregivers through a secure video interview before making your choice.</p></div>
          </article>
          <article class="faq-item">
            <button class="faq-question" type="button"><span class="faq-dot"></span><span>What if a caregiver leaves or isn't the right fit?</span><span class="faq-toggle">⌄</span></button>
            <div class="faq-answer"><p>Our support team can help with a suitable replacement according to the plan's replacement policy.</p></div>
          </article>
          <article class="faq-item">
            <button class="faq-question" type="button"><span class="faq-dot"></span><span>What is Flexi Care?</span><span class="faq-toggle">⌄</span></button>
            <div class="faq-answer"><p>Flexi Care provides short-duration care for families who need a verified caregiver for a day or a few days.</p></div>
          </article>
          <article class="faq-item">
            <button class="faq-question" type="button"><span class="faq-dot"></span><span>Is elderly care available?</span><span class="faq-toggle">⌄</span></button>
            <div class="faq-answer"><p>Elderly Care is coming soon. Please contact us to register your interest and receive updates.</p></div>
          </article>
          <article class="faq-item">
            <button class="faq-question" type="button"><span class="faq-dot"></span><span>Which cities do you serve?</span><span class="faq-toggle">⌄</span></button>
            <div class="faq-answer"><p>We currently focus on Bengaluru and are expanding services to more Indian cities.</p></div>
          </article>
          <article class="faq-item">
            <button class="faq-question" type="button"><span class="faq-dot"></span><span>How does payment work?</span><span class="faq-toggle">⌄</span></button>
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
            <a href="https://wa.me/919876543210?text=Hi%20TinyToes%2C%20I%27m%20looking%20for%20a%20nanny." class="btn btn-wa" target="_blank" rel="noopener">Chat on WhatsApp</a>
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
          <a href="#founder">Our Story</a>
          <a href="#contact">Book Now</a>
        </div>

        <div>
          <h4>Contact Us</h4>
          <div class="item">
            <div class="ic">
              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7.2 3.5 10 8.2 8.3 10c1 2.1 2.7 3.8 4.8 4.8l1.8-1.7 4.7 2.8-.7 3.2c-.2.9-1 1.5-1.9 1.4C9.9 19.7 4.3 14.1 3.5 7c-.1-.9.5-1.7 1.4-1.9l2.3-.6Z"/></svg>
            </div>
            <div>+91 98765 43210</div>
          </div>
          <div class="item">
            <div class="ic">
              <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg>
            </div>
            <div>hello@tinytoes.in</div>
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
          <a href="#">Terms of Service</a>
          <a href="#">Privacy Policy</a>
          <a href="#">Refund Policy</a>
        </div>
      </div>
    </footer>

    <!-- WhatsApp float -->
    <a
      class="wa-float"
      href="https://wa.me/919876543210?text=Hi%20TinyToes%2C%20I%27m%20interested%20in%20your%20services."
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
      // Initialize the TinyToes nanny map
      if (window.L) {
        var nannyMap = L.map("nanny-map", {
          center: [12.9719, 77.5946],
          zoom: 14,
          zoomControl: false,
          scrollWheelZoom: false,
          dragging: true
        });

        L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
          maxZoom: 19,
          attribution: false
        }).addTo(nannyMap);

        L.control.zoom({ position: "bottomright" }).addTo(nannyMap);

        var nannyLocations = {
          uma: {
            name: "Uma GP",
            age: "27 yrs",
            photo: "https://i.pravatar.cc/500?img=47",
            training: "HeyNanny-trained",
            experience: "4 years experience",
            distance: "0.7 km away",
            lat: 12.9739,
            lng: 77.5947
          },
          akka: {
            name: "Akka Mahadevi B.",
            age: "31 yrs",
            photo: "https://i.pravatar.cc/300?img=32",
            training: "TinyToes verified",
            experience: "6 years experience",
            distance: "1.2 km away",
            lat: 12.9687,
            lng: 77.6015
          },
          paravva: {
            name: "Paravva",
            age: "29 yrs",
            photo: "https://i.pravatar.cc/300?img=44",
            training: "Japa care trained",
            experience: "5 years experience",
            distance: "1.4 km away",
            lat: 12.9758,
            lng: 77.6071
          }
        };

        var activeMarker = null;

        function nannyIcon(photo, active) {
          return L.divIcon({
            className: "nanny-marker" + (active ? " active" : ""),
            html: '<img src="' + photo + '" alt="Nanny" />',
            iconSize: [64, 64],
            iconAnchor: [32, 32]
          });
        }

        function showNanny(key) {
          var nanny = nannyLocations[key];
          if (!nanny) return;

          document.getElementById("nanny-card").classList.remove("hidden");
          document.getElementById("nanny-name").textContent = nanny.name;
          document.getElementById("nanny-age").textContent = "Nanny · " + nanny.age;
          document.getElementById("nanny-photo").src = nanny.photo;
          document.getElementById("nanny-photo").alt = nanny.name;
          document.getElementById("nanny-training").textContent = nanny.training;
          document.getElementById("nanny-experience").textContent = nanny.experience;
          document.getElementById("nanny-distance").textContent = nanny.distance;

          nannyMap.flyTo([nanny.lat, nanny.lng], 15, { duration: 0.8 });
        }

        Object.keys(nannyLocations).forEach(function (key) {
          var nanny = nannyLocations[key];
          var marker = L.marker([nanny.lat, nanny.lng], {
            icon: nannyIcon(nanny.photo, key === "uma")
          }).addTo(nannyMap);

          marker.key = key;
          marker.on("click", function () {
            if (activeMarker) {
              activeMarker.setIcon(nannyIcon(nannyLocations[activeMarker.key].photo, false));
            }
            marker.setIcon(nannyIcon(nanny.photo, true));
            activeMarker = marker;
            showNanny(key);
          });

          if (key === "uma") activeMarker = marker;
        });

        document.querySelectorAll(".mini-nanny").forEach(function (card) {
          card.addEventListener("click", function () {
            showNanny(card.dataset.nanny);
          });
        });

        document.getElementById("show-nannies").addEventListener("click", function () {
          nannyMap.flyTo([12.9725, 77.598], 15, { duration: 0.8 });
          document.getElementById("nanny-card").classList.remove("hidden");
        });

        document.getElementById("heart-btn").addEventListener("click", function () {
          this.classList.toggle("liked");
          this.textContent = this.classList.contains("liked") ? "♥" : "♡";
        });

        document.getElementById("profile-btn").addEventListener("click", function () {
          document.getElementById("contact").scrollIntoView({ behavior: "smooth" });
        });

        nannyMap.on("click", function () {
          document.getElementById("nanny-card").classList.add("hidden");
        });

        window.addEventListener("resize", function () {
          nannyMap.invalidateSize();
        });

        setTimeout(function () { nannyMap.invalidateSize(); }, 100);
      }

      // Pricing tab interactions
      document.querySelectorAll(".tabs .tab").forEach(function (tab) {
        tab.addEventListener("click", function () {
          document.querySelectorAll(".tabs .tab").forEach(function (item) {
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
          });
          if (!wasOpen) item.classList.add("open");
        });
      });
    </script>
    @if (session('contact-success') || $errors->any())
      <script>
        document.getElementById("contact").scrollIntoView();
      </script>
    @endif
  </body>
</html>
