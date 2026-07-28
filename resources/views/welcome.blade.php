<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="AMEGA Travel Agency - Your trusted partner for unforgettable vacations, guided tours, flights, and holiday packages.">
    <title>AMEGA - Explore the World</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <style>@import "tailwindcss";</style>
    @endif
    <style>
        html { scroll-behavior: smooth; }
        body { font-family: 'Poppins', sans-serif; overflow-x: hidden; margin: 0; }
        :root { --navy: #0B3D91; --yellow: #FFC72C; --navy-dark: #082a66; --navy-light: #1a56d6; }
        *, *::before, *::after { box-sizing: border-box; }
        .container-center { max-width: 1280px; margin-left: auto; margin-right: auto; padding-left: 1rem; padding-right: 1rem; }
        @media (min-width: 640px) { .container-center { padding-left: 1.5rem; padding-right: 1.5rem; } }
        @media (min-width: 1024px) { .container-center { padding-left: 2rem; padding-right: 2rem; } }

        .hero-section {
            position: relative; min-height: 100vh; display: flex;
            align-items: center; justify-content: center; overflow: hidden;
        }
        .hero-bg {
            position: absolute; inset: 0;
            background: url('https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=1920&q=80') center/cover no-repeat;
            transform: scale(1.1); animation: heroZoom 20s ease-in-out infinite alternate;
        }
        @keyframes heroZoom { 0% { transform: scale(1.1); } 100% { transform: scale(1.2); } }
        .hero-overlay {
            position: absolute; inset: 0;
            background: linear-gradient(135deg, rgba(11,61,145,0.85) 0%, rgba(11,61,145,0.4) 50%, rgba(0,0,0,0.3) 100%);
        }

        .navbar {
            position: fixed; top: 0; left: 0; right: 0; z-index: 1000;
            padding: 1rem 0; transition: all 0.3s ease;
        }
        .navbar.scrolled { background: rgba(255,255,255,0.98); box-shadow: 0 2px 20px rgba(0,0,0,0.1); padding: 0.5rem 0; }
        .navbar.scrolled .nav-link { color: #333; }
        .navbar.scrolled .nav-link:hover { color: var(--navy); }
        .navbar.scrolled .logo-text { color: var(--navy); }
        .navbar.scrolled .logo-accent { color: var(--yellow); }
        .navbar.scrolled .nav-cta { background: var(--navy); color: white; }

        .nav-link { color: rgba(255,255,255,0.9); font-weight: 500; font-size: 0.9rem; transition: color 0.3s; position: relative; }
        .nav-link::after {
            content: ''; position: absolute; bottom: -4px; left: 0; width: 0; height: 2px;
            background: var(--yellow); transition: width 0.3s;
        }
        .nav-link:hover::after { width: 100%; }
        .nav-link:hover { color: var(--yellow); }
        .logo-text { color: white; font-weight: 700; font-size: 1.2rem; }
        .nav-cta { background: var(--yellow); color: var(--navy); padding: 0.6rem 1.5rem; border-radius: 50px; font-weight: 600; font-size: 0.85rem; transition: all 0.3s; }
        .nav-cta:hover { background: #e6b300; transform: translateY(-2px); box-shadow: 0 4px 15px rgba(255,199,44,0.4); }

        .search-box {
            background: white; border-radius: 20px; padding: 1.5rem;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 900px; width: 90%; margin: -3rem auto 0; position: relative; z-index: 10;
        }
        .search-input {
            width: 100%; padding: 0.75rem 1rem 0.75rem 2.5rem;
            border: 1.5px solid #e5e7eb; border-radius: 12px; font-size: 0.9rem;
            transition: all 0.3s; background: #f9fafb;
        }
        .search-input:focus { outline: none; border-color: var(--navy); box-shadow: 0 0 0 3px rgba(11,61,145,0.1); background: white; }
        .search-icon { position: absolute; left: 0.85rem; top: 50%; transform: translateY(-50%); color: #9ca3af; font-size: 0.9rem; }
        .search-btn { background: var(--navy); color: white; padding: 0.75rem 2rem; border-radius: 12px; font-weight: 600; border: none; cursor: pointer; transition: all 0.3s; width: 100%; font-size: 0.95rem; }
        .search-btn:hover { background: var(--navy-dark); transform: translateY(-2px); box-shadow: 0 4px 15px rgba(11,61,145,0.3); }

        .destination-card { border-radius: 16px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.08); transition: all 0.4s; background: white; cursor: pointer; }
        .destination-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.15); }
        .destination-card img { width: 100%; height: 240px; object-fit: cover; transition: transform 0.6s; }
        .destination-card:hover img { transform: scale(1.1); }
        .destination-card .card-body { padding: 1.25rem; }
        .destination-card h3 { font-size: 1.15rem; font-weight: 600; margin-bottom: 0.4rem; }

        .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.7); z-index: 2000; display: none; align-items: center; justify-content: center; padding: 2rem; backdrop-filter: blur(4px); }
        .modal-overlay.open { display: flex; }
        .modal-content { background: white; border-radius: 20px; max-width: 700px; width: 100%; max-height: 90vh; overflow-y: auto; animation: modalIn 0.3s ease; }
        @keyframes modalIn { from { transform: scale(0.9); opacity: 0; } to { transform: scale(1); opacity: 1; } }
        .modal-content img { width: 100%; height: 380px; object-fit: cover; border-radius: 20px 20px 0 0; }
        .modal-body { padding: 2rem; }
        .modal-body h2 { font-size: 1.5rem; font-weight: 700; margin-bottom: 0.5rem; }
        .modal-body .modal-location { color: var(--navy); font-size: 0.9rem; font-weight: 500; margin-bottom: 1rem; }
        .modal-body p { color: #4b5563; line-height: 1.7; font-size: 0.95rem; margin-bottom: 1.5rem; }
        .modal-close { position: absolute; top: 1rem; right: 1rem; width: 36px; height: 36px; border-radius: 50%; background: rgba(0,0,0,0.5); color: white; border: none; cursor: pointer; font-size: 1.1rem; display: flex; align-items: center; justify-content: center; transition: background 0.3s; z-index: 1; }
        .modal-close:hover { background: rgba(0,0,0,0.8); }
        .modal-close i { pointer-events: none; }
        .modal-content-wrap { position: relative; }

        .about-tag { font-size:0.75rem; font-weight:600; letter-spacing: 0.25em; text-transform:uppercase; color:var(--navy); background:rgba(11,61,145,0.08); padding:0.35rem 1rem; border-radius:50px; display:inline-block; margin-bottom:1rem; }
        .about-heading { font-size:2.2rem; font-weight:700; color:#1f2937; line-height:1.3; margin-bottom:1.5rem; }
        .about-heading span { color:var(--navy); }
        .milestone { position:relative; padding-left:2rem; padding-bottom:2rem; border-left:2px solid rgba(11,61,145,0.15); }
        .milestone:last-child { padding-bottom:0; }
        .milestone-dot { position:absolute; left:-9px; top:2px; width:16px; height:16px; border-radius:50%; background:var(--navy); border:3px solid white; box-shadow:0 0 0 2px var(--navy); }
        .milestone:nth-child(even) .milestone-dot { background:var(--yellow); box-shadow:0 0 0 2px var(--yellow); }
        .milestone .ms-year { font-size:0.7rem; font-weight:700; color:var(--navy); text-transform:uppercase; letter-spacing:0.1em; }
        .milestone h4 { font-size:1rem; font-weight:600; color:#1f2937; margin:0.2rem 0 0.25rem; }
        .milestone p { font-size:0.8rem; color:#6b7280; line-height:1.6; }
        .about-tab-btn { padding:0.5rem 0; font-size:0.75rem; font-weight:600; text-transform:uppercase; letter-spacing:0.1em; background:none; border:none; border-bottom:2px solid transparent; color:#9ca3af; cursor:pointer; transition:all 0.3s; font-family:'Poppins',sans-serif; }
        .about-tab-btn:hover { color:var(--navy); }
        .about-tab-btn.active { color:var(--navy); border-bottom-color:var(--navy); }
        .about-tab-content { display:none; }
        .about-tab-content.active { display:block; }
        .accred-card { padding:1.25rem; border-radius:16px; background:#f9fafb; border:1px solid #e5e7eb; display:flex; align-items:flex-start; gap:1rem; transition:all 0.3s; }
        .accred-card:hover { border-color:rgba(11,61,145,0.2); box-shadow:0 4px 15px rgba(11,61,145,0.06); }
        .accred-icon { width:52px; height:52px; border-radius:12px; background:white; border:1px solid #e5e7eb; display:flex; align-items:center; justify-content:center; font-size:1.3rem; color:var(--navy); flex-shrink:0; }
        .accred-card h5 { font-size:0.85rem; font-weight:600; color:#1f2937; margin:0 0 0.15rem; }
        .accred-card .accred-badge { font-size:0.65rem; font-weight:700; text-transform:uppercase; letter-spacing:0.05em; color:var(--navy); display:block; margin-bottom:0.1rem; }
        .accred-card p { font-size:0.75rem; color:#6b7280; line-height:1.5; }
        .service-list { display:grid; grid-template-columns:1fr 1fr; gap:0.5rem; }
        .service-list li { padding:0.6rem 0.85rem; border-radius:10px; background:#f9fafb; border:1px solid #e5e7eb; font-size:0.8rem; color:#374151; display:flex; align-items:center; gap:0.5rem; list-style:none; }
        .service-list li i { color:var(--navy); font-size:0.75rem; }

        .chat-btn { position: fixed; bottom: 2rem; right: 2rem; padding: 0.8rem 1.6rem; border-radius: 50px; background: var(--navy); color: var(--yellow); border: none; cursor: pointer; font-size: 0.95rem; font-weight: 600; font-family: 'Poppins', sans-serif; box-shadow: 0 4px 20px rgba(11,61,145,0.4); z-index: 999; transition: all 0.3s; display: flex; align-items: center; gap: 0.5rem; white-space: nowrap; }
        .chat-btn:hover { transform: scale(1.05); box-shadow: 0 8px 30px rgba(11,61,145,0.5); }
        .chat-btn i { pointer-events: none; }
        .chat-btn::after { content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0; border-radius: 50px; animation: chatPulse 2s infinite; pointer-events: none; }
        @keyframes chatPulse { 0% { box-shadow: 0 0 0 0 rgba(11,61,145,0.4); } 70% { box-shadow: 0 0 0 12px rgba(11,61,145,0); } 100% { box-shadow: 0 0 0 0 rgba(11,61,145,0); } }
        .chat-widget { position: fixed; bottom: 6rem; right: 2rem; width: 380px; max-width: calc(100vw - 2rem); background: white; border-radius: 20px; box-shadow: 0 10px 50px rgba(0,0,0,0.2); z-index: 1000; display: none; flex-direction: column; overflow: hidden; animation: chatIn 0.3s ease; }
        @keyframes chatIn { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        .chat-widget.open { display: flex; }
        .chat-header { background: var(--navy); color: white; padding: 1rem 1.2rem; display: flex; align-items: center; gap: 0.75rem; }
        .chat-header .chat-avatar { width: 38px; height: 38px; border-radius: 50%; background: var(--yellow); display: flex; align-items: center; justify-content: center; color: var(--navy); font-size: 1rem; flex-shrink: 0; }
        .chat-header .chat-info { flex: 1; }
        .chat-header .chat-info h4 { font-size: 0.95rem; font-weight: 600; margin: 0; line-height: 1.2; }
        .chat-header .chat-info span { font-size: 0.7rem; opacity: 0.75; display: flex; align-items: center; gap: 0.3rem; }
        .chat-header .chat-info span .dot { width: 6px; height: 6px; border-radius: 50%; background: #22c55e; display: inline-block; animation: pulse 1.5s infinite; }
        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.3; } }
        .chat-close { color: rgba(255,255,255,0.7); background: none; border: none; cursor: pointer; font-size: 1.1rem; transition: color 0.3s; margin-left: auto; padding: 0; }
        .chat-close:hover { color: white; }
        .chat-messages { padding: 1rem; flex: 1; overflow-y: auto; max-height: 320px; min-height: 260px; display: flex; flex-direction: column; gap: 0.6rem; background: #f8fafc; }
        .chat-messages .msg { max-width: 85%; padding: 0.65rem 1rem; border-radius: 16px; font-size: 0.85rem; line-height: 1.5; word-wrap: break-word; animation: msgIn 0.3s ease; }
        @keyframes msgIn { from { transform: translateY(10px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        .chat-messages .msg.bot { align-self: flex-start; background: white; color: #333; border-bottom-left-radius: 4px; box-shadow: 0 1px 4px rgba(0,0,0,0.06); }
        .chat-messages .msg.user { align-self: flex-end; background: var(--navy); color: white; border-bottom-right-radius: 4px; }
        .chat-messages .msg.bot .typing { display: flex; gap: 4px; padding: 0.2rem 0; }
        .chat-messages .msg.bot .typing span { width: 6px; height: 6px; border-radius: 50%; background: #9ca3af; animation: typing 1.4s infinite; }
        .chat-messages .msg.bot .typing span:nth-child(2) { animation-delay: 0.2s; }
        .chat-messages .msg.bot .typing span:nth-child(3) { animation-delay: 0.4s; }
        @keyframes typing { 0%, 60%, 100% { transform: translateY(0); } 30% { transform: translateY(-6px); } }
        .chat-input-wrap { display: flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1rem; border-top: 1px solid #e5e7eb; background: white; }
        .chat-input-wrap input { flex: 1; padding: 0.65rem 1rem; border: 1.5px solid #e5e7eb; border-radius: 25px; font-size: 0.85rem; font-family: 'Poppins', sans-serif; transition: border-color 0.3s; outline: none; }
        .chat-input-wrap input:focus { border-color: var(--navy); }
        .chat-input-wrap .chat-send-btn { width: 40px; height: 40px; border-radius: 50%; background: var(--navy); color: white; border: none; cursor: pointer; font-size: 1rem; display: flex; align-items: center; justify-content: center; transition: all 0.3s; flex-shrink: 0; }
        .chat-input-wrap .chat-send-btn:hover { background: var(--navy-dark); transform: scale(1.1); }
        @media (max-width: 480px) { .chat-widget { right: 1rem; bottom: 5rem; width: calc(100vw - 2rem); } .chat-btn { bottom: 1rem; right: 1rem; padding: 0.7rem 1.2rem; font-size: 0.85rem; } }
        .destination-card p { color: #6b7280; font-size: 0.85rem; line-height: 1.5; margin-bottom: 1rem; }
        .explore-btn { color: var(--navy); font-weight: 600; font-size: 0.85rem; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; transition: gap 0.3s; }
        .explore-btn:hover { gap: 0.8rem; }

        .package-card { border-radius: 16px; overflow: hidden; background: white; box-shadow: 0 4px 15px rgba(0,0,0,0.08); transition: all 0.4s; }
        .package-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.15); }
        .package-card .package-img { height: 200px; overflow: hidden; }
        .package-card .package-img img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s; }
        .package-card:hover .package-img img { transform: scale(1.1); }
        .package-card .package-body { padding: 1.25rem; }
        .package-card .duration { display: inline-flex; align-items: center; gap: 0.4rem; background: #f3f4f6; padding: 0.3rem 0.8rem; border-radius: 50px; font-size: 0.8rem; color: #4b5563; }
        .package-card .price { font-size: 1.5rem; font-weight: 700; color: var(--navy); }
        .package-card .price span { font-size: 0.9rem; font-weight: 400; color: #6b7280; }
        .package-card .highlights { margin: 0.8rem 0; }
        .package-card .highlights li { font-size: 0.82rem; color: #4b5563; padding: 0.2rem 0; list-style: none; }
        .package-card .highlights li::before { content: '\f00c'; font-family: 'Font Awesome 6 Free'; font-weight: 900; color: #10b981; margin-right: 0.5rem; font-size: 0.7rem; }
        .book-btn { background: var(--yellow); color: var(--navy); padding: 0.65rem 1.5rem; border-radius: 50px; font-weight: 600; font-size: 0.85rem; border: none; cursor: pointer; transition: all 0.3s; width: 100%; }
        .book-btn:hover { background: #e6b300; transform: translateY(-2px); box-shadow: 0 4px 15px rgba(255,199,44,0.4); }

        .feature-card { text-align: center; padding: 2.5rem 1.5rem; border-radius: 16px; background: white; box-shadow: 0 4px 15px rgba(0,0,0,0.06); transition: all 0.4s; border: 1px solid rgba(11,61,145,0.05); }
        .feature-card:hover { transform: translateY(-8px); box-shadow: 0 15px 35px rgba(11,61,145,0.12); border-color: rgba(11,61,145,0.15); }
        .feature-icon { width: 70px; height: 70px; background: linear-gradient(135deg, var(--navy) 0%, var(--navy-light) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.2rem; font-size: 1.6rem; color: var(--yellow); transition: transform 0.4s; }
        .feature-card:hover .feature-icon { transform: rotateY(180deg) scale(1.1); }
        .feature-card h3 { font-size: 1.1rem; font-weight: 600; margin-bottom: 0.5rem; }
        .feature-card p { color: #6b7280; font-size: 0.85rem; line-height: 1.6; }

        .service-card { border-radius: 16px; overflow: hidden; background: white; box-shadow: 0 4px 15px rgba(0,0,0,0.06); transition: all 0.4s; cursor: pointer; }
        .service-card:hover { transform: translateY(-8px); box-shadow: 0 15px 35px rgba(11,61,145,0.12); }
        .service-card img { width: 100%; height: 200px; object-fit: cover; transition: transform 0.6s; }
        .service-card:hover img { transform: scale(1.1); }
        .service-card .service-body { padding: 1.5rem; text-align: center; }
        .service-card .service-body .feature-icon { margin-top: -3rem; margin-bottom: 1rem; position: relative; z-index: 1; }
        .service-card .service-body h3 { font-size: 1.1rem; font-weight: 600; margin-bottom: 0.5rem; }
        .service-card .service-body p { color: #6b7280; font-size: 0.85rem; line-height: 1.6; }

        .experience-card { border-radius: 16px; overflow: hidden; position: relative; height: 260px; cursor: pointer; box-shadow: 0 4px 15px rgba(0,0,0,0.08); }
        .experience-card img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s; }
        .experience-card:hover img { transform: scale(1.1); }
        .experience-card .exp-overlay { position: absolute; inset: 0; background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.1) 100%); display: flex; flex-direction: column; justify-content: flex-end; padding: 1.5rem; transition: background 0.4s; }
        .experience-card:hover .exp-overlay { background: linear-gradient(to top, rgba(11,61,145,0.85) 0%, rgba(11,61,145,0.2) 100%); }
        .experience-card h3 { color: white; font-size: 1.2rem; font-weight: 600; }
        .experience-card p { color: rgba(255,255,255,0.8); font-size: 0.85rem; }

        .review-card { background: white; border-radius: 16px; padding: 1.75rem; box-shadow: 0 4px 15px rgba(0,0,0,0.06); border: 1px solid #f3f4f6; transition: all 0.4s; }
        .review-card:hover { transform: translateY(-5px); box-shadow: 0 15px 35px rgba(0,0,0,0.1); }
        .review-card .stars { color: var(--yellow); font-size: 0.85rem; margin-bottom: 0.8rem; }
        .review-card .review-text { color: #4b5563; font-size: 0.88rem; line-height: 1.7; font-style: italic; margin-bottom: 1.2rem; }
        .review-card .reviewer { display: flex; align-items: center; gap: 0.8rem; }
        .review-card .reviewer img { width: 44px; height: 44px; border-radius: 50%; object-fit: cover; }
        .review-card .reviewer h4 { font-size: 0.9rem; font-weight: 600; }
        .review-card .reviewer span { font-size: 0.78rem; color: #9ca3af; }

        .contact-form input, .contact-form textarea, .contact-form select { width: 100%; padding: 0.85rem 1.2rem; border: 1.5px solid #e5e7eb; border-radius: 12px; font-size: 0.9rem; transition: all 0.3s; background: #f9fafb; font-family: 'Poppins', sans-serif; }
        .contact-form input:focus, .contact-form textarea:focus, .contact-form select:focus { outline: none; border-color: var(--navy); box-shadow: 0 0 0 3px rgba(11,61,145,0.1); background: white; }
        .submit-btn { background: var(--navy); color: white; padding: 0.85rem 2.5rem; border-radius: 12px; font-weight: 600; font-size: 0.95rem; border: none; cursor: pointer; transition: all 0.3s; }
        .submit-btn:hover { background: var(--navy-dark); transform: translateY(-2px); box-shadow: 0 4px 15px rgba(11,61,145,0.3); }

        .footer { background: #0a0f24; color: rgba(255,255,255,0.7); }
        .footer h4 { color: white; font-size: 1rem; font-weight: 600; margin-bottom: 1.2rem; }
        .footer a { color: rgba(255,255,255,0.6); text-decoration: none; transition: color 0.3s; font-size: 0.88rem; }
        .footer a:hover { color: var(--yellow); }
        .footer-divider { border-color: rgba(255,255,255,0.08); margin: 2rem 0; }

        .fade-in { opacity: 0; transform: translateY(30px); transition: opacity 0.6s ease, transform 0.6s ease; }
        .fade-in.visible { opacity: 1; transform: translateY(0); }

        .btn-primary { background: var(--yellow); color: var(--navy); padding: 0.9rem 2rem; border-radius: 50px; font-weight: 600; font-size: 0.95rem; border: none; cursor: pointer; transition: all 0.3s; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; }
        .btn-primary:hover { background: #e6b300; transform: translateY(-3px); box-shadow: 0 8px 25px rgba(255,199,44,0.4); }
        .btn-secondary { background: transparent; color: white; padding: 0.9rem 2rem; border-radius: 50px; font-weight: 600; font-size: 0.95rem; cursor: pointer; transition: all 0.3s; border: 2px solid rgba(255,255,255,0.5); text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; }
        .btn-secondary:hover { background: rgba(255,255,255,0.15); border-color: white; transform: translateY(-3px); }

        .section-title { font-size: 2.2rem; font-weight: 700; color: #1f2937; text-align: center; }
        .section-subtitle { text-align: center; color: #6b7280; max-width: 600px; margin: 0 auto 3rem; font-size: 1rem; }
        .title-accent { display: block; width: 60px; height: 3px; background: var(--yellow); border-radius: 2px; margin: 0.5rem auto; }

        .tab-btns { display: flex; justify-content: center; gap: 0.5rem; margin-bottom: 2.5rem; flex-wrap: wrap; }
        .tab-btn { padding: 0.6rem 2rem; border: 2px solid #e5e7eb; border-radius: 50px; font-weight: 600; font-size: 0.9rem; cursor: pointer; transition: all 0.3s; background: white; color: #6b7280; font-family: 'Poppins', sans-serif; }
        .tab-btn:hover { border-color: var(--navy); color: var(--navy); }
        .tab-btn.active { background: var(--navy); color: white; border-color: var(--navy); }
        .dest-grid { display: none; }
        .dest-grid.active { display: grid; }

        section { padding: 5rem 0; position: relative; overflow: hidden; }
        @media (max-width: 768px) { section { padding: 3rem 0; } .section-title { font-size: 1.6rem; } .hero-section h1 { font-size: 2rem !important; } .hero-section p { font-size: 0.9rem !important; } .search-box { margin: -2rem auto 0; padding: 1rem; } }

        .sd { position: absolute; border-radius: 50%; pointer-events: none; z-index: 0; }
        .sd.c1 { width: 300px; height: 300px; background: var(--navy); opacity: 0.1; top: -80px; left: -60px; }
        .sd.c2 { width: 200px; height: 200px; background: var(--yellow); opacity: 0.15; bottom: -60px; right: -40px; }
        .sd.c3 { width: 100px; height: 100px; background: var(--navy); opacity: 0.08; top: 35%; right: 8%; }
        .sd.icon { position: absolute; font-size: 5rem; color: var(--navy); opacity: 0.07; pointer-events: none; z-index: 0; animation: sdFloat 7s ease-in-out infinite; }
        @keyframes sdFloat { 0%, 100% { transform: translateY(0) rotate(-8deg); } 50% { transform: translateY(-25px) rotate(8deg); } }
        .sd-bar { position: absolute; left: 0; top: 0; width: 4px; height: 100%; background: linear-gradient(to bottom, var(--navy), var(--yellow)); z-index: 1; }
        section .container-center { position: relative; z-index: 1; }

        .mobile-menu { position: fixed; top: 0; right: -100%; width: 280px; height: 100vh; background: white; z-index: 1001; transition: right 0.3s ease; padding: 5rem 2rem 2rem; box-shadow: -5px 0 30px rgba(0,0,0,0.1); }
        .mobile-menu.open { right: 0; }
        .mobile-menu a { display: block; padding: 0.8rem 0; color: #333; text-decoration: none; font-weight: 500; border-bottom: 1px solid #f3f4f6; }
        .mobile-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1000; opacity: 0; pointer-events: none; transition: opacity 0.3s; }
        .mobile-overlay.open { opacity: 1; pointer-events: all; }
    </style>
</head>
<body>

<div class="mobile-overlay" id="mobileOverlay" onclick="toggleMenu()"></div>
<div class="mobile-menu" id="mobileMenu">
    <a href="#home" onclick="toggleMenu()">Home</a>
    <a href="#services" onclick="toggleMenu()">Services</a>
    <a href="#packages" onclick="toggleMenu()">Tour Packages</a>
    <a href="#destinations" onclick="toggleMenu()">Destinations</a>
    <a href="#about" onclick="toggleMenu()">About</a>
    <a href="#contact" onclick="toggleMenu()">Contact</a>
</div>

<nav class="navbar" id="navbar">
    <div class="container-center">
        <div class="flex items-center justify-between">
            <a href="#home" class="flex items-center gap-2 no-underline">
                <img src="{{ asset('images/logo/amega logo.webp') }}" alt="AMEGA" style="height:40px;width:auto;">
                <span class="logo-text">AMEGA</span>
            </a>
            <div class="hidden lg:flex items-center gap-8">
                <a href="#home" class="nav-link">Home</a>
                <a href="#services" class="nav-link">Services</a>
                <a href="#packages" class="nav-link">Tour Packages</a>
                <a href="#destinations" class="nav-link">Destinations</a>
                <a href="#about" class="nav-link">About</a>
                <a href="#contact" class="nav-link">Contact</a>
                <a href="#contact" class="nav-cta"><i class="fas fa-phone-alt mr-2"></i> Book Now</a>
            </div>
            <button class="lg:hidden" id="menuToggle" onclick="toggleMenu()" style="background:none;border:none;font-size:1.5rem;cursor:pointer;color:white;">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </div>
</nav>

<section id="home" class="hero-section">
    <div class="hero-bg"></div>
    <div class="hero-overlay"></div>
    <div class="relative z-10 text-center px-4" style="max-width:900px;">
        <div class="inline-block mb-4" style="background:rgba(255,199,44,0.2);border:1px solid rgba(255,199,44,0.3);border-radius:50px;padding:0.4rem 1.2rem;font-size:0.85rem;color:var(--yellow);font-weight:500;backdrop-filter:blur(10px);">
            <i class="fas fa-globe-americas mr-2"></i> Your Journey Begins Here
        </div>
        <h1 style="font-size:3.5rem;font-weight:800;color:white;line-height:1.15;margin-bottom:1rem;text-shadow:0 2px 20px rgba(0,0,0,0.2);">
            Explore the World<br><span style="color:var(--yellow);">with AMEGA</span>
        </h1>
        <p style="font-size:1.1rem;color:rgba(255,255,255,0.85);max-width:650px;margin:0 auto 2rem;line-height:1.7;font-weight:300;">
            Your trusted travel agency for unforgettable vacations, guided tours, flights, and holiday packages.
        </p>
        <div class="flex flex-wrap items-center justify-center gap-4">
            <a href="#destinations" class="btn-primary"><i class="fas fa-compass mr-2"></i> Explore Destinations</a>
            <a href="#contact" class="btn-secondary"><i class="fas fa-calendar-check mr-2"></i> Book Your Trip</a>
        </div>
    </div>
</section>

<div class="search-box">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
        <div class="relative">
            <i class="fas fa-map-marker-alt search-icon"></i>
            <input type="text" class="search-input" placeholder="Destination">
        </div>
        <div class="relative">
            <i class="fas fa-calendar search-icon"></i>
            <input type="date" class="search-input">
        </div>
        <div class="relative">
            <i class="fas fa-calendar-check search-icon"></i>
            <input type="date" class="search-input">
        </div>
        <div class="relative">
            <i class="fas fa-users search-icon"></i>
            <select class="search-input" style="appearance:none;cursor:pointer;">
                <option>1 Traveler</option>
                <option>2 Travelers</option>
                <option>3 Travelers</option>
                <option>4+ Travelers</option>
            </select>
        </div>
        <button class="search-btn"><i class="fas fa-search mr-2"></i> Search</button>
    </div>
</div>

<section id="services" style="padding-top:7rem;">
    <div class="sd-bar"></div>
    <div class="sd c1"></div>
    <div class="sd c2"></div>
    <div class="sd c3"></div>
    <i class="fas fa-concierge-bell sd icon"></i>
    <div class="container-center text-center">
        <div class="fade-in">
            <h2 class="section-title">Our Services</h2>
            <div class="title-accent"></div>
            <p class="section-subtitle">Comprehensive travel services tailored to make your journey seamless</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-8">
            <div class="service-card fade-in">
                <img src="{{ asset('images/services/visa-assistance.jpg') }}" alt="Visa Assistance" loading="lazy">
                <div class="service-body">
                    <div class="feature-icon"><i class="fas fa-passport"></i></div>
                    <h3>Visa Assistance</h3>
                    <p>Expert guidance and processing for tourist, business, and transit visas to any destination worldwide.</p>
                </div>
            </div>
            <div class="service-card fade-in">
                <img src="{{ asset('images/services/flight-bookings.jpg') }}" alt="Flight Bookings" loading="lazy">
                <div class="service-body">
                    <div class="feature-icon"><i class="fas fa-plane-departure"></i></div>
                    <h3>Flight Bookings</h3>
                    <p>Competitive fares on domestic and international flights with flexible scheduling options.</p>
                </div>
            </div>
            <div class="service-card fade-in">
                <img src="{{ asset('images/services/hotel-reservations.jpg') }}" alt="Hotel Reservations" loading="lazy">
                <div class="service-body">
                    <div class="feature-icon"><i class="fas fa-hotel"></i></div>
                    <h3>Hotel Reservations</h3>
                    <p>Curated accommodations from budget-friendly stays to luxury resorts worldwide.</p>
                </div>
            </div>
            <div class="service-card fade-in">
                <img src="{{ asset('images/services/travel-insurance.jpg') }}" alt="Travel Insurance" loading="lazy">
                <div class="service-body">
                    <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                    <h3>Travel Insurance</h3>
                    <p>Comprehensive coverage for medical emergencies, trip cancellations, and lost baggage.</p>
                </div>
            </div>
            <div class="service-card fade-in">
                <img src="{{ asset('images/services/tour-guide.jpg') }}" alt="Tour Guide Services" loading="lazy">
                <div class="service-body">
                    <div class="feature-icon"><i class="fas fa-user-tie"></i></div>
                    <h3>Tour Guide Services</h3>
                    <p>Professional multilingual guides for immersive and enriching travel experiences.</p>
                </div>
            </div>
            <div class="service-card fade-in">
                <img src="{{ asset('images/services/transportation.jpg') }}" alt="Transportation" loading="lazy">
                <div class="service-body">
                    <div class="feature-icon"><i class="fas fa-bus"></i></div>
                    <h3>Transportation</h3>
                    <p>Convenient airport transfers, private charters, and ground transportation arrangements.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="packages" style="background:#f8fafc;">
    <div class="sd-bar"></div>
    <div class="sd c1"></div>
    <div class="sd c2"></div>
    <div class="sd c3"></div>
    <i class="fas fa-suitcase-rolling sd icon"></i>
    <div class="container-center text-center">
        <div class="fade-in">
            <h2 class="section-title">Tour Packages</h2>
            <div class="title-accent"></div>
            <p class="section-subtitle">Handpicked packages for every type of traveler</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-8">
            <div class="package-card fade-in text-start">
                <div class="package-img">
                    <img src="{{ asset('images/packages/tokyo.jpeg') }}" alt="Okada Manila" loading="lazy">
                </div>
                <div class="package-body">
                    <div class="flex items-center justify-between mb-3">
                        <span class="duration"><i class="far fa-clock mr-1"></i> For as Low as</span>
                        <span class="price">P500 <span>/ pax</span></span>
                    </div>
                    <h3 style="font-size:1.1rem;font-weight:600;margin-bottom:0.5rem;">Okada Manila</h3>
                    <ul class="highlights">
                        <li>Free Shuttle Service</li>
                        <li>Guided Walking Tours</li>
                        <li>Welcome Drinks and Snacks</li>
                        <li>Complementary Souvenirs</li>
                        <li>Sign up Assistance for okada manila's reward</li>
                    </ul>
                    <button class="book-btn mt-3" data-package="Okada Manila" onclick="openBookModal('Okada Manila')"><i class="fas fa-check-circle mr-2"></i> Book Now</button>
                </div>
            </div>
            <div class="package-card fade-in text-start">
                <div class="package-img">
                    <img src="{{ asset('images/packages/santorini.jpeg') }}" alt="Santorini Escape" loading="lazy">
                </div>
                <div class="package-body">
                    <div class="flex items-center justify-between mb-3">
                        <span class="duration"><i class="far fa-clock mr-1"></i> For as Low as</span>
                        <span class="price">P5,070 <span>/ pax</span></span>
                    </div>
                    <h3 style="font-size:1.1rem;font-weight:600;margin-bottom:0.5rem;">Puning Hot Spring</h3>
                    <ul class="highlights">
                        <li>With Transport Service</li>
                        <li>4X4 Jeep Adventure Ride</li>
                        <li>Entrance Hot Spring</li>
                        <li>Hot Volcanic Sand Spa</li>
                        <li>Cold Volcanic Mud Pack</li>
                    </ul>
                    <button class="book-btn mt-3" data-package="Puning Hot Spring" onclick="openBookModal('Puning Hot Spring')"><i class="fas fa-check-circle mr-2"></i> Book Now</button>
                </div>
            </div>
            <div class="package-card fade-in text-start">
                <div class="package-img">
                    <img src="{{ asset('images/packages/safari.jpg') }}" alt="Safari Adventure" loading="lazy">
                </div>
                <div class="package-body">
                    <div class="flex items-center justify-between mb-3">
                        <span class="duration"><i class="far fa-clock mr-1"></i> For as Low as</span>
                        <span class="price">P4,558 <span>/ pax</span></span>
                    </div>
                    <h3 style="font-size:1.1rem;font-weight:600;margin-bottom:0.5rem;">Amazing Pinatubo</h3>
                    <ul class="highlights">
                        <li>Vehicle Transfer</li>
                        <li>4X4 Jeep ride(4 guest max)</li>
                        <li>All Tourism Fees</li>
                        <li>Professional guide included</li>
                        <li>Travel Insurance</li>
                    </ul>
                    <button class="book-btn mt-3" data-package="Amazing Pinatubo" onclick="openBookModal('Amazing Pinatubo')"><i class="fas fa-check-circle mr-2"></i> Book Now</button>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="destinations" style="padding-top:7rem;">
    <div class="sd-bar"></div>
    <div class="sd c1"></div>
    <div class="sd c2"></div>
    <div class="sd c3"></div>
    <i class="fas fa-location-dot sd icon"></i>
    <div class="container-center text-center">
        <div class="fade-in">
            <h2 class="section-title">Featured Destinations</h2>
            <div class="title-accent"></div>
            <p class="section-subtitle">Discover our most loved destinations around the world</p>
        </div>
        <div class="tab-btns fade-in">
            <button class="tab-btn active" onclick="switchTab('international')">International</button>
            <button class="tab-btn" onclick="switchTab('local')">Local Tours</button>
        </div>
        <div id="grid-international" class="dest-grid active grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="destination-card fade-in text-start">
                <img src="{{ asset('images/destinations/international/european-grand-tour.jpg') }}" alt="European Grand Tour" loading="lazy">
                <div class="card-body">
                    <div class="flex items-center gap-1" style="color:var(--yellow);font-size:0.75rem;margin-bottom:0.5rem;">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <h3><i class="fas fa-location-dot mr-1" style="color:var(--navy);font-size:0.8rem;"></i> European Grand Tour</h3>
                    <p>Explore the timeless beauty of Paris, London & Rome — iconic landmarks, world-class museums, and unforgettable cuisine.</p>
                    <a href="#" class="explore-btn">Explore Tour <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="destination-card fade-in text-start">
                <img src="{{ asset('images/destinations/international/asian-discovery.jpg') }}" alt="Asian Discovery" loading="lazy">
                <div class="card-body">
                    <div class="flex items-center gap-1" style="color:var(--yellow);font-size:0.75rem;margin-bottom:0.5rem;">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <h3><i class="fas fa-location-dot mr-1" style="color:var(--navy);font-size:0.8rem;"></i> Asian Discovery</h3>
                    <p>Journey through Tokyo, Seoul & Bangkok — a vibrant blend of ancient temples, futuristic cities, and street food paradise.</p>
                    <a href="#" class="explore-btn">Explore Tour <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="destination-card fade-in text-start">
                <img src="{{ asset('images/destinations/international/south-american-explorer.jpg') }}" alt="South American Explorer" loading="lazy">
                <div class="card-body">
                    <div class="flex items-center gap-1" style="color:var(--yellow);font-size:0.75rem;margin-bottom:0.5rem;">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <h3><i class="fas fa-location-dot mr-1" style="color:var(--navy);font-size:0.8rem;"></i> South American Explorer</h3>
                    <p>From Rio's beaches to Lima's historic quarters and Buenos Aires' tango — experience South America's vibrant spirit.</p>
                    <a href="#" class="explore-btn">Explore Tour <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="destination-card fade-in text-start">
                <img src="{{ asset('images/destinations/international/middle-eastern-wonders.jpg') }}" alt="Middle Eastern Wonders" loading="lazy">
                <div class="card-body">
                    <div class="flex items-center gap-1" style="color:var(--yellow);font-size:0.75rem;margin-bottom:0.5rem;">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <h3><i class="fas fa-location-dot mr-1" style="color:var(--navy);font-size:0.8rem;"></i> Middle Eastern Wonders</h3>
                    <p>Discover Dubai's futuristic skyline, Abu Dhabi's cultural gems, and Doha's stunning waterfront — luxury meets tradition.</p>
                    <a href="#" class="explore-btn">Explore Tour <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="destination-card fade-in text-start">
                <img src="{{ asset('images/destinations/international/african-safari-experience.jpg') }}" alt="African Safari Experience" loading="lazy">
                <div class="card-body">
                    <div class="flex items-center gap-1" style="color:var(--yellow);font-size:0.75rem;margin-bottom:0.5rem;">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <h3><i class="fas fa-location-dot mr-1" style="color:var(--navy);font-size:0.8rem;"></i> African Safari Experience</h3>
                    <p>Witness the Big Five in Kenya, Tanzania & South Africa — unforgettable game drives, stunning savannas, and luxury camps.</p>
                    <a href="#" class="explore-btn">Explore Tour <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="destination-card fade-in text-start">
                <img src="{{ asset('images/destinations/international/australian-outback.jpg') }}" alt="Australian Outback" loading="lazy">
                <div class="card-body">
                    <div class="flex items-center gap-1" style="color:var(--yellow);font-size:0.75rem;margin-bottom:0.5rem;">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <h3><i class="fas fa-location-dot mr-1" style="color:var(--navy);font-size:0.8rem;"></i> Australian Outback</h3>
                    <p>Explore Sydney's harbor, Melbourne's laneways, and the Gold Coast's beaches — adventure awaits Down Under.</p>
                    <a href="#" class="explore-btn">Explore Tour <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
        <div id="grid-local" class="dest-grid grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="destination-card fade-in text-start">
                <img src="{{ asset('images/destinations/local/boracay-beach-escape.jpeg') }}" alt="Boracay Beach Escape" loading="lazy">
                <div class="card-body">
                    <div class="flex items-center gap-1" style="color:var(--yellow);font-size:0.75rem;margin-bottom:0.5rem;">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <h3><i class="fas fa-location-dot mr-1" style="color:var(--navy);font-size:0.8rem;"></i> Boracay Beach Escape</h3>
                    <p>Crystal-clear waters, powdery white sand, and stunning sunsets — experience the Philippines' island paradise.</p>
                    <a href="#" class="explore-btn">Explore Tour <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="destination-card fade-in text-start">
                <img src="{{ asset('images/destinations/local/mt-pinatubo-adventure.jpeg') }}" alt="Mt. Pinatubo Adventure" loading="lazy">
                <div class="card-body">
                    <div class="flex items-center gap-1" style="color:var(--yellow);font-size:0.75rem;margin-bottom:0.5rem;">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <h3><i class="fas fa-location-dot mr-1" style="color:var(--navy);font-size:0.8rem;"></i> Mt. Pinatubo Adventure</h3>
                    <p>Trek through stunning lahar canyons to the breathtaking crater lake — a thrilling adventure in Zambales.</p>
                    <a href="#" class="explore-btn">Explore Tour <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="destination-card fade-in text-start">
                <img src="{{ asset('images/destinations/local/puning-hot-spring.jpeg') }}" alt="Puning Hot Spring" loading="lazy">
                <div class="card-body">
                    <div class="flex items-center gap-1" style="color:var(--yellow);font-size:0.75rem;margin-bottom:0.5rem;">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <h3><i class="fas fa-location-dot mr-1" style="color:var(--navy);font-size:0.8rem;"></i> Puning Hot Spring</h3>
                    <p>Relax in natural hot springs, enjoy volcanic sand spa, and experience a unique 4x4 adventure in Tarlac.</p>
                    <a href="#" class="explore-btn">Explore Tour <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="destination-card fade-in text-start">
                <img src="{{ asset('images/destinations/local/clark-city-tour.jpeg') }}" alt="Clark City Tour" loading="lazy">
                <div class="card-body">
                    <div class="flex items-center gap-1" style="color:var(--yellow);font-size:0.75rem;margin-bottom:0.5rem;">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <h3><i class="fas fa-location-dot mr-1" style="color:var(--navy);font-size:0.8rem;"></i> Clark City Tour</h3>
                    <p>Discover Clark's vibrant dining scene, shopping districts, golf courses, and world-class casinos in Pampanga.</p>
                    <a href="#" class="explore-btn">Explore Tour <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="destination-card fade-in text-start">
                <img src="{{ asset('images/destinations/local/tarlac-heritage-tour.jpeg') }}" alt="Tarlac Heritage Tour" loading="lazy">
                <div class="card-body">
                    <div class="flex items-center gap-1" style="color:var(--yellow);font-size:0.75rem;margin-bottom:0.5rem;">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <h3><i class="fas fa-location-dot mr-1" style="color:var(--navy);font-size:0.8rem;"></i> Tarlac Heritage Tour</h3>
                    <p>Explore historical churches, ancestral houses, and local delicacies in the heart of Tarlac province.</p>
                    <a href="#" class="explore-btn">Explore Tour <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="destination-card fade-in text-start">
                <img src="{{ asset('images/destinations/local/manila-city-explorer.jpeg') }}" alt="Manila City Explorer" loading="lazy">
                <div class="card-body">
                    <div class="flex items-center gap-1" style="color:var(--yellow);font-size:0.75rem;margin-bottom:0.5rem;">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <h3><i class="fas fa-location-dot mr-1" style="color:var(--navy);font-size:0.8rem;"></i> Manila City Explorer</h3>
                    <p>Discover Intramuros, Rizal Park, Binondo's culinary scene, and the vibrant culture of the Philippines' capital.</p>
                    <a href="#" class="explore-btn">Explore Tour <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="sd-bar"></div>
    <div class="sd c1"></div>
    <div class="sd c2"></div>
    <div class="sd c3"></div>
    <i class="fas fa-star sd icon"></i>
    <div class="container-center text-center">
        <div class="fade-in">
            <h2 class="section-title">Why Travel with AMEGA</h2>
            <div class="title-accent"></div>
            <p class="section-subtitle">We make every journey unforgettable with personalized service</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mt-8">
            <div class="feature-card fade-in">
                <div class="feature-icon"><i class="fas fa-map-marked-alt"></i></div>
                <h3>Personalized Travel Planning</h3>
                <p>Tailored itineraries designed around your preferences, budget, and travel style.</p>
            </div>
            <div class="feature-card fade-in">
                <div class="feature-icon"><i class="fas fa-tags"></i></div>
                <h3>Affordable Tour Packages</h3>
                <p>Competitive pricing with no hidden fees. Get the best value for your dream vacation.</p>
            </div>
            <div class="feature-card fade-in">
                <div class="feature-icon"><i class="fas fa-plane"></i></div>
                <h3>Flight & Hotel Booking</h3>
                <p>Seamless booking for flights, hotels, and transfers all in one place.</p>
            </div>
            <div class="feature-card fade-in">
                <div class="feature-icon"><i class="fas fa-headset"></i></div>
                <h3>Friendly Customer Support</h3>
                <p>24/7 dedicated support team ready to assist you before and during your trip.</p>
            </div>
        </div>
    </div>
</section>

<section style="background:#f8fafc;">
    <div class="sd-bar"></div>
    <div class="sd c1"></div>
    <div class="sd c2"></div>
    <div class="sd c3"></div>
    <i class="fas fa-mountain-sun sd icon"></i>
    <div class="container-center text-center">
        <div class="fade-in">
            <h2 class="section-title">Popular Experiences</h2>
            <div class="title-accent"></div>
            <p class="section-subtitle">Find the perfect travel experience that matches your passion</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mt-8">
            <div class="experience-card fade-in">
                <img src="{{ asset('images/experiences/mt-pinatubo-tour.jpg') }}" alt="Mt. Pinatubo Tour" loading="lazy">
                <div class="exp-overlay"><h3>Mt. Pinatubo Tour</h3><p>Experience the majestic crater lake adventure</p></div>
            </div>
            <div class="experience-card fade-in">
                <img src="{{ asset('images/experiences/mt-pinatubo-crater.jpg') }}" alt="Mt. Pinatubo Crater" loading="lazy">
                <div class="exp-overlay"><h3>Mt. Pinatubo Crater</h3><p>Witness the breathtaking volcanic crater up close</p></div>
            </div>
            <div class="experience-card fade-in">
                <img src="{{ asset('images/experiences/puning-hot-spring-spa.webp') }}" alt="Puning Hot Spring Spa" loading="lazy">
                <div class="exp-overlay"><h3>Puning Hot Spring Spa</h3><p>Relax in natural hot spring pools</p></div>
            </div>
            <div class="experience-card fade-in">
                <img src="{{ asset('images/experiences/hot-spring-relaxation.webp') }}" alt="Hot Spring Relaxation" loading="lazy">
                <div class="exp-overlay"><h3>Hot Spring Relaxation</h3><p>Unwind with soothing volcanic hot springs</p></div>
            </div>
            <div class="experience-card fade-in">
                <img src="{{ asset('images/experiences/volcanic-sand-spa.webp') }}" alt="Volcanic Sand Spa" loading="lazy">
                <div class="exp-overlay"><h3>Volcanic Sand Spa</h3><p>Unique hot volcanic sand spa experience</p></div>
            </div>
            <div class="experience-card fade-in">
                <img src="{{ asset('images/experiences/amega-puning-tour.webp') }}" alt="AMEGA Puning Tour" loading="lazy">
                <div class="exp-overlay"><h3>AMEGA Puning Tour</h3><p>Curated Puning Hot Spring tour package</p></div>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="sd-bar"></div>
    <div class="sd c1"></div>
    <div class="sd c2"></div>
    <div class="sd c3"></div>
    <i class="fas fa-quote-right sd icon"></i>
    <div class="container-center text-center">
        <div class="fade-in">
            <h2 class="section-title">What Our Travelers Say</h2>
            <div class="title-accent"></div>
            <p class="section-subtitle">Real reviews from real travelers who explored with AMEGA</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-8">
            <div class="review-card fade-in text-start">
                <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                <p class="review-text">"AMEGA made our dream honeymoon to Santorini absolutely perfect. Every detail was handled with care, from the flights to the romantic sunset dinner."</p>
                <div class="reviewer">
                    <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&q=80" alt="Sarah" loading="lazy">
                    <div><h4>Sarah & Michael</h4><span>Santorini, Greece</span></div>
                </div>
            </div>
            <div class="review-card fade-in text-start">
                <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                <p class="review-text">"The African safari package exceeded all expectations. Our guide was knowledgeable, the accommodations were luxurious, and we saw all the Big Five!"</p>
                <div class="reviewer">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&q=80" alt="James" loading="lazy">
                    <div><h4>James Wilson</h4><span>Serengeti, Tanzania</span></div>
                </div>
            </div>
            <div class="review-card fade-in text-start">
                <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                <p class="review-text">"Booking with AMEGA was the best decision. The Tokyo package was incredibly well-organized and we experienced things we never would have found on our own."</p>
                <div class="reviewer">
                    <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100&q=80" alt="Emily" loading="lazy">
                    <div><h4>Emily Chen</h4><span>Tokyo, Japan</span></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="about" style="background:#f8fafc;">
    <div class="sd-bar"></div>
    <div class="sd c1"></div>
    <div class="sd c2"></div>
    <div class="sd c3"></div>
    <i class="fas fa-paper-plane sd icon"></i>
    <div class="container-center">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16">
            <div class="lg:col-span-5 fade-in">
                <span class="about-tag">Our Legacy & History</span>
                <h2 class="about-heading">24+ Years of Crafting Seamless<br><span>Travel Experiences.</span></h2>
                <div class="space-y-5">
                    <div class="milestone">
                        <div class="milestone-dot"></div>
                        <span class="ms-year">MAY 26, 2001</span>
                        <h4>Founded in Angeles City</h4>
                        <p>Amega Travel & Tours Services established its head office in Pampanga with a commitment to trustworthy travel services.</p>
                    </div>
                    <div class="milestone">
                        <div class="milestone-dot"></div>
                        <span class="ms-year">ACCREDITATIONS</span>
                        <h4>Government Certification</h4>
                        <p>Secured official accreditation from Department of Tourism (DOT), Bureau of Immigration (BI), and PRA.</p>
                    </div>
                    <div class="milestone">
                        <div class="milestone-dot"></div>
                        <span class="ms-year">GLOBAL EXPANSION</span>
                        <h4>International Tour Packages</h4>
                        <p>Expanded operations to include Japan, Korea, Europe, Asia-Pacific tours and complete visa assistance.</p>
                    </div>
                    <div class="milestone">
                        <div class="milestone-dot"></div>
                        <span class="ms-year">PRESENT DAY</span>
                        <h4>50,000+ Happy Travelers</h4>
                        <p>Continuing over two decades of excellence with customized itineraries and 24/7 dedicated support.</p>
                    </div>
                </div>
            </div>
            <div class="lg:col-span-7 fade-in">
                <div class="flex items-center gap-6 border-b border-gray-200 pb-3 mb-6">
                    <button class="about-tab-btn active" onclick="switchAboutTab('accreditation')">Official Accreditations</button>
                    <button class="about-tab-btn" onclick="switchAboutTab('services')">Our Scope of Services</button>
                    <button class="about-tab-btn" onclick="switchAboutTab('mission')">Why Trust Amega</button>
                </div>
                <div id="about-accreditation" class="about-tab-content active">
                    <h3 style="font-size:1.3rem;font-weight:700;color:#1f2937;margin-bottom:0.75rem;">Fully Licensed & Regulatory Compliant</h3>
                    <p style="color:#6b7280;font-size:0.9rem;line-height:1.7;margin-bottom:1.5rem;">
                        Amega Travel & Tours Services operates with full official accreditation from government agencies, ensuring complete safety, legal authorization, and peace of mind for every booking.
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="accred-card">
                            <div class="accred-icon"><i class="fas fa-building-columns"></i></div>
                            <div>
                                <span class="accred-badge">DOT Certified</span>
                                <h5>Department of Tourism</h5>
                                <p>Official accreditation for domestic & international tour operations.</p>
                            </div>
                        </div>
                        <div class="accred-card">
                            <div class="accred-icon"><i class="fas fa-passport"></i></div>
                            <div>
                                <span class="accred-badge">BI Accredited</span>
                                <h5>Bureau of Immigration</h5>
                                <p>Authorized entity for travel processing & document assistance.</p>
                            </div>
                        </div>
                        <div class="accred-card">
                            <div class="accred-icon"><i class="fas fa-shield-halved"></i></div>
                            <div>
                                <span class="accred-badge">PRA Authorized</span>
                                <h5>Philippine Retirement Authority</h5>
                                <p>Specialized assistance for retirement travel & residency programs.</p>
                            </div>
                        </div>
                        <div class="accred-card">
                            <div class="accred-icon"><i class="fas fa-city"></i></div>
                            <div>
                                <span class="accred-badge">CDC Registered</span>
                                <h5>Clark Development Corp.</h5>
                                <p>Registered commercial partner in Central Luzon travel hub.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="about-services" class="about-tab-content">
                    <h3 style="font-size:1.3rem;font-weight:700;color:#1f2937;margin-bottom:0.75rem;">Comprehensive Travel Solutions</h3>
                    <p style="color:#6b7280;font-size:0.9rem;line-height:1.7;margin-bottom:1.5rem;">
                        We provide end-to-end travel logistics for individual vacationers, family reunions, honeymoons, and corporate incentive trips.
                    </p>
                    <ul class="service-list">
                        <li><i class="fas fa-check-circle"></i> Domestic All-Inclusive Island Packages</li>
                        <li><i class="fas fa-check-circle"></i> International Flight & Hotel Bookings</li>
                        <li><i class="fas fa-check-circle"></i> Japan, Korea & Schengen Visa Assistance</li>
                        <li><i class="fas fa-check-circle"></i> Airport Van Transfers & Private Chauffeur</li>
                        <li><i class="fas fa-check-circle"></i> Customized Corporate Travel Packages</li>
                        <li><i class="fas fa-check-circle"></i> 24/7 Customer Support Hotline</li>
                    </ul>
                </div>
                <div id="about-mission" class="about-tab-content">
                    <h3 style="font-size:1.3rem;font-weight:700;color:#1f2937;margin-bottom:0.75rem;">Unmatched Personal Attention</h3>
                    <p style="color:#6b7280;font-size:0.9rem;line-height:1.7;margin-bottom:1.5rem;">
                        Unlike automated booking engines, Amega assigns dedicated human travel specialists who guide you from initial inquiry to your safe arrival back home.
                    </p>
                    <div class="flex items-center gap-6 flex-wrap mt-6">
                        <div><span style="font-size:2rem;font-weight:700;color:var(--navy);">10K+</span><p style="color:#6b7280;font-size:0.85rem;">Happy Travelers</p></div>
                        <div><span style="font-size:2rem;font-weight:700;color:var(--navy);">50+</span><p style="color:#6b7280;font-size:0.85rem;">Destinations</p></div>
                        <div><span style="font-size:2rem;font-weight:700;color:var(--navy);">4.9</span><p style="color:#6b7280;font-size:0.85rem;">Average Rating</p></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="contact">
    <div class="sd-bar"></div>
    <div class="sd c1"></div>
    <div class="sd c2"></div>
    <div class="sd c3"></div>
    <i class="fas fa-envelope sd icon"></i>
    <div class="container-center">
        <div class="text-center fade-in">
            <h2 class="section-title">Get In Touch</h2>
            <div class="title-accent"></div>
            <p class="section-subtitle">Ready to plan your next adventure? Contact us today!</p>
        </div>
        <div class="flex flex-col lg:flex-row gap-10 mt-8">
            <div class="lg:w-3/5 fade-in w-full">
                <form class="contact-form">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                        <input type="text" placeholder="Your Name" required>
                        <input type="email" placeholder="Your Email" required>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                        <input type="tel" placeholder="Phone Number">
                        <select>
                            <option>Select Destination</option>
                            <option>Paris, France</option>
                            <option>Bali, Indonesia</option>
                            <option>Maldives</option>
                            <option>Tokyo, Japan</option>
                            <option>Santorini, Greece</option>
                            <option>Other Destination</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <textarea placeholder="Tell us about your dream vacation..." required></textarea>
                    </div>
                    <button type="submit" class="submit-btn"><i class="fas fa-paper-plane mr-2"></i> Send Message</button>
                </form>
            </div>
            <div class="lg:w-2/5 fade-in w-full">
                <div class="flex items-start gap-4 mb-6">
                    <div style="width:48px;height:48px;min-width:48px;background:rgba(11,61,145,0.08);border-radius:12px;display:flex;align-items:center;justify-content:center;color:var(--navy);font-size:1.1rem;"><i class="fas fa-phone-alt"></i></div>
                    <div><h4 style="font-weight:600;margin-bottom:0.2rem;">Phone</h4><p style="color:#6b7280;font-size:0.9rem;">+1 (555) 123-4567<br>+1 (555) 987-6543</p></div>
                </div>
                <div class="flex items-start gap-4 mb-6">
                    <div style="width:48px;height:48px;min-width:48px;background:rgba(11,61,145,0.08);border-radius:12px;display:flex;align-items:center;justify-content:center;color:var(--navy);font-size:1.1rem;"><i class="fas fa-envelope"></i></div>
                    <div><h4 style="font-weight:600;margin-bottom:0.2rem;">Email</h4><p style="color:#6b7280;font-size:0.9rem;">info@amegatravels.com<br>bookings@amegatravels.com</p></div>
                </div>
                <div class="flex items-start gap-4 mb-6">
                    <div style="width:48px;height:48px;min-width:48px;background:rgba(11,61,145,0.08);border-radius:12px;display:flex;align-items:center;justify-content:center;color:var(--navy);font-size:1.1rem;"><i class="fas fa-location-dot"></i></div>
                    <div><h4 style="font-weight:600;margin-bottom:0.2rem;">Office</h4><p style="color:#6b7280;font-size:0.9rem;">123 Travel Street, Suite 200<br>New York, NY 10001, USA</p></div>
                </div>
                <div class="flex items-start gap-4 mb-6">
                    <div style="width:48px;height:48px;min-width:48px;background:rgba(11,61,145,0.08);border-radius:12px;display:flex;align-items:center;justify-content:center;color:var(--navy);font-size:1.1rem;"><i class="fas fa-clock"></i></div>
                    <div><h4 style="font-weight:600;margin-bottom:0.2rem;">Office Hours</h4><p style="color:#6b7280;font-size:0.9rem;">Mon - Fri: 9:00 AM - 6:00 PM<br>Sat: 10:00 AM - 4:00 PM</p></div>
                </div>
                <div class="flex items-center gap-3 mt-6">
                    <a href="#" style="width:40px;height:40px;border-radius:50%;background:rgba(11,61,145,0.08);display:flex;align-items:center;justify-content:center;color:var(--navy);text-decoration:none;transition:all 0.3s;"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" style="width:40px;height:40px;border-radius:50%;background:rgba(11,61,145,0.08);display:flex;align-items:center;justify-content:center;color:var(--navy);text-decoration:none;transition:all 0.3s;"><i class="fab fa-instagram"></i></a>
                    <a href="#" style="width:40px;height:40px;border-radius:50%;background:rgba(11,61,145,0.08);display:flex;align-items:center;justify-content:center;color:var(--navy);text-decoration:none;transition:all 0.3s;"><i class="fab fa-twitter"></i></a>
                    <a href="#" style="width:40px;height:40px;border-radius:50%;background:rgba(11,61,145,0.08);display:flex;align-items:center;justify-content:center;color:var(--navy);text-decoration:none;transition:all 0.3s;"><i class="fab fa-youtube"></i></a>
                    <a href="#" style="width:40px;height:40px;border-radius:50%;background:rgba(11,61,145,0.08);display:flex;align-items:center;justify-content:center;color:var(--navy);text-decoration:none;transition:all 0.3s;"><i class="fab fa-tiktok"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

<section style="background:linear-gradient(135deg, var(--navy) 0%, #0a2463 100%);padding:4rem 0;">
    <div class="container-center text-center fade-in">
        <h2 style="font-size:2rem;font-weight:700;color:white;margin-bottom:0.8rem;">Subscribe to Our Newsletter</h2>
        <p style="color:rgba(255,255,255,0.7);margin-bottom:2rem;font-size:0.95rem;">Get exclusive travel deals, destination guides, and inspiration delivered to your inbox.</p>
        <form style="display:flex;max-width:500px;margin:0 auto;" onsubmit="event.preventDefault();alert('Thank you for subscribing!');">
            <input type="email" placeholder="Enter your email address" required style="flex:1;padding:0.85rem 1.2rem;border:none;border-radius:50px 0 0 50px;font-size:0.9rem;font-family:'Poppins',sans-serif;background:white;outline:none;">
            <button type="submit" style="background:var(--yellow);color:var(--navy);padding:0.85rem 1.8rem;border:none;border-radius:0 50px 50px 0;font-weight:600;cursor:pointer;transition:background 0.3s;font-family:'Poppins',sans-serif;">
                Subscribe <i class="fas fa-paper-plane ml-2"></i>
            </button>
        </form>
    </div>
</section>

<footer class="footer" style="padding:4rem 0 0;">
    <div class="container-center">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
            <div>
                <div class="flex items-center gap-2 mb-4">
                    <div style="width:36px;height:36px;background:var(--yellow);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:1rem;color:var(--navy);"><i class="fas fa-plane-departure"></i></div>
                    <span style="font-size:1.3rem;font-weight:700;color:white;">AMEGA <span style="color:var(--yellow);font-weight:300;">travels</span></span>
                </div>
                <p style="font-size:0.85rem;line-height:1.7;margin-bottom:1.5rem;">Your trusted travel agency for unforgettable vacations, guided tours, flights, and holiday packages.</p>
                <div class="flex items-center gap-2">
                    <a href="#" style="width:36px;height:36px;border-radius:50%;background:rgba(255,255,255,0.08);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,0.6);text-decoration:none;transition:all 0.3s;"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" style="width:36px;height:36px;border-radius:50%;background:rgba(255,255,255,0.08);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,0.6);text-decoration:none;transition:all 0.3s;"><i class="fab fa-instagram"></i></a>
                    <a href="#" style="width:36px;height:36px;border-radius:50%;background:rgba(255,255,255,0.08);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,0.6);text-decoration:none;transition:all 0.3s;"><i class="fab fa-twitter"></i></a>
                    <a href="#" style="width:36px;height:36px;border-radius:50%;background:rgba(255,255,255,0.08);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,0.6);text-decoration:none;transition:all 0.3s;"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div>
                <h4>Quick Links</h4>
                <div style="display:flex;flex-direction:column;gap:0.7rem;">
                    <a href="#home">Home</a>
                    <a href="#destinations">Destinations</a>
                    <a href="#packages">Tour Packages</a>
                    <a href="#about">About Us</a>
                    <a href="#contact">Contact</a>
                </div>
            </div>
            <div>
                <h4>Popular Destinations</h4>
                <div style="display:flex;flex-direction:column;gap:0.7rem;">
                    <a href="#">Paris, France</a>
                    <a href="#">Bali, Indonesia</a>
                    <a href="#">Maldives</a>
                    <a href="#">Tokyo, Japan</a>
                    <a href="#">Santorini, Greece</a>
                </div>
            </div>
            <div>
                <h4>Newsletter</h4>
                <p style="font-size:0.85rem;line-height:1.7;margin-bottom:1rem;">Subscribe to get special offers and travel inspiration.</p>
                <form style="display:flex;" onsubmit="event.preventDefault();alert('Thank you for subscribing!');">
                    <input type="email" placeholder="Your email" style="width:100%;padding:0.75rem 1rem;border-radius:10px 0 0 10px;border:none;font-size:0.85rem;" required>
                    <button type="submit" style="background:var(--yellow);color:var(--navy);padding:0.75rem 1.2rem;border:none;border-radius:0 10px 10px 0;font-weight:600;cursor:pointer;"><i class="fas fa-arrow-right"></i></button>
                </form>
            </div>
        </div>
        <hr style="border-color:rgba(255,255,255,0.08);margin:2rem 0;">
        <div class="flex flex-col sm:flex-row items-center justify-between pb-6" style="gap:1rem;">
            <p style="font-size:0.82rem;">&copy; {{ date('Y') }} AMEGA Travels. All rights reserved.</p>
            <div style="display:flex;gap:1.5rem;">
                <a href="#" style="font-size:0.82rem;">Privacy Policy</a>
                <a href="#" style="font-size:0.82rem;">Terms of Service</a>
                <a href="#" style="font-size:0.82rem;">Cookie Policy</a>
            </div>
        </div>
    </div>
</footer>

<button class="chat-btn" id="chatBtn" onclick="toggleChat()"><i class="fas fa-comment-dots" style="pointer-events:none;font-size:1.1rem;"></i> Chat with us</button>

<div class="chat-widget" id="chatWidget">
    <div class="chat-header">
        <div class="chat-avatar"><i class="fas fa-robot"></i></div>
        <div class="chat-info">
            <h4>AMEGA AI Assistant</h4>
            <span><span class="dot"></span> Online</span>
        </div>
        <button class="chat-close" onclick="toggleChat()"><i class="fas fa-times"></i></button>
    </div>
    <div class="chat-messages" id="chatMessages">
        <div class="msg bot">Hello! I'm AMEGA's AI assistant. Ask me about our tours, services, or anything travel-related!</div>
    </div>
    <div class="chat-input-wrap">
        <input type="text" id="chatInput" placeholder="Type a message..." onkeydown="if(event.key==='Enter')sendChatMsg()">
        <button class="chat-send-btn" onclick="sendChatMsg()"><i class="fas fa-paper-plane"></i></button>
    </div>
</div>

<div class="modal-overlay" id="previewModal" onclick="if(event.target===this)closePreview()">
    <div class="modal-content">
        <div class="modal-content-wrap">
            <button class="modal-close" onclick="closePreview()"><i class="fas fa-times"></i></button>
            <img id="modalImage" src="" alt="">
        </div>
        <div class="modal-body">
            <h2 id="modalTitle"></h2>
            <div class="modal-location" id="modalLocation"></div>
            <p id="modalDesc"></p>
            <a href="#" class="btn-primary" style="background:var(--navy);color:white;box-shadow:none;"><i class="fas fa-info-circle mr-2"></i> View Tour Details</a>
        </div>
    </div>
</div>

<script>
    const navbar = document.getElementById('navbar');
    const menuToggle = document.getElementById('menuToggle');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 80) { navbar.classList.add('scrolled'); menuToggle.style.color = '#333'; }
        else { navbar.classList.remove('scrolled'); menuToggle.style.color = 'white'; }
    });
    function toggleMenu() { document.getElementById('mobileMenu').classList.toggle('open'); document.getElementById('mobileOverlay').classList.toggle('open'); }
    document.querySelectorAll('.mobile-menu a').forEach(l => l.addEventListener('click', () => { document.getElementById('mobileMenu').classList.remove('open'); document.getElementById('mobileOverlay').classList.remove('open'); }));
    const observer = new IntersectionObserver((entries) => { entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); }); }, { threshold: 0.1 });
    document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));
    document.querySelectorAll('a[href^="#"]').forEach(anchor => { anchor.addEventListener('click', function(e) { e.preventDefault(); const t = document.querySelector(this.getAttribute('href')); if (t) t.scrollIntoView({ behavior: 'smooth', block: 'start' }); }); });
    function switchTab(tab) {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.dest-grid').forEach(g => g.classList.remove('active'));
        document.querySelector(`.tab-btn[onclick*="'${tab}'"]`).classList.add('active');
        document.getElementById(`grid-${tab}`).classList.add('active');
    }
    document.querySelectorAll('.destination-card').forEach(card => {
        card.addEventListener('click', function() {
            const img = this.querySelector('img').src;
            const title = this.querySelector('h3').textContent.trim();
            const desc = this.querySelector('p').textContent.trim();
            document.getElementById('modalImage').src = img;
            document.getElementById('modalTitle').textContent = title;
            document.getElementById('modalLocation').innerHTML = '<i class="fas fa-location-dot mr-1" style="color:var(--navy);"></i> ' + title;
            document.getElementById('modalDesc').textContent = desc;
            document.getElementById('previewModal').classList.add('open');
            document.body.style.overflow = 'hidden';
        });
    });
    function closePreview() {
        document.getElementById('previewModal').classList.remove('open');
        document.body.style.overflow = '';
    }
    document.addEventListener('keydown', function(e) { if (e.key === 'Escape') closePreview(); });
    function switchAboutTab(tab) {
        document.querySelectorAll('.about-tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.about-tab-content').forEach(c => c.classList.remove('active'));
        document.querySelector(`.about-tab-btn[onclick*="'${tab}'"]`).classList.add('active');
        document.getElementById(`about-${tab}`).classList.add('active');
    }
    function toggleChat() { document.getElementById('chatWidget').classList.toggle('open'); }
    function addMessage(text, type) {
        const el = document.createElement('div');
        el.className = 'msg ' + type;
        el.textContent = text;
        document.getElementById('chatMessages').appendChild(el);
        document.getElementById('chatMessages').scrollTop = document.getElementById('chatMessages').scrollHeight;
    }
    function showTyping() {
        const el = document.createElement('div');
        el.className = 'msg bot typing-msg';
        el.innerHTML = '<div class="typing"><span></span><span></span><span></span></div>';
        document.getElementById('chatMessages').appendChild(el);
        document.getElementById('chatMessages').scrollTop = document.getElementById('chatMessages').scrollHeight;
        return el;
    }
    const responses = [
        { keywords: ['hello', 'hi', 'hey', 'good morning', 'good evening'], reply: 'Hello! How can I assist you with your travel plans today? You can ask about tours, visa assistance, flight bookings, and more!' },
        { keywords: ['tour', 'package', 'destination', 'travel'], reply: 'We offer amazing tour packages! Check out our Featured Destinations section for International and Local tours. Which type are you interested in?' },
        { keywords: ['visa', 'passport', 'immigration'], reply: 'We provide full visa assistance services! Our team handles tourist, business, and transit visas. Would you like to know more about the requirements?' },
        { keywords: ['flight', 'plane', 'airfare', 'airline'], reply: 'We offer competitive flight bookings for both domestic and international routes. Let us know your preferred destination and dates!' },
        { keywords: ['hotel', 'accommodation', 'stay', 'resort'], reply: 'We can book accommodations from budget-friendly hotels to luxury resorts. What type of stay are you looking for?' },
        { keywords: ['price', 'cost', 'rate', 'how much', 'promo', 'discount'], reply: 'Our packages are competitively priced! We regularly have promos and discounts. Which tour package are you interested in?' },
        { keywords: ['contact', 'phone', 'email', 'address', 'office', 'location'], reply: 'You can reach us through our Contact section below, or visit our office. We\'d love to help you plan your next trip!' },
        { keywords: ['insurance', 'travel insurance', 'coverage'], reply: 'We offer comprehensive travel insurance covering medical emergencies, trip cancellations, and lost baggage. Your safety is our priority!' },
        { keywords: ['guide', 'tour guide', 'local guide'], reply: 'Our professional multilingual tour guides provide immersive experiences. They know the best spots and local secrets!' },
        { keywords: ['mt. pinatubo', 'pinatubo', 'crater'], reply: 'Mt. Pinatubo is one of our most popular tours! Enjoy a 4x4 adventure trek to the stunning crater lake. Check our Popular Experiences section!' },
        { keywords: ['puning', 'hot spring', 'sand spa'], reply: 'Puning Hot Spring offers a unique volcanic sand spa and relaxing hot spring pools. A perfect getaway! Check it out in our Popular Experiences section.' },
        { keywords: ['boracay', 'beach'], reply: 'Boracay is a tropical paradise with white sand beaches and crystal-clear waters. We have great Boracay tour packages available!' },
        { keywords: ['thank', 'thanks'], reply: 'You\'re welcome! If you have more questions, feel free to ask. Happy travels with AMEGA!' },
        { keywords: ['bye', 'goodbye', 'see you'], reply: 'Goodbye! Thank you for chatting with AMEGA. We hope to help you plan your next adventure soon!' },
    ];
    function getBotReply(msg) {
        const lower = msg.toLowerCase();
        for (const r of responses) {
            for (const kw of r.keywords) {
                if (lower.includes(kw)) return r.reply;
            }
        }
        return 'Thank you for your message! Our team will get back to you shortly. For immediate assistance, please visit our Contact section or call us directly.';
    }
    function sendChatMsg() {
        const input = document.getElementById('chatInput');
        const text = input.value.trim();
        if (!text) return;
        addMessage(text, 'user');
        input.value = '';
        const typing = showTyping();
        setTimeout(() => {
            typing.remove();
            const reply = getBotReply(text);
            addMessage(reply, 'bot');
        }, 800 + Math.random() * 800);
    }

    // --- Booking Modal ---
    function openBookModal(packageName) {
        document.getElementById('bookPackageName').value = packageName;
        document.getElementById('bookModal').classList.add('open');
        document.getElementById('modalOverlay').classList.add('open');
    }

    function closeBookModal() {
        document.getElementById('bookModal').classList.remove('open');
        document.getElementById('modalOverlay').classList.remove('open');
    }

    function submitBooking(event) {
        event.preventDefault();
        const form = event.target;
        const formData = new FormData(form);
        const name = formData.get('name');
        const email = formData.get('email');
        const phone = formData.get('phone');
        const packageName = formData.get('package');
        const message = formData.get('message');
        
        // Here you would typically send this to your backend/email
        // For now, show a success message and close
        alert('Thank you ' + name + '! We have received your booking request for ' + packageName + '. Our team will contact you at ' + email + ' within 24 hours.');
        closeBookModal();
        form.reset();
    }
</script>

<!-- Booking Modal -->
<div class="modal-overlay" id="modalOverlay" onclick="closeBookModal()"></div>
<div class="booking-modal" id="bookModal">
    <div class="modal-content">
        <button type="button" class="modal-close" onclick="closeBookModal()">&times;</button>
        <div class="modal-header">
            <i class="fas fa-suitcase-rolling" style="font-size:2rem;color:var(--yellow);"></i>
            <h2>Book Your Tour Package</h2>
            <p>Fill in the details below and we'll get back to you with a confirmed booking.</p>
        </div>
        <form onsubmit="submitBooking(event)" class="booking-form">
            <input type="hidden" name="package" id="bookPackageName" value="">
            
            <div class="form-group">
                <label for="bookName">Full Name</label>
                <input type="text" name="name" id="bookName" placeholder="Your full name" required>
            </div>
            
            <div class="form-group">
                <label for="bookEmail">Email Address</label>
                <input type="email" name="email" id="bookEmail" placeholder="your@email.com" required>
            </div>
            
            <div class="form-group">
                <label for="bookPhone">Phone Number</label>
                <input type="tel" name="phone" id="bookPhone" placeholder="+63 XXX XXX XXXX" required>
            </div>
            
            <div class="form-group">
                <label for="bookGuests">Number of Guests</label>
                <select name="guests" id="bookGuests" required>
                    <option value="">Select number of guests</option>
                    <option value="1">1 (Solo)</option>
                    <option value="2">2 (Couple)</option>
                    <option value="3">3 (Small Group)</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                    <option value="6+">6 or more</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="bookDate">Preferred Date</label>
                <input type="date" name="date" id="bookDate" required>
            </div>
            
            <div class="form-group">
                <label for="bookMessage">Special Requests / Notes</label>
                <textarea name="message" id="bookMessage" rows="3" placeholder="Any special requests, dietary needs, or questions..."></textarea>
            </div>
            
            <button type="submit" class="btn-primary" style="width:100%;">
                <i class="fas fa-paper-plane mr-2"></i> Submit Booking Request
            </button>
        </form>
    </div>
</div>

<style>
/* --- Booking Modal Styles --- */
.modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.6);
    z-index: 2000;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.3s;
}
.modal-overlay.open { opacity: 1; pointer-events: all; }

.booking-modal {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) scale(0.9);
    background: white;
    z-index: 2001;
    max-width: 520px;
    width: 90%;
    max-height: 90vh;
    overflow-y: auto;
    border-radius: 16px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.25);
    opacity: 0;
    pointer-events: none;
    transition: all 0.3s;
    padding: 0;
}
.booking-modal.open {
    opacity: 1;
    pointer-events: all;
    transform: translate(-50%, -50%) scale(1);
}

.modal-content { padding: 2rem 2.5rem; position: relative; }

.modal-close {
    position: absolute;
    top: 1rem;
    right: 1.5rem;
    background: none;
    border: none;
    font-size: 2rem;
    cursor: pointer;
    color: #9ca3af;
    line-height: 1;
    transition: color 0.2s;
}
.modal-close:hover { color: #333; }

.modal-header {
    text-align: center;
    margin-bottom: 1.5rem;
}
.modal-header h2 {
    font-size: 1.4rem;
    margin: 0.75rem 0 0.25rem;
    color: var(--navy);
}
.modal-header p {
    font-size: 0.9rem;
    color: #6b7280;
    margin: 0;
}

.booking-form { }
.booking-form .form-group {
    margin-bottom: 1rem;
}
.booking-form label {
    display: block;
    font-weight: 600;
    font-size: 0.85rem;
    margin-bottom: 0.3rem;
    color: var(--navy);
}
.booking-form input,
.booking-form select,
.booking-form textarea {
    width: 100%;
    padding: 0.7rem 0.9rem;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 0.9rem;
    font-family: inherit;
    box-sizing: border-box;
    transition: border-color 0.2s;
}
.booking-form input:focus,
.booking-form select:focus,
.booking-form textarea:focus {
    outline: none;
    border-color: var(--yellow);
    box-shadow: 0 0 0 3px rgba(251,191,36,0.15);
}
.booking-form textarea { resize: vertical; }
</style>

</body>
</html>
