<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QA Automation Console - Laravel Blog API</title>
    <meta name="description" content="QA Automation Console untuk pengujian E2E browser testing dengan Selenium WebDriver pada Laravel Blog API.">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Inter:wght@300;400;500;600;700;800;900&family=Playfair+Display:ital,wght@0,700;0,800;1,700&display=swap" rel="stylesheet">
    
    <style>
        /* ============================================
           DESIGN TOKENS — Warm Neutral Palette
           ============================================ */
        :root {
            /* Surface & Background */
            --color-bg: #f5f2ec;
            --color-bg-warm: #ece8e1;
            --color-surface: #ffffff;
            --color-surface-elevated: #faf9f7;
            --color-surface-sunken: #e8e4dc;
            
            /* Text */
            --color-ink: #1a1714;
            --color-ink-secondary: #54504a;
            --color-ink-muted: #908a80;
            --color-ink-faint: #c4bfb6;
            
            /* Accent: Deep Teal */
            --color-accent: #1a7a6d;
            --color-accent-hover: #15665b;
            --color-accent-light: #e6f5f2;
            --color-accent-subtle: rgba(26, 122, 109, 0.08);
            
            /* Secondary: Warm Amber */
            --color-warm: #bf6b28;
            --color-warm-light: #fef3e8;
            --color-warm-subtle: rgba(200, 112, 42, 0.08);
            
            /* Decorative */
            --color-clay: #a0654a;
            --color-sage: #7a9a85;
            
            /* Status */
            --color-success: #2d8f5e;
            --color-success-light: #e8f5ee;
            --color-error: #c4453e;
            --color-error-light: #fdecea;
            --color-warning: #c8702a;
            --color-info: #3b7fbf;
            --color-info-light: #eaf2fa;
            
            /* Terminal */
            --color-terminal-bg: #1c1a17;
            --color-terminal-surface: #252320;
            --color-terminal-text: #d4cfc6;
            --color-terminal-accent: #7ec9a0;
            --color-terminal-dim: #6b665c;
            
            /* Layout */
            --radius-sm: 6px;
            --radius-md: 10px;
            --radius-lg: 16px;
            --radius-xl: 20px;
            --shadow-sm: 0 1px 3px rgba(26, 23, 20, 0.05), 0 1px 2px rgba(26, 23, 20, 0.04);
            --shadow-md: 0 4px 14px rgba(26, 23, 20, 0.07), 0 2px 4px rgba(26, 23, 20, 0.04);
            --shadow-lg: 0 12px 32px rgba(26, 23, 20, 0.09), 0 4px 8px rgba(26, 23, 20, 0.04);
            --shadow-xl: 0 24px 56px rgba(26, 23, 20, 0.12), 0 8px 16px rgba(26, 23, 20, 0.05);
            
            --transition-fast: 0.15s cubic-bezier(0.4, 0, 0.2, 1);
            --transition-smooth: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --transition-spring: 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        /* ============================================
           RESET & BASE
           ============================================ */
        html {
            scroll-behavior: smooth;
            scroll-padding-top: 96px; /* Offset sticky header (64px) + breathing room */
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        /* Prevent elements from being hidden under the sticky header when focused/scrolled */
        .card, 
        .post-card, 
        .terminal-box, 
        .posts-panel, 
        .comments-section,
        .inline-edit-box,
        .form-input,
        form, 
        input, 
        textarea, 
        select {
            scroll-margin-top: 96px;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--color-bg);
            background-image: 
                radial-gradient(ellipse 80% 50% at 50% -10%, rgba(26, 122, 109, 0.04) 0%, transparent 60%),
                radial-gradient(ellipse 60% 40% at 90% 80%, rgba(191, 107, 40, 0.03) 0%, transparent 50%);
            background-attachment: fixed;
            color: var(--color-ink);
            min-height: 100vh;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Subtle grain texture overlay */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            opacity: 0.02;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 9999;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 7px; height: 7px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb {
            background: var(--color-ink-faint);
            border-radius: 99px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: var(--color-ink-muted);
        }

        /* ============================================
           HEADER
           ============================================ */
        .header {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px) saturate(180%);
            -webkit-backdrop-filter: blur(16px) saturate(180%);
            border-bottom: 1px solid var(--color-surface-sunken);
            padding: 0 2rem;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-inner {
            max-width: 1360px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 64px;
            gap: 1rem;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .brand-icon {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, var(--color-accent) 0%, #1a8a7a 100%);
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform var(--transition-fast), box-shadow var(--transition-fast);
            box-shadow: 0 2px 8px rgba(26, 122, 109, 0.2);
        }

        .brand-icon:hover {
            transform: rotate(-4deg) scale(1.08);
            box-shadow: 0 4px 14px rgba(26, 122, 109, 0.3);
        }

        .brand-icon svg {
            width: 20px;
            height: 20px;
            color: #fff;
        }

        .brand-text h1 {
            font-size: 0.82rem;
            font-weight: 800;
            letter-spacing: 0.06em;
            color: var(--color-ink);
            text-transform: uppercase;
        }

        .brand-text p {
            font-size: 0.65rem;
            color: var(--color-ink-muted);
            font-weight: 600;
            letter-spacing: 0.02em;
            margin-top: -1px;
        }

        .user-meta-block {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .practitioner-badge {
            text-align: right;
            padding-right: 1rem;
            border-right: 1px solid var(--color-surface-sunken);
        }

        .practitioner-badge .label {
            font-size: 0.6rem;
            color: var(--color-ink-muted);
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 0.05em;
        }

        .practitioner-badge .name {
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--color-ink);
        }

        .practitioner-badge .nim {
            font-size: 0.7rem;
            color: var(--color-ink-secondary);
            font-family: 'DM Mono', monospace;
        }

        /* Session Badge */
        .session-badge {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--color-surface-elevated);
            border: 1px solid var(--color-surface-sunken);
            padding: 0.45rem 0.9rem;
            border-radius: 99px;
            transition: var(--transition-smooth);
        }

        .session-badge.logged-in {
            background: var(--color-success-light);
            border-color: rgba(45, 143, 94, 0.2);
        }

        .session-badge .pulse-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--color-ink-muted);
            animation: pulse-ring 2.5s ease-in-out infinite;
        }

        .session-badge.logged-in .pulse-dot {
            background: var(--color-success);
        }

        .session-badge span {
            font-family: 'DM Mono', monospace;
            font-size: 0.7rem;
            font-weight: 500;
            color: var(--color-ink-secondary);
            letter-spacing: 0.03em;
            text-transform: uppercase;
        }

        .session-badge.logged-in span {
            color: var(--color-success);
        }

        @media (max-width: 768px) {
            .header { padding: 0 1rem; }
            .header-inner { flex-wrap: wrap; height: auto; padding: 0.75rem 0; }
            .practitioner-badge { display: none; }
            .user-meta-block { gap: 0.5rem; }
        }

        /* ============================================
           PAGE LAYOUT
           ============================================ */
        .page-wrapper {
            max-width: 1360px;
            width: 100%;
            margin: 0 auto;
            padding: 2rem;
        }

        @media (max-width: 640px) {
            .page-wrapper { padding: 1rem; }
        }

        /* Hero */
        .hero {
            display: grid;
            grid-template-columns: 1fr auto;
            align-items: end;
            gap: 2rem;
            padding: 2.5rem 0 2rem;
            margin-bottom: 0.5rem;
            border-bottom: 1px solid var(--color-surface-sunken);
            position: relative;
        }

        /* Decorative accent bar */
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 48px;
            height: 3px;
            background: linear-gradient(90deg, var(--color-accent) 0%, var(--color-sage) 100%);
            border-radius: 2px;
        }

        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.1rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--color-ink);
            line-height: 1.2;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .hero-title .emoji-icon {
            display: inline-flex;
            background: linear-gradient(135deg, var(--color-accent-light) 0%, #daf0ed 100%);
            width: 44px;
            height: 44px;
            border-radius: var(--radius-md);
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(26, 122, 109, 0.1);
        }

        .hero-desc {
            font-size: 0.9rem;
            color: var(--color-ink-secondary);
            max-width: 640px;
            line-height: 1.7;
            margin-top: 0.6rem;
        }

        .env-tag {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            background: var(--color-success-light);
            border: 1px solid rgba(45, 143, 94, 0.15);
            padding: 0.4rem 0.85rem;
            border-radius: 99px;
            font-family: 'DM Mono', monospace;
            font-size: 0.7rem;
            font-weight: 500;
            color: var(--color-success);
            white-space: nowrap;
            align-self: flex-end;
        }

        .env-tag .pulse-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--color-success);
            animation: pulse-ring 2s infinite;
        }

        @media (max-width: 768px) {
            .hero {
                grid-template-columns: 1fr;
                gap: 1rem;
                padding: 1.5rem 0;
            }
            .hero-title { font-size: 1.5rem; }
        }

        /* Main Grid */
        .layout-grid {
            display: grid;
            grid-template-columns: 5fr 4fr;
            gap: 2rem;
            align-items: start;
            margin-top: 2rem;
            margin-bottom: 3rem;
        }

        @media (max-width: 1024px) {
            .layout-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
        }

        /* ============================================
           CARD SYSTEM
           ============================================ */
        .card {
            background: var(--color-surface);
            border: 1px solid var(--color-surface-sunken);
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: box-shadow var(--transition-smooth), border-color var(--transition-smooth), transform var(--transition-smooth);
        }

        .card:hover {
            box-shadow: var(--shadow-md);
            border-color: rgba(26, 122, 109, 0.15);
            transform: translateY(-1px);
        }

        .card-header-tabs {
            display: flex;
            border-bottom: 1px solid var(--color-surface-sunken);
            background: var(--color-surface-elevated);
        }

        .tab-button {
            flex: 1;
            background: none;
            border: none;
            color: var(--color-ink-muted);
            font-family: inherit;
            font-size: 0.82rem;
            font-weight: 600;
            padding: 0.95rem 1rem;
            cursor: pointer;
            transition: var(--transition-fast);
            position: relative;
        }

        .tab-button:hover {
            color: var(--color-ink-secondary);
            background: rgba(26, 23, 20, 0.02);
        }

        .tab-button.active {
            color: var(--color-accent);
        }

        .tab-button.active::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 12px;
            right: 12px;
            height: 2px;
            background: var(--color-accent);
            border-radius: 2px 2px 0 0;
        }

        .tab-button#tab-login.active {
            color: var(--color-warm);
        }

        .tab-button#tab-login.active::after {
            background: var(--color-warm);
        }

        .card-body {
            padding: 1.75rem;
        }

        .card-title {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--color-ink-muted);
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .card-title svg {
            color: var(--color-accent);
        }

        /* ============================================
           FORM CONTROLS
           ============================================ */
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.25rem;
            margin-bottom: 1.25rem;
        }

        @media (max-width: 640px) {
            .form-row { grid-template-columns: 1fr; gap: 1rem; }
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label {
            display: block;
            font-size: 0.72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--color-ink-secondary);
            margin-bottom: 0.45rem;
        }

        .form-input {
            width: 100%;
            background: var(--color-surface-elevated);
            border: 1.5px solid var(--color-surface-sunken);
            border-radius: var(--radius-md);
            padding: 0.7rem 0.9rem;
            color: var(--color-ink);
            font-family: inherit;
            font-size: 0.88rem;
            transition: border-color var(--transition-fast), box-shadow var(--transition-fast);
        }

        .form-input::placeholder {
            color: var(--color-ink-faint);
        }

        .form-input:focus {
            outline: none;
            border-color: var(--color-accent);
            box-shadow: 0 0 0 3px var(--color-accent-subtle);
            background: var(--color-surface);
        }

        textarea.form-input {
            resize: vertical;
            min-height: 110px;
            line-height: 1.6;
        }

        /* ============================================
           BUTTONS
           ============================================ */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            min-height: 44px;
            padding: 0.7rem 1.25rem;
            font-family: inherit;
            font-size: 0.82rem;
            font-weight: 600;
            border-radius: var(--radius-md);
            border: none;
            cursor: pointer;
            transition: var(--transition-fast);
            letter-spacing: 0.01em;
            gap: 0.4rem;
        }

        .btn:active {
            transform: scale(0.98);
        }

        .btn-emerald {
            background: linear-gradient(135deg, var(--color-accent) 0%, #1a8a7a 100%);
            color: #fff;
            box-shadow: 0 2px 8px rgba(26, 122, 109, 0.25);
        }

        .btn-emerald:hover {
            background: linear-gradient(135deg, var(--color-accent-hover) 0%, #178070 100%);
            box-shadow: 0 4px 16px rgba(26, 122, 109, 0.3);
            transform: translateY(-1px);
        }

        .btn-sky {
            background: linear-gradient(135deg, var(--color-warm) 0%, #d47a30 100%);
            color: #fff;
            box-shadow: 0 2px 8px rgba(191, 107, 40, 0.25);
        }

        .btn-sky:hover {
            background: linear-gradient(135deg, #b06025 0%, #c87028 100%);
            box-shadow: 0 4px 16px rgba(191, 107, 40, 0.3);
            transform: translateY(-1px);
        }

        .btn-outline {
            background: var(--color-surface);
            border: 1.5px solid var(--color-surface-sunken);
            color: var(--color-ink-secondary);
            width: auto;
            box-shadow: var(--shadow-sm);
        }

        .btn-outline:hover {
            border-color: var(--color-ink-faint);
            background: var(--color-surface-elevated);
        }

        .btn-red {
            background: var(--color-error-light);
            border: 1.5px solid rgba(196, 69, 62, 0.15);
            color: var(--color-error);
            width: auto;
        }

        .btn-red:hover {
            background: #fbd9d7;
            border-color: rgba(196, 69, 62, 0.3);
        }

        .btn-group {
            display: flex;
            gap: 0.75rem;
        }

        .btn-group .btn-grow {
            flex: 1;
        }

        /* ============================================
           SESSION TOOLBAR
           ============================================ */
        .session-panel {
            background: var(--color-success-light);
            border: 1px solid rgba(45, 143, 94, 0.15);
            border-radius: var(--radius-lg);
            padding: 1rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.75rem;
            margin-top: 1.5rem;
            animation: slide-up 0.35s ease;
        }

        .session-panel-status {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .session-panel-status .indicator-glow {
            width: 8px;
            height: 8px;
            background: var(--color-success);
            border-radius: 50%;
            animation: pulse-ring 1.8s infinite;
        }

        .session-panel-status h4 {
            font-size: 0.82rem;
            font-weight: 700;
            color: var(--color-ink);
        }

        .session-panel-status p {
            font-size: 0.7rem;
            color: var(--color-success);
            font-family: 'DM Mono', monospace;
            font-weight: 500;
            margin-top: 0.1rem;
        }

        /* ============================================
           TERMINAL CONSOLE
           ============================================ */
        .terminal-box {
            background: var(--color-terminal-bg);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: var(--radius-lg);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            height: 380px;
            box-shadow: var(--shadow-lg), 0 0 0 1px rgba(0,0,0,0.15);
            margin-bottom: 1.75rem;
            transition: box-shadow var(--transition-smooth);
        }

        .terminal-box:hover {
            box-shadow: var(--shadow-xl), 0 0 0 1px rgba(0,0,0,0.2);
        }

        .terminal-bar {
            background: var(--color-terminal-surface);
            border-bottom: 1px solid rgba(255,255,255,0.05);
            padding: 0.65rem 1.25rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .terminal-left {
            display: flex;
            align-items: center;
            gap: 0.85rem;
        }

        .terminal-window-buttons {
            display: flex;
            gap: 0.4rem;
        }

        .terminal-window-buttons span {
            width: 11px;
            height: 11px;
            border-radius: 50%;
            display: inline-block;
            transition: transform var(--transition-fast);
        }

        .terminal-window-buttons span:hover {
            transform: scale(1.2);
        }

        .terminal-window-buttons .t-red { background: #e8655a; }
        .terminal-window-buttons .t-yellow { background: #e5c04b; }
        .terminal-window-buttons .t-green { background: #5ec96f; }

        .terminal-tabs {
            display: flex;
            gap: 0.4rem;
            border-left: 1px solid rgba(255,255,255,0.06);
            padding-left: 0.85rem;
        }

        .terminal-tab-item {
            font-family: 'DM Mono', monospace;
            font-size: 0.68rem;
            color: var(--color-terminal-dim);
            font-weight: 500;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.07);
            padding: 0.2rem 0.65rem;
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            gap: 0.35rem;
        }

        .terminal-tab-item .active-indicator {
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: var(--color-terminal-accent);
        }

        .terminal-action-btn {
            background: none;
            border: none;
            color: var(--color-terminal-dim);
            font-family: 'DM Mono', monospace;
            font-size: 0.65rem;
            font-weight: 500;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            transition: color var(--transition-fast);
            padding: 0.3rem 0.5rem;
            border-radius: var(--radius-sm);
        }

        .terminal-action-btn:hover {
            color: var(--color-terminal-text);
            background: rgba(255,255,255,0.04);
        }

        .terminal-content {
            flex: 1;
            padding: 1.25rem;
            overflow-y: auto;
            font-family: 'DM Mono', monospace;
            font-size: 0.73rem;
            line-height: 1.7;
            color: var(--color-terminal-accent);
            background: var(--color-terminal-bg);
            text-align: left;
        }

        .terminal-output {
            white-space: pre-wrap;
            word-break: break-all;
        }

        /* ============================================
           POSTS PANEL
           ============================================ */
        .posts-panel {
            background: var(--color-surface);
            border: 1px solid var(--color-surface-sunken);
            border-radius: var(--radius-lg);
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            max-height: 780px;
            box-shadow: var(--shadow-sm);
            transition: box-shadow var(--transition-smooth);
        }

        .posts-panel:hover {
            box-shadow: var(--shadow-md);
        }

        .posts-panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.25rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid var(--color-surface-sunken);
        }

        .posts-panel-title {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--color-ink-muted);
            display: flex;
            align-items: center;
            gap: 0.45rem;
        }

        .posts-panel-title svg {
            color: var(--color-accent);
        }

        .posts-count-tag {
            font-size: 0.68rem;
            font-weight: 600;
            background: var(--color-accent-light);
            color: var(--color-accent);
            padding: 0.25rem 0.65rem;
            border-radius: 99px;
            font-family: 'DM Mono', monospace;
        }

        .posts-scroll-list {
            flex: 1;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 1rem;
            padding-right: 0.25rem;
        }

        /* Post Card */
        .post-card {
            background: var(--color-surface-elevated);
            border: 1px solid var(--color-surface-sunken);
            border-radius: var(--radius-md);
            padding: 1.25rem;
            transition: var(--transition-smooth);
            position: relative;
        }

        .post-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 3px;
            height: 0;
            background: var(--color-accent);
            border-radius: 0 0 2px 2px;
            transition: height var(--transition-smooth);
        }

        .post-card:hover {
            border-color: rgba(26, 122, 109, 0.15);
            box-shadow: var(--shadow-sm);
        }

        .post-card:hover::before {
            height: 100%;
        }

        .post-card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 0.75rem;
            margin-bottom: 0.5rem;
        }

        .post-card-header h4 {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--color-ink);
            line-height: 1.4;
        }

        .post-card-id {
            font-family: 'DM Mono', monospace;
            font-size: 0.6rem;
            background: var(--color-surface-sunken);
            color: var(--color-ink-muted);
            padding: 0.15rem 0.4rem;
            border-radius: var(--radius-sm);
            white-space: nowrap;
            font-weight: 500;
        }

        .post-card-body {
            font-size: 0.85rem;
            color: var(--color-ink-secondary);
            line-height: 1.6;
            margin-bottom: 1rem;
            word-break: break-word;
        }

        .post-card-footer {
            border-top: 1px solid var(--color-surface-sunken);
            padding-top: 0.75rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.75rem;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .post-card-author {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            background: var(--color-accent-subtle);
            color: var(--color-accent);
            padding: 0.25rem 0.6rem;
            border-radius: 99px;
            font-weight: 600;
            font-size: 0.72rem;
        }

        .post-actions-toolbar {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .post-action-btn-link {
            background: none;
            border: none;
            color: var(--color-accent);
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: var(--transition-fast);
            font-size: 0.72rem;
            padding: 0.2rem 0.4rem;
            border-radius: var(--radius-sm);
        }

        .post-action-btn-link:hover {
            color: var(--color-accent-hover);
            background: var(--color-accent-subtle);
        }

        .post-card-delete {
            background: none;
            border: none;
            color: var(--color-error);
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: var(--transition-fast);
            font-size: 0.72rem;
            padding: 0.2rem 0.4rem;
            border-radius: var(--radius-sm);
        }

        .post-card-delete:hover {
            background: var(--color-error-light);
        }

        /* Inline edit */
        .inline-edit-box {
            background: var(--color-surface);
            border: 1.5px solid var(--color-accent);
            border-radius: var(--radius-md);
            padding: 1rem;
            margin-bottom: 0.75rem;
            display: flex;
            flex-direction: column;
            gap: 0.6rem;
            animation: slide-up 0.3s ease;
        }

        .inline-edit-title-input {
            width: 100%;
            background: var(--color-surface-elevated);
            border: 1.5px solid var(--color-surface-sunken);
            border-radius: var(--radius-sm);
            padding: 0.5rem 0.7rem;
            color: var(--color-ink);
            font-family: inherit;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .inline-edit-title-input:focus,
        .inline-edit-body-input:focus {
            outline: none;
            border-color: var(--color-accent);
            box-shadow: 0 0 0 2px var(--color-accent-subtle);
        }

        .inline-edit-body-input {
            width: 100%;
            background: var(--color-surface-elevated);
            border: 1.5px solid var(--color-surface-sunken);
            border-radius: var(--radius-sm);
            padding: 0.5rem 0.7rem;
            color: var(--color-ink-secondary);
            font-family: inherit;
            font-size: 0.8rem;
            resize: vertical;
            min-height: 70px;
        }

        /* ============================================
           COMMENTS SECTION
           ============================================ */
        .comments-section {
            margin-top: 1rem;
            border-top: 1px dashed var(--color-surface-sunken);
            padding-top: 1rem;
            animation: slide-up 0.3s ease;
        }

        .comments-title {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--color-ink-muted);
            margin-bottom: 0.65rem;
            display: flex;
            align-items: center;
            gap: 0.35rem;
        }

        .comments-container-list {
            display: flex;
            flex-direction: column;
            gap: 0.6rem;
            max-height: 200px;
            overflow-y: auto;
            margin-bottom: 0.75rem;
            padding-right: 0.25rem;
        }

        .comment-item {
            background: var(--color-surface);
            border: 1px solid var(--color-surface-sunken);
            border-radius: var(--radius-sm);
            padding: 0.65rem 0.85rem;
            font-size: 0.8rem;
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
            transition: var(--transition-fast);
        }

        .comment-item:hover {
            border-color: var(--color-ink-faint);
        }

        .comment-item-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .comment-item-author {
            font-weight: 600;
            color: var(--color-accent);
            font-size: 0.72rem;
        }

        .comment-item-delete {
            background: none;
            border: none;
            color: var(--color-ink-faint);
            cursor: pointer;
            font-size: 0.7rem;
            transition: color var(--transition-fast);
            padding: 0.1rem 0.2rem;
            border-radius: var(--radius-sm);
        }

        .comment-item-delete:hover {
            color: var(--color-error);
            background: var(--color-error-light);
        }

        .comment-item-body {
            color: var(--color-ink-secondary);
            line-height: 1.5;
            word-break: break-word;
        }

        .comment-input-row {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }

        .comment-input-field {
            flex: 1;
            background: var(--color-surface-elevated);
            border: 1.5px solid var(--color-surface-sunken);
            border-radius: var(--radius-sm);
            padding: 0.45rem 0.7rem;
            color: var(--color-ink);
            font-family: inherit;
            font-size: 0.8rem;
            transition: border-color var(--transition-fast);
        }

        .comment-input-field:focus {
            outline: none;
            border-color: var(--color-accent);
            box-shadow: 0 0 0 2px var(--color-accent-subtle);
        }

        .btn-comment-submit {
            background: var(--color-accent);
            color: #fff;
            border: none;
            border-radius: var(--radius-sm);
            padding: 0.45rem 0.85rem;
            font-family: inherit;
            font-size: 0.72rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition-fast);
        }

        .btn-comment-submit:hover {
            background: var(--color-accent-hover);
        }

        /* ============================================
           LOADING / EMPTY STATES
           ============================================ */
        .state-container {
            text-align: center;
            padding: 3rem 2rem;
            color: var(--color-ink-muted);
            font-size: 0.85rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            background: var(--color-surface-elevated);
            border: 1px dashed var(--color-surface-sunken);
            border-radius: var(--radius-md);
            position: relative;
            overflow: hidden;
        }

        .state-container::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(26, 122, 109, 0.02) 0%, transparent 50%, rgba(191, 107, 40, 0.02) 100%);
            pointer-events: none;
        }

        .state-container svg {
            width: 40px;
            height: 40px;
            color: var(--color-ink-faint);
        }

        .loading-state {
            text-align: center;
            padding: 2rem;
            color: var(--color-ink-muted);
            font-size: 0.82rem;
        }

        @keyframes loading-shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }

        /* ============================================
           MODAL
           ============================================ */
        #confirm-modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(26, 23, 20, 0.35);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            padding: 1.5rem;
            opacity: 0;
            visibility: hidden;
            transition: opacity var(--transition-smooth), visibility var(--transition-smooth);
        }

        #confirm-modal-overlay.show {
            opacity: 1;
            visibility: visible;
        }

        .premium-modal-card {
            background: var(--color-surface);
            border: 1px solid var(--color-surface-sunken);
            border-radius: var(--radius-xl);
            width: 100%;
            max-width: 420px;
            box-shadow: var(--shadow-xl);
            transform: translateY(12px) scale(0.97);
            transition: transform var(--transition-spring);
            overflow: hidden;
            padding: 2rem;
            text-align: center;
            margin: auto;
        }

        #confirm-modal-overlay.show .premium-modal-card {
            transform: translateY(0) scale(1);
        }

        .modal-icon-badge {
            width: 56px;
            height: 56px;
            border-radius: var(--radius-lg);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.25rem;
            position: relative;
            background: var(--color-error-light);
            color: var(--color-error);
            margin: 0 auto 1.25rem;
        }

        .modal-icon-badge.type-warning {
            background: var(--color-warm-light);
            color: var(--color-warning);
        }

        .modal-icon-badge.type-info {
            background: var(--color-info-light);
            color: var(--color-info);
        }

        .modal-icon-badge.type-success {
            background: var(--color-success-light);
            color: var(--color-success);
        }

        .modal-badge-glow {
            display: none;
        }

        .modal-heading {
            font-size: 1.15rem;
            font-weight: 800;
            color: var(--color-ink);
            margin-bottom: 0.5rem;
            letter-spacing: -0.01em;
        }

        .modal-desc {
            font-size: 0.85rem;
            color: var(--color-ink-secondary);
            margin-bottom: 1.75rem;
            line-height: 1.6;
        }

        /* ============================================
           SECTION LABELS & DIVIDERS
           ============================================ */
        .section-label {
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--color-ink-faint);
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .section-label::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--color-surface-sunken);
        }

        /* ============================================
           FOOTER
           ============================================ */
        .page-footer {
            text-align: center;
            padding: 2.5rem 2rem;
            color: var(--color-ink-faint);
            font-size: 0.72rem;
            border-top: 1px solid var(--color-surface-sunken);
            position: relative;
        }

        .page-footer::before {
            content: '';
            position: absolute;
            top: -1px;
            left: 50%;
            transform: translateX(-50%);
            width: 48px;
            height: 2px;
            background: linear-gradient(90deg, var(--color-accent), var(--color-sage));
            border-radius: 2px;
        }

        .page-footer span {
            color: var(--color-ink-muted);
            font-weight: 600;
        }

        /* ============================================
           ANIMATIONS
           ============================================ */
        @keyframes pulse-ring {
            0% { transform: scale(0.95); opacity: 1; }
            50% { transform: scale(1.15); opacity: 0.6; }
            100% { transform: scale(0.95); opacity: 1; }
        }

        @keyframes slide-up {
            from { transform: translateY(10px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        @keyframes fade-in {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes gentle-float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-3px); }
        }

        /* Stagger entrance for cards */
        .left-col > *:nth-child(1) { animation: slide-up 0.5s ease both; animation-delay: 0.05s; }
        .left-col > *:nth-child(2) { animation: slide-up 0.5s ease both; animation-delay: 0.15s; }
        .left-col > *:nth-child(3) { animation: slide-up 0.5s ease both; animation-delay: 0.25s; }
        .right-col > *:nth-child(1) { animation: slide-up 0.5s ease both; animation-delay: 0.1s; }
        .right-col > *:nth-child(2) { animation: slide-up 0.5s ease both; animation-delay: 0.2s; }

        /* Focus ring for accessibility */
        .btn:focus-visible,
        .tab-button:focus-visible,
        .form-input:focus-visible {
            outline: 2px solid var(--color-accent);
            outline-offset: 2px;
        }

        /* Selection color */
        ::selection {
            background: rgba(26, 122, 109, 0.15);
            color: var(--color-ink);
        }

        /* Utilities */
        .hidden {
            display: none !important;
        }
    </style>
</head>
<body>

    <!-- Header Block -->
    <header class="header">
        <div class="header-inner">
            <div class="brand">
                <div class="brand-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <div class="brand-text">
                    <h1>INTEGRATIVE PROGRAMMING</h1>
                    <p>Automated QA Console · TI-4A Polines</p>
                </div>
            </div>
            
            <div class="user-meta-block">
                <div class="practitioner-badge">
                    <div class="label">Practitioner</div>
                    <div class="name">Rucirasatti Nariswana</div>
                    <div class="nim">NIM: 4.33.22.0.24</div>
                </div>
                
                <div id="session-badge-container" class="session-badge">
                    <span id="status-indicator-dot" class="pulse-dot"></span>
                    <span id="session-state">Status: Guest</span>
                </div>
            </div>
        </div>
    </header>

    <!-- Page Wrapper -->
    <div class="page-wrapper">
        
        <!-- Hero Section -->
        <section class="hero">
            <div>
                <h2 class="hero-title">
                    <span class="emoji-icon">🤖</span>
                    QA Browser Automation Center
                </h2>
                <p class="hero-desc">
                    Konsol antarmuka SPA untuk E2E Browser Testing dengan Selenium WebDriver.
                    Semua interaksi memicu Fetch API ke backend RESTful Laravel dan merekam respon JSON secara real-time.
                </p>
            </div>
            <div class="env-tag">
                <span class="pulse-dot"></span>
                <span>{{ app()->environment() }}</span>
            </div>
        </section>

        <!-- Main Layout Grid -->
        <div class="layout-grid">
            
            <!-- LEFT COLUMN: CONTROLS & FORMULIR -->
            <div class="left-col">
                
                <!-- Auth Card -->
                <section class="card" style="margin-bottom: 1.5rem;">
                    <div class="card-header-tabs">
                        <button id="tab-register" onclick="switchAuthTab('register')" class="tab-button active">
                            🆕 Register Akun Dummy
                        </button>
                        <button id="tab-login" onclick="switchAuthTab('login')" class="tab-button">
                            🔑 Login Sistem
                        </button>
                    </div>
                    
                    <div class="card-body">
                        <!-- REGISTER FORM -->
                        <form id="form-register" onsubmit="handleRegister(event)">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="name" class="form-label">Nama Lengkap</label>
                                    <input type="text" id="name" required placeholder="Masukkan nama..." class="form-input">
                                </div>
                                <div class="form-group">
                                    <label for="email" class="form-label">Alamat Email</label>
                                    <input type="email" id="email" required placeholder="name@example.test" class="form-input">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="password" class="form-label">Password (min. 8)</label>
                                    <input type="password" id="password" required placeholder="••••••••" class="form-input">
                                </div>
                                <div class="form-group">
                                    <label for="password-confirm" class="form-label">Konfirmasi Password</label>
                                    <input type="password" id="password-confirm" required placeholder="••••••••" class="form-input">
                                </div>
                            </div>
                            <div class="form-group" style="margin-top: 0.25rem;">
                                <button type="submit" id="register-button" class="btn btn-emerald">
                                    Daftarkan & Authenticate
                                </button>
                            </div>
                        </form>
                        
                        <!-- LOGIN FORM -->
                        <form id="form-login" onsubmit="handleLogin(event)" class="hidden">
                            <div class="form-group">
                                <label for="login-email" class="form-label">Alamat Email</label>
                                <input type="email" id="login-email" placeholder="name@example.test" class="form-input">
                            </div>
                            <div class="form-group">
                                <label for="login-password" class="form-label">Password</label>
                                <input type="password" id="login-password" placeholder="••••••••" class="form-input">
                            </div>
                            <div class="form-group" style="margin-top: 0.25rem;">
                                <button type="submit" id="login-button" class="btn btn-sky">
                                    Masuk ke Sistem
                                </button>
                            </div>
                        </form>
                    </div>
                </section>
                
                <!-- Blog Create Post Card -->
                <section class="card">
                    <div class="card-body">
                        <h3 class="card-title">
                            <svg xmlns="http://www.w3.org/2000/svg" style="width:15px;height:15px;display:inline;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Buat Blog Post Baru
                        </h3>
                        
                        <form id="form-create-post" onsubmit="handleCreatePost(event)">
                            <div class="form-group">
                                <label for="post-title" class="form-label">Judul Artikel</label>
                                <input type="text" id="post-title" placeholder="Ketikkan judul artikel..." class="form-input">
                            </div>
                            <div class="form-group">
                                <label for="post-body" class="form-label">Konten / Isi Artikel</label>
                                <textarea id="post-body" placeholder="Tuliskan isi artikel lengkap di sini..." class="form-input"></textarea>
                            </div>
                            
                            <div class="btn-group">
                                <button type="submit" id="create-post-button" class="btn btn-emerald btn-grow">
                                    📤 Posting Artikel
                                </button>
                                <button type="button" onclick="loadPosts()" class="btn btn-outline">
                                    🔄 Refresh
                                </button>
                            </div>
                        </form>
                    </div>
                </section>
                
                <!-- Active Session Toolbar -->
                <section id="auth-toolbar" class="hidden">
                    <div class="session-panel">
                        <div class="session-panel-status">
                            <div class="indicator-glow"></div>
                            <div>
                                <h4>Sesi Autentikasi Aktif</h4>
                                <p>Bearer Token Ter-inject ke REST API</p>
                            </div>
                        </div>
                        <button id="logout-button" onclick="handleLogout()" class="btn btn-red">
                            🚪 Keluar (Logout)
                        </button>
                    </div>
                </section>
                
            </div>
            
            <!-- RIGHT COLUMN: TERMINAL & DAFTAR POSTS -->
            <div class="right-col">
                
                <!-- IDE Response Terminal Console -->
                <section class="terminal-box">
                    <div class="terminal-bar">
                        <div class="terminal-left">
                            <div class="terminal-window-buttons">
                                <span class="t-red"></span>
                                <span class="t-yellow"></span>
                                <span class="t-green"></span>
                            </div>
                            <div class="terminal-tabs">
                                <div class="terminal-tab-item">
                                    <span class="active-indicator"></span>
                                    <span>api-response.json</span>
                                </div>
                            </div>
                        </div>
                        <button onclick="clearConsole()" class="terminal-action-btn">Clear Log</button>
                    </div>
                    
                    <div class="terminal-content">
                        <pre id="response-output" class="terminal-output">[SYSTEM]: Konsol log siap. Jalankan aksi pengujian untuk merekam respons JSON API secara real-time...</pre>
                    </div>
                </section>
                
                <!-- Stream Blog Posts Panel -->
                <section class="posts-panel">
                    <div class="posts-panel-header">
                        <h3 class="posts-panel-title">
                            <svg xmlns="http://www.w3.org/2000/svg" style="width:15px;height:15px;display:inline;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 4a2 2 0 00-2-2m-2 3h2a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4 12a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            Daftar Artikel API
                        </h3>
                        <span id="posts-count" class="posts-count-tag">0 posts</span>
                    </div>
                    
                    <!-- Posts Feed Container -->
                    <div id="posts-container" class="posts-scroll-list">
                        <div class="loading-state">Memuat daftar artikel...</div>
                    </div>
                </section>
                
            </div>
            
        </div>

        <!-- Footer -->
        <footer class="page-footer">
            Integrative Programming · <span>Polines TI-4A</span> · QA Automation Console · {{ date('Y') }}
        </footer>
    </div>

    <!-- Custom Confirm & Alert Modal Overlay -->
    <div id="confirm-modal-overlay" class="hidden">
        <div class="premium-modal-card">
            <div id="modal-icon-badge" class="modal-icon-badge">
                <div class="modal-badge-glow"></div>
                <div id="modal-icon-svg-container">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width:26px;height:26px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
            </div>
            <h4 id="confirm-modal-title" class="modal-heading">Konfirmasi Hapus</h4>
            <p id="confirm-modal-message" class="modal-desc">Apakah Anda yakin ingin menghapus data ini? Tindakan ini bersifat permanen.</p>
            <div class="btn-group" id="modal-btn-group">
                <button id="btn-confirm-cancel" onclick="closeConfirmModal()" class="btn btn-outline" style="min-height:42px; font-size:0.8rem; flex: 1;">Batal</button>
                <button id="btn-confirm-ok" class="btn btn-red btn-grow" style="min-height:42px; font-size:0.8rem; flex: 1; background: var(--color-error); color:#fff; border: none;">Ya, Hapus</button>
            </div>
        </div>
    </div>

    <!-- AJAX Single Page Application (SPA) Engine -->
    <script>
        // Sanctum Bearer token kept strictly in browser memory
        window.bearerToken = null;
        window.activeUser = null;
        
        // Print logs to the custom IDE terminal
        function logConsole(source, data) {
            const consoleOutput = document.getElementById('response-output');
            const now = new Date().toLocaleTimeString();
            let text = `\n[${now}] [${source}]:\n`;
            
            if (typeof data === 'object') {
                text += JSON.stringify(data, null, 2);
            } else {
                text += data;
            }
            
            consoleOutput.textContent += text;
            // Smoothly auto scroll to bottom
            consoleOutput.parentElement.scrollTop = consoleOutput.parentElement.scrollHeight;
        }
        
        // Clear terminal output
        function clearConsole() {
            document.getElementById('response-output').textContent = '[SYSTEM]: Terminal log dibersihkan.';
        }
        
        // Premium Reusable custom Confirm & Alert Modal Engine
        function showCustomModal({ title, message, type = 'warning', confirmLabel = 'Ya, Hapus', cancelLabel = 'Batal', showCancel = true, onConfirm }) {
            const overlay = document.getElementById('confirm-modal-overlay');
            const titleEl = document.getElementById('confirm-modal-title');
            const messageEl = document.getElementById('confirm-modal-message');
            const iconBadge = document.getElementById('modal-icon-badge');
            const svgContainer = document.getElementById('modal-icon-svg-container');
            const cancelBtn = document.getElementById('btn-confirm-cancel');
            const okBtn = document.getElementById('btn-confirm-ok');
            
            // Set text content
            titleEl.textContent = title;
            messageEl.textContent = message;
            
            // Set Icon Badge class & SVG Content based on type
            iconBadge.className = 'modal-icon-badge'; // reset
            if (type === 'warning') {
                iconBadge.classList.add('type-warning');
                svgContainer.innerHTML = `
                    <svg xmlns="http://www.w3.org/2000/svg" style="width:26px;height:26px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                `;
                okBtn.className = 'btn btn-red btn-grow';
                okBtn.style.background = 'var(--color-error)';
                okBtn.style.color = '#fff';
                okBtn.style.border = 'none';
            } else if (type === 'success') {
                iconBadge.classList.add('type-success');
                svgContainer.innerHTML = `
                    <svg xmlns="http://www.w3.org/2000/svg" style="width:26px;height:26px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                `;
                okBtn.className = 'btn btn-emerald btn-grow';
                okBtn.style.background = 'var(--color-accent)';
                okBtn.style.color = '#fff';
                okBtn.style.border = 'none';
            } else {
                iconBadge.classList.add('type-info');
                svgContainer.innerHTML = `
                    <svg xmlns="http://www.w3.org/2000/svg" style="width:26px;height:26px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                `;
                okBtn.className = 'btn btn-sky btn-grow';
                okBtn.style.background = 'var(--color-warm)';
                okBtn.style.color = '#fff';
                okBtn.style.border = 'none';
            }
            
            // Set buttons text & visibility
            okBtn.textContent = confirmLabel;
            cancelBtn.textContent = cancelLabel;
            
            if (showCancel) {
                cancelBtn.classList.remove('hidden');
            } else {
                cancelBtn.classList.add('hidden');
            }
            
            // Show overlay & trigger animation
            overlay.classList.remove('hidden');
            // Force a reflow
            overlay.offsetHeight; 
            overlay.classList.add('show');
            
            // Bind OK button handler
            okBtn.onclick = function() {
                overlay.classList.remove('show');
                setTimeout(() => {
                    overlay.classList.add('hidden');
                }, 300);
                if (onConfirm) onConfirm();
            };
            
            // Bind Cancel button handler
            cancelBtn.onclick = function() {
                closeConfirmModal();
            };
            
            // Smoothly focus scroll
            overlay.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        // Maintain showConfirmModal signature for backward compatibility
        function showConfirmModal(title, message, onConfirmCallback) {
            showCustomModal({
                title: title,
                message: message,
                type: 'warning',
                confirmLabel: 'Ya, Hapus',
                cancelLabel: 'Batal',
                showCancel: true,
                onConfirm: onConfirmCallback
            });
        }
        
        // Define beautiful showAlert for our application
        function showAlert(title, message, type = 'info') {
            showCustomModal({
                title: title,
                message: message,
                type: type,
                confirmLabel: 'Mengerti',
                showCancel: false
            });
        }

        function closeConfirmModal() {
            const overlay = document.getElementById('confirm-modal-overlay');
            overlay.classList.remove('show');
            setTimeout(() => {
                overlay.classList.add('hidden');
            }, 300);
        }

        // Tab switcher engine
        function switchAuthTab(tab) {
            const formRegister = document.getElementById('form-register');
            const formLogin = document.getElementById('form-login');
            const tabReg = document.getElementById('tab-register');
            const tabLogin = document.getElementById('tab-login');
            
            if (tab === 'register') {
                formRegister.classList.remove('hidden');
                formLogin.classList.add('hidden');
                tabReg.classList.add('active');
                tabLogin.classList.remove('active');
            } else {
                formRegister.classList.add('hidden');
                formLogin.classList.remove('hidden');
                tabReg.classList.remove('active');
                tabLogin.classList.add('active');
            }
        }
        
        // Update Session Badge states
        function updateAuthState(loggedIn, username = null) {
            const sessionState = document.getElementById('session-state');
            const sessionBadgeContainer = document.getElementById('session-badge-container');
            const authToolbar = document.getElementById('auth-toolbar');
            
            if (loggedIn) {
                sessionState.textContent = `Status: Logged In (${username})`;
                sessionBadgeContainer.classList.add('logged-in');
                authToolbar.classList.remove('hidden');
            } else {
                sessionState.textContent = "Status: Guest";
                sessionBadgeContainer.classList.remove('logged-in');
                authToolbar.classList.add('hidden');
            }
        }
        
        // AJAX: Register dummy practitioner user
        async function handleRegister(event) {
            event.preventDefault();
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const password_confirmation = document.getElementById('password-confirm').value;
            
            logConsole('CLIENT_REQUEST', {
                action: 'register',
                url: '/api/v1/register',
                payload: { name, email, password: '*****', password_confirmation: '*****' }
            });
            
            try {
                const response = await fetch('/api/v1/register', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ name, email, password, password_confirmation })
                });
                
                const data = await response.json();
                logConsole('API_RESPONSE', data);
                
                if (response.status === 201) {
                    window.bearerToken = data.access_token;
                    window.activeUser = name;
                    updateAuthState(true, name);
                    document.getElementById('form-register').reset();
                    await loadPosts();
                    
                    // Smoothly scroll down to post feed container
                    setTimeout(() => {
                        const postsFeed = document.querySelector('.posts-panel');
                        if (postsFeed) postsFeed.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }, 200);
                } else {
                    logConsole('SYSTEM_ERROR', 'Pendaftaran gagal: ' + (data.message || 'Error validasi'));
                    showAlert('Pendaftaran Gagal', data.message || 'Harap periksa kembali isian formulir Anda.', 'warning');
                }
            } catch (error) {
                logConsole('CLIENT_EXCEPTION', error.toString());
            }
        }
        
        // AJAX: Kredensial Login
        async function handleLogin(event) {
            event.preventDefault();
            const email = document.getElementById('login-email').value;
            const password = document.getElementById('login-password').value;
            
            logConsole('CLIENT_REQUEST', {
                action: 'login',
                url: '/api/v1/login',
                payload: { email, password: '*****' }
            });
            
            try {
                const response = await fetch('/api/v1/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ email, password })
                });
                
                const data = await response.json();
                logConsole('API_RESPONSE', data);
                
                if (response.status === 200) {
                    window.bearerToken = data.access_token;
                    await getUserProfile(data.access_token);
                    
                    // Smoothly scroll down to post feed container
                    setTimeout(() => {
                        const postsFeed = document.querySelector('.posts-panel');
                        if (postsFeed) postsFeed.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }, 200);
                } else {
                    logConsole('SYSTEM_ERROR', 'Login gagal: ' + (data.message || 'Email atau password salah.'));
                    showAlert('Login Gagal', 'Email atau password yang Anda masukkan salah.', 'warning');
                }
            } catch (error) {
                logConsole('CLIENT_EXCEPTION', error.toString());
            }
        }
        
        // AJAX: Fetch Active Profile info
        async function getUserProfile(token) {
            try {
                const response = await fetch('/api/v1/user', {
                    method: 'GET',
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json'
                    }
                });
                const data = await response.json();
                if (response.ok) {
                    window.activeUser = data.name;
                    updateAuthState(true, data.name);
                    document.getElementById('form-login').reset();
                    await loadPosts();
                }
            } catch (e) {
                logConsole('GET_PROFILE_ERROR', e.toString());
            }
        }
        
        // AJAX: Logout
        async function handleLogout() {
            if (!window.bearerToken) return;
            
            logConsole('CLIENT_REQUEST', {
                action: 'logout',
                url: '/api/v1/logout',
                headers: { 'Authorization': `Bearer *****` }
            });
            
            try {
                const response = await fetch('/api/v1/logout', {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${window.bearerToken}`,
                        'Accept': 'application/json'
                    }
                });
                
                const data = await response.json();
                logConsole('API_RESPONSE', data);
                
                window.bearerToken = null;
                window.activeUser = null;
                updateAuthState(false);
                await loadPosts();
            } catch (error) {
                logConsole('CLIENT_EXCEPTION', error.toString());
                // Fallback reset status
                window.bearerToken = null;
                window.activeUser = null;
                updateAuthState(false);
                loadPosts();
            }
        }
        
        // AJAX: Create Blog Post
        async function handleCreatePost(event) {
            event.preventDefault();
            const title = document.getElementById('post-title').value;
            const body = document.getElementById('post-body').value;
            
            if (!window.bearerToken) {
                logConsole('VALIDATION_ERROR', 'Aksi Ditolak: Anda belum terautentikasi.');
                showAlert('Autentikasi Diperlukan', 'Silakan daftar atau login terlebih dahulu untuk membuat postingan!', 'warning');
                return;
            }
            
            logConsole('CLIENT_REQUEST', {
                action: 'create_post',
                url: '/api/v1/posts',
                payload: { title, body }
            });
            
            try {
                const response = await fetch('/api/v1/posts', {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${window.bearerToken}`,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ title, body })
                });
                
                const data = await response.json();
                
                if (response.status === 201) {
                    logConsole('API_RESPONSE', data);
                    document.getElementById('form-create-post').reset();
                    await loadPosts();
                    
                    // Smoothly scroll down to newly created post feed container
                    setTimeout(() => {
                        const postsFeed = document.querySelector('.posts-panel');
                        if (postsFeed) postsFeed.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }, 200);
                } else if (response.status === 422) {
                    logConsole('SYSTEM_ERROR', data);
                    showAlert('Validasi Gagal', 'Data postingan tidak valid. Judul dan konten harus diisi!', 'warning');
                } else {
                    logConsole('SYSTEM_ERROR', 'Gagal membuat postingan.');
                }
            } catch (error) {
                logConsole('CLIENT_EXCEPTION', error.toString());
            }
        }
        
        // AJAX: Load Blog Posts Stream with inline EDIT and Comments section support
        async function loadPosts() {
            const container = document.getElementById('posts-container');
            container.innerHTML = '<div class="loading-state">Memuat daftar artikel...</div>';
            
            try {
                const response = await fetch('/api/v1/posts', {
                    headers: {
                        'Accept': 'application/json'
                    }
                });
                const data = await response.json();
                
                const posts = data.data || [];
                document.getElementById('posts-count').textContent = `${posts.length} posts`;
                
                if (posts.length === 0) {
                    container.innerHTML = `
                        <div class="state-container">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0a2 2 0 01-2 2H6a2 2 0 01-2-2m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5" />
                            </svg>
                            <div>Tidak ada postingan artikel saat ini. Mulailah menulis artikel pertama Anda!</div>
                        </div>
                    `;
                    return;
                }
                
                container.innerHTML = '';
                posts.forEach(post => {
                    const postCard = document.createElement('div');
                    postCard.className = 'post-card';
                    postCard.id = `post-card-${post.id}`;
                    
                    // Render default static post layout
                    postCard.innerHTML = `
                        <!-- Static View -->
                        <div id="post-view-${post.id}">
                            <div class="post-card-header">
                                <h4 id="post-title-text-${post.id}">${post.title}</h4>
                                <span class="post-card-id">ID: ${post.id}</span>
                            </div>
                            <p class="post-card-body" id="post-body-text-${post.id}">${post.body}</p>
                        </div>

                        <!-- Edit View (Hidden by default) -->
                        <div id="post-edit-${post.id}" class="inline-edit-box hidden">
                            <input type="text" id="edit-title-${post.id}" value="${post.title.replace(/"/g, '&quot;')}" class="inline-edit-title-input">
                            <textarea id="edit-body-${post.id}" class="inline-edit-body-input">${post.body}</textarea>
                            <div class="btn-group" style="margin-top: 0.25rem;">
                                <button onclick="savePost(${post.id})" class="btn btn-emerald btn-grow" style="min-height:36px; font-size:0.75rem;">💾 Simpan</button>
                                <button onclick="cancelEdit(${post.id})" class="btn btn-outline" style="min-height:36px; font-size:0.75rem; padding: 0.5rem 1rem;">Batal</button>
                            </div>
                        </div>

                        <div class="post-card-footer">
                            <span class="post-card-author">👤 Author: ${post.author ? post.author.name : 'Unknown'}</span>
                            <div class="post-actions-toolbar">
                                <button onclick="toggleComments(${post.id})" id="comments-toggle-btn-${post.id}" class="post-action-btn-link" style="color: var(--color-success)">💬 Komentar (${post.comments_count || 0})</button>
                                <button onclick="editPost(${post.id})" class="post-action-btn-link">✏️ Edit</button>
                                <button onclick="deletePost(${post.id})" class="post-card-delete">Hapus</button>
                            </div>
                        </div>

                        <!-- Comments Section Container (Hidden by default) -->
                        <div id="comments-section-${post.id}" class="comments-section hidden">
                            <h5 class="comments-title">💬 Komentar Asinkron</h5>
                            <div id="comments-list-${post.id}" class="comments-container-list">
                                <div class="loading-state" style="padding:1rem;">Memuat komentar...</div>
                            </div>
                            <form onsubmit="handleAddComment(event, ${post.id})" class="comment-input-row">
                                <input type="text" id="comment-body-${post.id}" placeholder="Tulis komentar..." required class="comment-input-field">
                                <button type="submit" class="btn-comment-submit">Kirim</button>
                            </form>
                        </div>
                    `;
                    container.appendChild(postCard);
                });
            } catch (error) {
                container.innerHTML = `<div class="loading-state" style="color: var(--color-error)">Gagal memuat postingan: ${error.toString()}</div>`;
            }
        }
        
        // AJAX: Delete Post via Custom Confirm Modal
        async function deletePost(postId) {
            if (!window.bearerToken) {
                showAlert('Autentikasi Diperlukan', 'Anda harus login terlebih dahulu!', 'warning');
                return;
            }
            
            showConfirmModal(
                'Hapus Artikel', 
                'Apakah Anda yakin ingin menghapus artikel ini? Tindakan ini akan menghapus semua komentar terkait secara permanen.',
                async function() {
                    logConsole('CLIENT_REQUEST', {
                        action: 'delete_post',
                        url: `/api/v1/posts/${postId}`
                    });
                    
                    try {
                        const response = await fetch(`/api/v1/posts/${postId}`, {
                            method: 'DELETE',
                            headers: {
                                'Authorization': `Bearer ${window.bearerToken}`,
                                'Accept': 'application/json'
                            }
                        });
                        
                        const data = await response.json();
                        logConsole('API_RESPONSE', data);
                        
                        if (response.ok) {
                            await loadPosts();
                            // Smoothly scroll down to posts container
                            setTimeout(() => {
                                const postsFeed = document.querySelector('.posts-panel');
                                if (postsFeed) postsFeed.scrollIntoView({ behavior: 'smooth', block: 'start' });
                            }, 200);
                        } else {
                            logConsole('SYSTEM_ERROR', 'Gagal menghapus post. Anda mungkin tidak berhak.');
                            showAlert('Aksi Gagal', 'Gagal menghapus post. Anda mungkin tidak berhak.', 'warning');
                        }
                    } catch (e) {
                        logConsole('CLIENT_EXCEPTION', e.toString());
                    }
                }
            );
        }

        // Inline Post Editing Controllers
        function editPost(postId) {
            if (!window.bearerToken) {
                showAlert('Autentikasi Diperlukan', 'Anda harus login terlebih dahulu untuk mengedit post!', 'warning');
                return;
            }
            document.getElementById(`post-view-${postId}`).classList.add('hidden');
            const editBox = document.getElementById(`post-edit-${postId}`);
            editBox.classList.remove('hidden');
            
            // Smoothly scroll down to focus the edit form
            setTimeout(() => {
                editBox.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, 100);
        }

        function cancelEdit(postId) {
            document.getElementById(`post-view-${postId}`).classList.remove('hidden');
            document.getElementById(`post-edit-${postId}`).classList.add('hidden');
        }

        // AJAX: Save Edited Post
        async function savePost(postId) {
            const title = document.getElementById(`edit-title-${postId}`).value;
            const body = document.getElementById(`edit-body-${postId}`).value;

            logConsole('CLIENT_REQUEST', {
                action: 'update_post',
                url: `/api/v1/posts/${postId}`,
                payload: { title, body }
            });

            try {
                const response = await fetch(`/api/v1/posts/${postId}`, {
                    method: 'PATCH',
                    headers: {
                        'Authorization': `Bearer ${window.bearerToken}`,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ title, body })
                });

                const data = await response.json();
                logConsole('API_RESPONSE', data);

                if (response.ok) {
                    // Update static display values
                    document.getElementById(`post-title-text-${postId}`).textContent = title;
                    document.getElementById(`post-body-text-${postId}`).textContent = body;
                    cancelEdit(postId);
                    logConsole('SYSTEM_SUCCESS', `Artikel ID ${postId} berhasil diupdate.`);
                    
                    // Smoothly scroll to updated card
                    setTimeout(() => {
                        const card = document.getElementById(`post-card-${postId}`);
                        if (card) card.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }, 100);
                } else {
                    logConsole('SYSTEM_ERROR', 'Gagal memperbarui artikel: ' + (data.message || 'Error validasi'));
                    showAlert('Gagal Menyimpan', 'Gagal mengedit post. Pastikan data valid!', 'warning');
                }
            } catch (e) {
                logConsole('CLIENT_EXCEPTION', e.toString());
            }
        }

        // Comments Drawer Toggle
        function toggleComments(postId) {
            const section = document.getElementById(`comments-section-${postId}`);
            
            if (section.classList.contains('hidden')) {
                section.classList.remove('hidden');
                loadComments(postId);
                
                // Smoothly scroll down to focus comments section
                setTimeout(() => {
                    section.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }, 100);
            } else {
                section.classList.add('hidden');
            }
        }

        // AJAX: Load Comments for a Post
        async function loadComments(postId) {
            const listContainer = document.getElementById(`comments-list-${postId}`);
            listContainer.innerHTML = '<div class="loading-state" style="padding:1rem;">Memuat komentar...</div>';

            try {
                const response = await fetch(`/api/v1/posts/${postId}/comments`, {
                    headers: {
                        'Accept': 'application/json'
                    }
                });
                const data = await response.json();
                const comments = data.data || [];

                if (comments.length === 0) {
                    listContainer.innerHTML = '<div class="loading-state" style="padding:1rem; color:var(--color-ink-muted)">Belum ada komentar. Jadilah yang pertama berkomentar!</div>';
                    return;
                }

                listContainer.innerHTML = '';
                comments.forEach(comment => {
                    const commentItem = document.createElement('div');
                    commentItem.className = 'comment-item';
                    commentItem.innerHTML = `
                        <div class="comment-item-header">
                            <span class="comment-item-author">👤 ${comment.author ? comment.author.name : 'Unknown'}</span>
                            <button onclick="deleteComment(${postId}, ${comment.id})" class="comment-item-delete" title="Hapus Komentar">🗑️</button>
                        </div>
                        <p class="comment-item-body">${comment.body}</p>
                    `;
                    listContainer.appendChild(commentItem);
                });
                
                // Auto scroll comment container list to bottom smoothly
                setTimeout(() => {
                    listContainer.scrollTop = listContainer.scrollHeight;
                }, 100);
            } catch (e) {
                listContainer.innerHTML = `<div class="loading-state" style="padding:1rem; color:var(--color-error)">Gagal memuat komentar: ${e.toString()}</div>`;
            }
        }

        // AJAX: Add Comment to a Post
        async function handleAddComment(event, postId) {
            event.preventDefault();
            const inputField = document.getElementById(`comment-body-${postId}`);
            const body = inputField.value;

            if (!window.bearerToken) {
                showAlert('Autentikasi Diperlukan', 'Anda harus login terlebih dahulu untuk mengirim komentar!', 'warning');
                return;
            }

            logConsole('CLIENT_REQUEST', {
                action: 'create_comment',
                url: `/api/v1/posts/${postId}/comments`,
                payload: { body }
            });

            try {
                const response = await fetch(`/api/v1/posts/${postId}/comments`, {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${window.bearerToken}`,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ body })
                });

                const data = await response.json();
                logConsole('API_RESPONSE', data);

                if (response.status === 201) {
                    inputField.value = '';
                    // Reload list comments
                    await loadComments(postId);
                    
                    // Smoothly scroll the comment section fully into view
                    setTimeout(() => {
                        const section = document.getElementById(`comments-section-${postId}`);
                        if (section) section.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }, 100);

                    // Update count button text
                    const currentCountText = document.getElementById(`comments-toggle-btn-${postId}`).textContent;
                    const countMatch = currentCountText.match(/\d+/);
                    if (countMatch) {
                        const newCount = parseInt(countMatch[0]) + 1;
                        document.getElementById(`comments-toggle-btn-${postId}`).textContent = `💬 Komentar (${newCount})`;
                    }
                } else {
                    logConsole('SYSTEM_ERROR', 'Gagal mengirim komentar: ' + (data.message || 'Error validasi'));
                    showAlert('Gagal Kirim', 'Gagal mengirim komentar: ' + (data.message || 'Error validasi'), 'warning');
                }
            } catch (e) {
                logConsole('CLIENT_EXCEPTION', e.toString());
            }
        }

        // AJAX: Delete Comment via Custom Confirm Modal
        async function deleteComment(postId, commentId) {
            if (!window.bearerToken) {
                showAlert('Autentikasi Diperlukan', 'Anda harus login terlebih dahulu untuk menghapus komentar!', 'warning');
                return;
            }

            showConfirmModal(
                'Hapus Komentar',
                'Apakah Anda yakin ingin menghapus komentar ini? Tindakan ini bersifat permanen.',
                async function() {
                    logConsole('CLIENT_REQUEST', {
                        action: 'delete_comment',
                        url: `/api/v1/comments/${commentId}`
                    });

                    try {
                        const response = await fetch(`/api/v1/comments/${commentId}`, {
                            method: 'DELETE',
                            headers: {
                                'Authorization': `Bearer ${window.bearerToken}`,
                                'Accept': 'application/json'
                            }
                        });

                        const data = await response.json();
                        logConsole('API_RESPONSE', data);

                        if (response.ok) {
                            await loadComments(postId);
                            // Update count button text
                            const currentCountText = document.getElementById(`comments-toggle-btn-${postId}`).textContent;
                            const countMatch = currentCountText.match(/\d+/);
                            if (countMatch) {
                                const newCount = Math.max(0, parseInt(countMatch[0]) - 1);
                                document.getElementById(`comments-toggle-btn-${postId}`).textContent = `💬 Komentar (${newCount})`;
                            }
                        } else {
                            logConsole('SYSTEM_ERROR', 'Gagal menghapus komentar. Anda mungkin tidak berhak.');
                            showAlert('Aksi Gagal', 'Gagal menghapus komentar. Anda mungkin tidak berhak.', 'warning');
                        }
                    } catch (e) {
                        logConsole('CLIENT_EXCEPTION', e.toString());
                    }
                }
            );
        }
        
        // Initialize
        document.addEventListener('DOMContentLoaded', () => {
            loadPosts();
        });
    </script>
</body>
</html>
