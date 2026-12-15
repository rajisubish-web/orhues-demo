<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>Orhues — We'll be back shortly</title>
    <link rel="icon" href="/favicon.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Caslon+Text:wght@400;700&family=Manrope:wght@400;600&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; }

        html, body {
            margin: 0;
            padding: 0;
            min-height: 100%;
        }

        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100svh;
            padding: 48px 20px;
            background: #fcf9f5;
            color: #1c1c1a;
            font-family: 'Manrope', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        .panel {
            width: 100%;
            max-width: 520px;
            text-align: center;
        }

        .logo {
            width: 132px;
            height: auto;
            margin: 0 auto 40px;
            display: block;
        }

        .rule {
            width: 48px;
            height: 1px;
            margin: 0 auto 32px;
            border: 0;
            background: #dcc1b1;
        }

        h1 {
            margin: 0 0 16px;
            font-family: 'Libre Caslon Text', Georgia, serif;
            font-weight: 400;
            font-size: 32px;
            line-height: 1.25;
            letter-spacing: -0.01em;
            color: #1c1c1a;
        }

        p {
            margin: 0 auto;
            max-width: 42ch;
            font-size: 16px;
            line-height: 1.7;
            color: #564337;
        }

        .contact-label {
            max-width: none;
            margin: 40px auto 18px;
            text-align: center;
            font-size: 13px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #897365;
        }

        .contact-actions {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
        }

        .contact-actions a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 52px;
            height: 52px;
            border-radius: 50%;
            border: 1px solid #dcc1b1;
            background: #ffffff;
            color: #944a00;
            text-decoration: none;
            transition: background-color .2s ease, border-color .2s ease, color .2s ease;
        }

        .contact-actions a:hover,
        .contact-actions a:focus-visible {
            background: #944a00;
            border-color: #944a00;
            color: #ffffff;
        }

        .contact-actions svg {
            width: 22px;
            height: 22px;
            display: block;
            fill: currentColor;
        }

        @media (max-width: 480px) {
            .logo { width: 108px; margin-bottom: 32px; }
            h1 { font-size: 26px; }
            p { font-size: 15px; }
            .contact-actions a { width: 48px; height: 48px; }
        }
    </style>
</head>
<body>
    <main class="panel">
        <img class="logo" src="/assets/images/orhues-logo.webp" width="400" height="391" alt="Orhues">

        <hr class="rule">

        <h1>We&rsquo;ll be back shortly</h1>

        <p>Our site is undergoing scheduled maintenance. Thank you for your patience &mdash; please check back in a little while.</p>

        <p class="contact-label">Reach us at</p>

        <div class="contact-actions">
            <a href="tel:+918089964529" aria-label="Call us on +91 80899 64529" title="Call +91 80899 64529">
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                    <path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.24 11.4 11.4 0 0 0 3.6.58 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1 11.4 11.4 0 0 0 .58 3.6 1 1 0 0 1-.25 1l-2.23 2.2z"/>
                </svg>
            </a>

            <a href="https://wa.me/918089964529" target="_blank" rel="noopener" aria-label="Message us on WhatsApp at +91 80899 64529" title="WhatsApp +91 80899 64529">
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                    <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.28-1.38a9.9 9.9 0 0 0 4.76 1.21h.01c5.46 0 9.91-4.45 9.91-9.91a9.85 9.85 0 0 0-2.9-7.01A9.85 9.85 0 0 0 12.04 2zm0 18.15h-.01a8.23 8.23 0 0 1-4.19-1.15l-.3-.18-3.12.82.83-3.05-.2-.31a8.2 8.2 0 0 1-1.26-4.37c0-4.54 3.7-8.24 8.25-8.24a8.2 8.2 0 0 1 5.83 2.42 8.19 8.19 0 0 1 2.41 5.83c0 4.54-3.7 8.23-8.24 8.23zm4.52-6.17c-.25-.12-1.47-.72-1.69-.81-.23-.08-.39-.12-.56.13-.16.24-.64.8-.79.97-.14.16-.29.18-.54.06-.25-.13-1.05-.39-1.99-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.01-.38.11-.5.11-.11.25-.29.37-.44.13-.15.17-.25.25-.41.08-.17.04-.31-.02-.44-.06-.12-.56-1.35-.77-1.84-.2-.48-.4-.42-.56-.43h-.47c-.17 0-.44.06-.67.31-.23.25-.87.85-.87 2.07s.9 2.4 1.02 2.56c.12.17 1.76 2.69 4.26 3.77.6.26 1.06.41 1.42.53.6.19 1.14.16 1.57.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.08.14-1.18-.06-.11-.22-.17-.47-.29z"/>
                </svg>
            </a>
        </div>
    </main>
</body>
</html>
