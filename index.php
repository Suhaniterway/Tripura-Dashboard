<?php
session_start();
$loggedIn = isset($_SESSION['login']);
$username = $_SESSION['username'] ?? 'Operator';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="ONGC Tripura Asset - Integrated Well Data Analytics Command Center">
    <title>ONGC | Tripura Asset Command Center</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* ============================================
           HOMEPAGE EXCLUSIVE STYLES
        ============================================ */

        /* Remove default body overflow-x hidden to allow full layout */
        body { overflow-x: hidden; }

        /* ─── CANVAS HERO BACKGROUND ─── */
        #hero-canvas {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            pointer-events: none;
            z-index: 0;
            opacity: 0.35;
        }

        /* ─── LAYOUT: SIDEBAR + CONTENT ─── */
        .app-shell {
            display: flex;
            min-height: 100vh;
            position: relative;
            z-index: 1;
        }

        /* ─── SIDEBAR ─── */
        .sidebar {
            width: 72px;
            background: rgba(7, 9, 14, 0.92);
            border-right: 1px solid rgba(255,255,255,0.06);
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 24px 0;
            gap: 8px;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 200;
            backdrop-filter: blur(20px);
            transition: width 0.35s cubic-bezier(0.4,0,0.2,1);
            overflow: hidden;
        }

        .sidebar:hover {
            width: 240px;
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 0 16px;
            margin-bottom: 28px;
            width: 100%;
            white-space: nowrap;
        }

        .sidebar-logo .logo-mark {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: var(--font-heading);
            font-weight: 800;
            font-size: 1rem;
            color: #000;
            flex-shrink: 0;
            box-shadow: 0 0 20px rgba(255,143,0,0.4);
        }

        .sidebar-logo .logo-text {
            font-family: var(--font-heading);
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--text-color);
            opacity: 0;
            transform: translateX(-8px);
            transition: all 0.3s ease 0.05s;
        }

        .sidebar:hover .logo-text {
            opacity: 1;
            transform: translateX(0);
        }

        .sidebar-section-label {
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: rgba(148, 163, 184, 0.35);
            padding: 0 20px;
            width: 100%;
            margin: 12px 0 4px 0;
            white-space: nowrap;
            opacity: 0;
            transition: opacity 0.2s ease 0.05s;
        }
        .sidebar:hover .sidebar-section-label { opacity: 1; }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 16px;
            width: 100%;
            text-decoration: none;
            color: var(--text-muted);
            border-radius: 0;
            transition: all 0.25s ease;
            position: relative;
            white-space: nowrap;
            border-left: 3px solid transparent;
        }

        .nav-item:hover {
            background: rgba(0, 245, 255, 0.06);
            color: var(--secondary-light);
            border-left-color: var(--secondary);
        }

        .nav-item.active {
            background: rgba(0, 245, 255, 0.08);
            color: var(--secondary);
            border-left-color: var(--secondary);
        }

        .nav-icon {
            font-size: 1.2rem;
            width: 24px;
            text-align: center;
            flex-shrink: 0;
        }

        .nav-label {
            font-size: 0.88rem;
            font-weight: 600;
            opacity: 0;
            transform: translateX(-8px);
            transition: all 0.25s ease 0.05s;
        }
        .sidebar:hover .nav-label {
            opacity: 1;
            transform: translateX(0);
        }

        .nav-badge {
            margin-left: auto;
            background: var(--primary);
            color: #000;
            font-size: 0.6rem;
            font-weight: 800;
            padding: 2px 6px;
            border-radius: 10px;
            opacity: 0;
            transition: opacity 0.2s ease 0.05s;
        }
        .sidebar:hover .nav-badge { opacity: 1; }

        .sidebar-bottom {
            margin-top: auto;
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 4px;
            border-top: 1px solid rgba(255,255,255,0.06);
            padding-top: 12px;
        }

        /* ─── MAIN CONTENT AREA ─── */
        .main-content {
            margin-left: 72px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            transition: margin-left 0.35s cubic-bezier(0.4,0,0.2,1);
        }

        /* ─── TOP HEADER BAR ─── */
        .topbar {
            height: 64px;
            background: rgba(7, 9, 14, 0.75);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(255,255,255,0.06);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .topbar::after {
            content: '';
            position: absolute;
            bottom: 0; left: 0; right: 0; height: 1px;
            background: linear-gradient(90deg, transparent, var(--primary), var(--secondary), transparent);
            opacity: 0.4;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 24px;
        }

        .page-breadcrumb {
            font-family: var(--font-heading);
            font-size: 0.78rem;
            color: var(--text-muted);
            letter-spacing: 0.5px;
        }
        .page-breadcrumb span {
            color: var(--secondary);
        }

        .live-clock {
            font-family: 'Space Grotesk', monospace;
            font-size: 0.85rem;
            color: var(--secondary-light);
            background: rgba(0, 245, 255, 0.06);
            border: 1px solid rgba(0, 245, 255, 0.15);
            padding: 5px 14px;
            border-radius: 20px;
            letter-spacing: 0.5px;
        }

        .live-dot {
            display: inline-block;
            width: 7px;
            height: 7px;
            background: #00ff87;
            border-radius: 50%;
            margin-right: 7px;
            animation: pulse-green 1.5s infinite;
        }
        @keyframes pulse-green {
            0%, 100% { box-shadow: 0 0 0 0 rgba(0, 255, 135, 0.5); }
            50% { box-shadow: 0 0 0 6px rgba(0, 255, 135, 0); }
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .system-status {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.78rem;
            color: #00ff87;
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        .user-pill {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            padding: 6px 16px 6px 8px;
            border-radius: 30px;
            cursor: pointer;
            transition: all 0.25s ease;
        }
        .user-pill:hover {
            border-color: rgba(0, 245, 255, 0.25);
            background: rgba(0, 245, 255, 0.05);
        }
        .user-avatar {
            width: 30px;
            height: 30px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 800;
            color: #000;
        }
        .user-name {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-color);
        }

        .topbar-action-btn {
            background: none;
            border: none;
            padding: 6px 10px;
            color: var(--text-muted);
            font-size: 1.2rem;
            cursor: pointer;
            border-radius: 6px;
            transition: all 0.2s;
            text-transform: none;
            letter-spacing: 0;
        }
        .topbar-action-btn:hover {
            color: var(--secondary);
            background: rgba(0, 245, 255, 0.06);
        }

        /* ─── HERO SECTION ─── */
        .hero-section {
            padding: 28px 32px 20px;
            position: relative;
        }

        .hero-label {
            font-size: 0.68rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--primary-light);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .hero-label::before {
            content: '';
            display: inline-block;
            width: 20px;
            height: 2px;
            background: var(--primary);
        }

        .hero-title {
            font-size: clamp(1.3rem, 2.5vw, 2rem);
            font-weight: 800;
            line-height: 1.1;
            margin: 0 0 10px 0;
            background: linear-gradient(135deg, #fff 30%, var(--primary-light) 60%, var(--secondary-light) 90%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            max-width: 680px;
        }

        .hero-subtitle {
            font-size: 0.85rem;
            color: var(--text-muted);
            max-width: 560px;
            line-height: 1.5;
            margin: 0 0 18px 0;
        }

        .hero-actions {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
        }

        .btn-primary-hero {
            padding: 9px 20px;
            background: linear-gradient(135deg, var(--primary), #e67e00);
            color: #000;
            font-family: var(--font-heading);
            font-weight: 700;
            font-size: 0.82rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 20px rgba(255,143,0,0.35);
        }
        .btn-primary-hero:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(255,143,0,0.5);
        }

        .btn-secondary-hero {
            padding: 9px 20px;
            background: rgba(255,255,255,0.04);
            color: var(--text-color);
            font-family: var(--font-heading);
            font-weight: 600;
            font-size: 0.9rem;
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .btn-secondary-hero:hover {
            border-color: var(--secondary);
            color: var(--secondary-light);
            background: rgba(0, 245, 255, 0.06);
        }

        /* ─── STAT TICKER BAR ─── */
        .stat-ticker {
            background: rgba(10, 15, 30, 0.7);
            border-top: 1px solid rgba(255,255,255,0.05);
            border-bottom: 1px solid rgba(255,255,255,0.05);
            padding: 0 24px;
            display: flex;
            gap: 0;
            overflow: hidden;
        }

        .stat-ticker-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 16px;
            border-right: 1px solid rgba(255,255,255,0.05);
            flex: 1;
            min-width: 0;
        }
        .stat-ticker-item:last-child { border-right: none; }

        .stat-ticker-icon {
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .stat-ticker-info { min-width: 0; }

        .stat-ticker-value {
            font-family: var(--font-heading);
            font-size: 1.1rem;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 2px;
        }

        .stat-ticker-label {
            font-size: 0.65rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.6px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .stat-ticker-delta {
            font-size: 0.72rem;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 10px;
            margin-left: auto;
            flex-shrink: 0;
        }
        .delta-up { background: rgba(0,255,135,0.1); color: #00ff87; }
        .delta-down { background: rgba(255,51,102,0.1); color: #ff3366; }
        .delta-neutral { background: rgba(255,143,0,0.1); color: var(--primary-light); }

        /* ─── MODULE GRID ─── */
        .modules-section {
            padding: 20px 28px;
        }

        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .section-title {
            font-family: var(--font-heading);
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--text-color);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title::before {
            content: '';
            display: inline-block;
            width: 4px;
            height: 18px;
            background: linear-gradient(to bottom, var(--primary), var(--secondary));
            border-radius: 4px;
        }

        .section-view-all {
            font-size: 0.8rem;
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 600;
            padding: 5px 12px;
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 20px;
            transition: all 0.2s;
        }
        .section-view-all:hover {
            border-color: var(--secondary);
            color: var(--secondary-light);
        }

        .modules-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 14px;
        }

        .module-card {
            background: rgba(15, 20, 35, 0.55);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 12px;
            padding: 16px;
            text-decoration: none;
            color: var(--text-color);
            display: flex;
            flex-direction: column;
            gap: 10px;
            transition: all 0.35s cubic-bezier(0.25, 0.8, 0.25, 1);
            backdrop-filter: blur(12px);
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }

        .module-card::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 16px;
            padding: 1px;
            background: linear-gradient(135deg, var(--card-accent-1, var(--primary)), var(--card-accent-2, var(--secondary)));
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            opacity: 0;
            transition: opacity 0.35s ease;
            pointer-events: none;
        }

        .module-card::after {
            content: '';
            position: absolute;
            top: -60%;
            left: -60%;
            width: 220%;
            height: 220%;
            background: radial-gradient(circle at center,
                var(--card-glow, rgba(0,245,255,0.04)) 0%,
                transparent 65%
            );
            opacity: 0;
            transition: opacity 0.5s ease;
            pointer-events: none;
        }

        .module-card:hover::before { opacity: 1; }
        .module-card:hover::after { opacity: 1; }

        .module-card:hover {
            transform: translateY(-6px);
            border-color: transparent;
            box-shadow: 0 20px 50px rgba(0,0,0,0.4),
                        0 0 30px var(--card-glow, rgba(0, 245, 255, 0.08));
        }

        .module-icon-wrap {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
            background: var(--card-icon-bg, rgba(0,245,255,0.08));
            border: 1px solid var(--card-accent-2, rgba(0,245,255,0.15));
            transition: all 0.3s;
        }

        .module-card:hover .module-icon-wrap {
            box-shadow: 0 0 20px var(--card-glow, rgba(0, 245, 255, 0.2));
        }

        .module-meta {
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .module-title {
            font-family: var(--font-heading);
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--text-color);
            margin-bottom: 4px;
        }

        .module-desc {
            font-size: 0.75rem;
            color: var(--text-muted);
            line-height: 1.45;
        }

        .module-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 14px;
            border-top: 1px solid rgba(255,255,255,0.05);
        }

        .module-tag {
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            padding: 3px 9px;
            border-radius: 10px;
            background: var(--card-tag-bg, rgba(0,245,255,0.08));
            color: var(--card-accent-2, var(--secondary-light));
            border: 1px solid var(--card-accent-2, rgba(0,245,255,0.15));
        }

        .module-arrow {
            font-size: 1rem;
            color: var(--text-muted);
            transition: all 0.25s;
        }
        .module-card:hover .module-arrow {
            color: var(--secondary-light);
            transform: translateX(4px);
        }

        /* ─── FEATURED HIGHLIGHT STRIP ─── */
        .highlight-strip {
            margin: 0 28px 24px;
            border-radius: 14px;
            background: linear-gradient(135deg,
                rgba(255, 143, 0, 0.08) 0%,
                rgba(0, 245, 255, 0.05) 50%,
                rgba(168, 85, 247, 0.06) 100%
            );
            border: 1px solid rgba(255, 143, 0, 0.15);
            padding: 20px 28px;
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 20px;
            position: relative;
            overflow: hidden;
        }

        .highlight-strip::before {
            content: 'FIELD HIGHLIGHTS';
            position: absolute;
            top: 16px;
            left: 40px;
            font-size: 0.65rem;
            letter-spacing: 3px;
            color: var(--primary-light);
            font-weight: 700;
        }

        .highlight-card {
            display: flex;
            flex-direction: column;
            gap: 6px;
            padding-top: 24px;
        }

        .highlight-card:not(:last-child) {
            border-right: 1px solid rgba(255,255,255,0.06);
            padding-right: 32px;
        }

        .highlight-num {
            font-family: var(--font-heading);
            font-size: 1.6rem;
            font-weight: 800;
            line-height: 1;
        }

        .highlight-label {
            font-size: 0.7rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        .highlight-sub {
            font-size: 0.7rem;
            color: rgba(0,255,135,0.8);
            font-weight: 600;
        }

        /* ─── ACTIVITY FEED + QUICK ACTIONS ─── */
        .bottom-grid {
            display: grid;
            grid-template-columns: 1fr 280px;
            gap: 16px;
            padding: 0 28px 28px;
        }

        @media (max-width: 1100px) {
            .bottom-grid { grid-template-columns: 1fr; }
            .highlight-strip { grid-template-columns: 1fr; }
        }

        .activity-feed {
            background: rgba(15, 20, 35, 0.55);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 16px;
            padding: 24px;
            backdrop-filter: blur(12px);
        }

        .feed-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 14px 0;
            border-bottom: 1px solid rgba(255,255,255,0.04);
        }
        .feed-item:last-child { border-bottom: none; padding-bottom: 0; }

        .feed-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            flex-shrink: 0;
            margin-top: 4px;
        }

        .feed-content strong {
            font-size: 0.88rem;
            font-weight: 600;
            color: var(--text-color);
            display: block;
            margin-bottom: 3px;
        }

        .feed-content span {
            font-size: 0.78rem;
            color: var(--text-muted);
        }

        .feed-time {
            margin-left: auto;
            font-size: 0.72rem;
            color: rgba(148, 163, 184, 0.45);
            white-space: nowrap;
            flex-shrink: 0;
        }

        /* ─── QUICK ACTIONS PANEL ─── */
        .quick-actions {
            background: rgba(15, 20, 35, 0.55);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 16px;
            padding: 24px;
            backdrop-filter: blur(12px);
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .quick-btn {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 16px;
            background: rgba(255,255,255,0.02);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 10px;
            text-decoration: none;
            color: var(--text-color);
            font-size: 0.88rem;
            font-weight: 600;
            transition: all 0.25s ease;
            cursor: pointer;
        }
        .quick-btn:hover {
            background: rgba(0, 245, 255, 0.05);
            border-color: rgba(0, 245, 255, 0.2);
            color: var(--secondary-light);
            transform: translateX(4px);
        }
        .quick-btn .q-icon {
            font-size: 1.1rem;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: rgba(255,255,255,0.04);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .quick-btn .q-arrow {
            margin-left: auto;
            opacity: 0.3;
            font-size: 0.8rem;
            transition: all 0.25s;
        }
        .quick-btn:hover .q-arrow { opacity: 1; }

        /* ─── FOOTER ─── */
        .site-footer {
            background: rgba(7, 9, 14, 0.9);
            border-top: 1px solid rgba(255,255,255,0.05);
            padding: 28px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
        }

        .footer-brand {
            font-family: var(--font-heading);
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--text-muted);
        }
        .footer-brand span { color: var(--primary-light); }

        .footer-meta {
            font-size: 0.75rem;
            color: rgba(148, 163, 184, 0.4);
            text-align: right;
        }

        /* ─── SCROLLING TICKER (news-style) ─── */
        .ticker-wrap {
            width: 100%;
            background: rgba(0, 245, 255, 0.04);
            border-top: 1px solid rgba(0, 245, 255, 0.08);
            border-bottom: 1px solid rgba(0, 245, 255, 0.08);
            overflow: hidden;
            padding: 10px 0;
            display: flex;
            align-items: center;
        }
        .ticker-label {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: #000;
            font-size: 0.7rem;
            font-weight: 800;
            padding: 4px 14px;
            margin-left: 20px;
            border-radius: 20px;
            white-space: nowrap;
            flex-shrink: 0;
            letter-spacing: 0.5px;
        }
        .ticker-content {
            display: flex;
            animation: ticker-scroll 30s linear infinite;
            white-space: nowrap;
        }
        .ticker-item {
            padding: 0 48px;
            font-size: 0.78rem;
            color: var(--text-muted);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .ticker-item::before {
            content: '◆';
            color: var(--primary);
            font-size: 0.5rem;
        }
        @keyframes ticker-scroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        /* ─── LOCKED OVERLAY ─── */
        .lock-overlay {
            position: fixed;
            inset: 0;
            background: rgba(5, 7, 12, 0.92);
            backdrop-filter: blur(12px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10000;
        }

        .lock-card {
            background: rgba(15, 20, 35, 0.9);
            border: 1px solid rgba(0, 245, 255, 0.15);
            border-radius: 24px;
            padding: 56px 48px;
            text-align: center;
            max-width: 480px;
            width: 90%;
            box-shadow: 0 30px 80px rgba(0,0,0,0.8), 0 0 60px rgba(255,143,0,0.06);
            position: relative;
            overflow: hidden;
        }

        .lock-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; height: 1px;
            background: linear-gradient(90deg, transparent, var(--primary), var(--secondary), transparent);
        }

        .lock-icon {
            font-size: 3rem;
            margin-bottom: 20px;
            animation: float-lock 3s ease-in-out infinite;
        }

        @keyframes float-lock {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        .lock-title {
            font-family: var(--font-heading);
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--text-color);
            margin-bottom: 10px;
        }

        .lock-sub {
            font-size: 0.88rem;
            color: var(--text-muted);
            line-height: 1.6;
            margin-bottom: 32px;
        }

        .lock-btn {
            display: inline-block;
            padding: 14px 38px;
            background: linear-gradient(135deg, var(--primary), #e67e00);
            color: #000;
            font-weight: 800;
            font-family: var(--font-heading);
            border-radius: 10px;
            text-decoration: none;
            font-size: 0.95rem;
            letter-spacing: 0.5px;
            transition: all 0.3s;
            box-shadow: 0 4px 20px rgba(255,143,0,0.4);
        }
        .lock-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(255,143,0,0.5);
        }

        /* Animate on load */
        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .anim-1 { animation: fadeSlideUp 0.6s ease both; }
        .anim-2 { animation: fadeSlideUp 0.6s 0.1s ease both; }
        .anim-3 { animation: fadeSlideUp 0.6s 0.2s ease both; }
        .anim-4 { animation: fadeSlideUp 0.6s 0.3s ease both; }
        .anim-5 { animation: fadeSlideUp 0.6s 0.4s ease both; }
        .anim-6 { animation: fadeSlideUp 0.6s 0.5s ease both; }
    </style>
</head>

<body>

<!-- Animated Particle Canvas -->
<canvas id="hero-canvas"></canvas>

<div class="app-shell">

    <!-- ══════════════════════════════════
         SIDEBAR NAVIGATION
    ══════════════════════════════════ -->
    <aside class="sidebar">
        <div class="sidebar-logo">
            <div class="logo-mark">OG</div>
            <div class="logo-text">ONGC Tripura</div>
        </div>

        <span class="sidebar-section-label">Dashboards</span>
        <a href="tripura_dashboard.php" class="nav-item">
            <span class="nav-icon">🛢️</span>
            <span class="nav-label">Tripura Production</span>
        </a>
        <a href="dpr_analysis.php" class="nav-item">
            <span class="nav-icon">📊</span>
            <span class="nav-label">DPR Analytics</span>
        </a>

        <span class="sidebar-section-label">Well Data</span>
        <a href="wellwise_data_history.php" class="nav-item">
            <span class="nav-icon">🗂️</span>
            <span class="nav-label">Data History</span>
        </a>
        <a href="well_details.php" class="nav-item">
            <span class="nav-icon">🔩</span>
            <span class="nav-label">Well Details</span>
        </a>
        <a href="well_utility.php" class="nav-item">
            <span class="nav-icon">⚙️</span>
            <span class="nav-label">DB Utility</span>
        </a>

        <span class="sidebar-section-label">Field Ops</span>
        <a href="well_testing_diary.php" class="nav-item">
            <span class="nav-icon">🧪</span>
            <span class="nav-label">Testing Diary</span>
        </a>
        <a href="workover.php" class="nav-item">
            <span class="nav-icon">🔧</span>
            <span class="nav-label">Workover</span>
        </a>
        <a href="rfs_diary.php" class="nav-item">
            <span class="nav-icon">📋</span>
            <span class="nav-label">RFS Diary</span>
        </a>

        <span class="sidebar-section-label">Analysis</span>
        <a href="comprehensive_analysis.php" class="nav-item">
            <span class="nav-icon">🔬</span>
            <span class="nav-label">Comprehensive</span>
        </a>
        <a href="wellwise_analysis.php" class="nav-item">
            <span class="nav-icon">📈</span>
            <span class="nav-label">Wellwise Analysis</span>
        </a>
        <a href="sandwise_analysis.php" class="nav-item">
            <span class="nav-icon">🏔️</span>
            <span class="nav-label">Sandwise Analysis</span>
        </a>

        <span class="sidebar-section-label">Geospatial</span>
        <a href="location_map.php" class="nav-item">
            <span class="nav-icon">📍</span>
            <span class="nav-label">Location Map</span>
        </a>

        <div class="sidebar-bottom">
            <a href="change_password.php" class="nav-item">
                <span class="nav-icon">🔐</span>
                <span class="nav-label">Change Password</span>
            </a>
            <a href="logout.php" class="nav-item">
                <span class="nav-icon">🚪</span>
                <span class="nav-label">Logout</span>
            </a>
        </div>
    </aside>

    <!-- ══════════════════════════════════
         MAIN CONTENT
    ══════════════════════════════════ -->
    <div class="main-content">

        <!-- TOP BAR -->
        <header class="topbar">
            <div class="topbar-left">
                <div class="page-breadcrumb">
                    ONGC &nbsp;/&nbsp; <span>Tripura Asset Command Center</span>
                </div>
                <div class="live-clock" id="live-clock">
                    <span class="live-dot"></span>
                    <span id="clock-time">--:--:--</span>
                </div>
            </div>
            <div class="topbar-right">
                <div class="system-status">
                    <span class="live-dot"></span>
                    Systems Online
                </div>
                <a href="change_password.php" class="topbar-action-btn" title="Account Settings">⚙️</a>
                <div class="user-pill">
                    <div class="user-avatar"><?= strtoupper(substr($username, 0, 1)) ?></div>
                    <span class="user-name"><?= htmlspecialchars($username) ?></span>
                </div>
                <a href="logout.php" class="topbar-action-btn" title="Logout">🚪</a>
            </div>
        </header>

        <!-- SCROLLING TICKER -->
        <div class="ticker-wrap anim-1">
            <span class="ticker-label">LIVE FEED</span>
            <div class="ticker-content" id="ticker">
                <span class="ticker-item">Agartala Dome — Production monitoring active</span>
                <span class="ticker-item">Baramura Field — Well testing in progress</span>
                <span class="ticker-item">Konaban — RFS operations ongoing</span>
                <span class="ticker-item">Manikyanagar — Pressure data synced</span>
                <span class="ticker-item">Sonamura — DPR records updated</span>
                <span class="ticker-item">Sundulbari — Workover scheduled</span>
                <span class="ticker-item">System DB health — Nominal</span>
                <!-- Duplicate for seamless loop -->
                <span class="ticker-item">Agartala Dome — Production monitoring active</span>
                <span class="ticker-item">Baramura Field — Well testing in progress</span>
                <span class="ticker-item">Konaban — RFS operations ongoing</span>
                <span class="ticker-item">Manikyanagar — Pressure data synced</span>
                <span class="ticker-item">Sonamura — DPR records updated</span>
                <span class="ticker-item">Sundulbari — Workover scheduled</span>
                <span class="ticker-item">System DB health — Nominal</span>
            </div>
        </div>

        <!-- HERO SECTION -->
        <section class="hero-section anim-2">
            <div class="hero-label">Tripura Asset Operations</div>
            <h1 class="hero-title">Integrated Well Data Analytics Command Center</h1>
            <p class="hero-subtitle">
                Real-time telemetry, production analytics, reservoir diagnostics, and operational diaries — unified under a single intelligent dashboard for the Tripura Asset.
            </p>
            <div class="hero-actions">
                <a href="tripura_dashboard.php" class="btn-primary-hero">🛢️ Open Production Dashboard</a>
                <a href="comprehensive_analysis.php" class="btn-secondary-hero">🔬 Run Analysis</a>
            </div>
        </section>

        <!-- STAT TICKER BAR -->
        <div class="stat-ticker anim-3">
            <div class="stat-ticker-item">
                <div class="stat-ticker-icon">🛢️</div>
                <div class="stat-ticker-info">
                    <div class="stat-ticker-value" style="color: var(--primary-light);" data-count="9">0</div>
                    <div class="stat-ticker-label">Fields Monitored</div>
                </div>
                <span class="stat-ticker-delta delta-up">ACTIVE</span>
            </div>
            <div class="stat-ticker-item">
                <div class="stat-ticker-icon">⛽</div>
                <div class="stat-ticker-info">
                    <div class="stat-ticker-value" style="color: var(--secondary-light);" data-count="87">0</div>
                    <div class="stat-ticker-label">Wells in Registry</div>
                </div>
                <span class="stat-ticker-delta delta-neutral">TRACKED</span>
            </div>
            <div class="stat-ticker-item">
                <div class="stat-ticker-icon">📋</div>
                <div class="stat-ticker-info">
                    <div class="stat-ticker-value" style="color: #00ff87;" data-count="13">0</div>
                    <div class="stat-ticker-label">Active Modules</div>
                </div>
                <span class="stat-ticker-delta delta-up">ONLINE</span>
            </div>
            <div class="stat-ticker-item">
                <div class="stat-ticker-icon">🔬</div>
                <div class="stat-ticker-info">
                    <div class="stat-ticker-value" style="color: #a855f7;" data-count="4">0</div>
                    <div class="stat-ticker-label">Analysis Engines</div>
                </div>
                <span class="stat-ticker-delta delta-up">READY</span>
            </div>
        </div>

        <!-- MODULE CARDS GRID -->
        <section class="modules-section anim-4">
            <div class="section-header">
                <h2 class="section-title">Operational Modules</h2>
                <a href="#" class="section-view-all">View all modules →</a>
            </div>
            <div class="modules-grid">

                <a href="tripura_dashboard.php" class="module-card"
                   style="--card-accent-1:#ff8f00; --card-accent-2:#ffb04c; --card-glow:rgba(255,143,0,0.1); --card-icon-bg:rgba(255,143,0,0.1); --card-tag-bg:rgba(255,143,0,0.08);">
                    <div class="module-icon-wrap">🛢️</div>
                    <div class="module-meta">
                        <div class="module-title">Tripura Production Dashboard</div>
                        <div class="module-desc">Real-time field production telemetry with dome-wise oil, gas & water KPIs and trend charts.</div>
                    </div>
                    <div class="module-footer">
                        <span class="module-tag" style="color:#ffb04c; border-color:rgba(255,143,0,0.25);">Live Data</span>
                        <span class="module-arrow">→</span>
                    </div>
                </a>

                <a href="wellwise_data_history.php" class="module-card"
                   style="--card-accent-1:#00f5ff; --card-accent-2:#70faff; --card-glow:rgba(0,245,255,0.08); --card-icon-bg:rgba(0,245,255,0.08); --card-tag-bg:rgba(0,245,255,0.06);">
                    <div class="module-icon-wrap">🗂️</div>
                    <div class="module-meta">
                        <div class="module-title">Wellwise Data History</div>
                        <div class="module-desc">Browse production, pressure, and operational records for individual wells by date range.</div>
                    </div>
                    <div class="module-footer">
                        <span class="module-tag">Records</span>
                        <span class="module-arrow">→</span>
                    </div>
                </a>

                <a href="well_utility.php" class="module-card"
                   style="--card-accent-1:#a855f7; --card-accent-2:#c084fc; --card-glow:rgba(168,85,247,0.1); --card-icon-bg:rgba(168,85,247,0.08); --card-tag-bg:rgba(168,85,247,0.06);">
                    <div class="module-icon-wrap">⚙️</div>
                    <div class="module-meta">
                        <div class="module-title">Well DB Utility</div>
                        <div class="module-desc">Database management console for well records, batch operations, and data integrity checks.</div>
                    </div>
                    <div class="module-footer">
                        <span class="module-tag" style="color:#c084fc; border-color:rgba(168,85,247,0.25);">Admin</span>
                        <span class="module-arrow">→</span>
                    </div>
                </a>

                <a href="well_testing_diary.php" class="module-card"
                   style="--card-accent-1:#00ff87; --card-accent-2:#34d399; --card-glow:rgba(0,255,135,0.08); --card-icon-bg:rgba(0,255,135,0.08); --card-tag-bg:rgba(0,255,135,0.06);">
                    <div class="module-icon-wrap">🧪</div>
                    <div class="module-meta">
                        <div class="module-title">Well Testing Diary</div>
                        <div class="module-desc">Logs of well testing events, measurement results, and test performance exports.</div>
                    </div>
                    <div class="module-footer">
                        <span class="module-tag" style="color:#34d399; border-color:rgba(0,255,135,0.25);">Operations</span>
                        <span class="module-arrow">→</span>
                    </div>
                </a>

                <a href="workover.php" class="module-card"
                   style="--card-accent-1:#f472b6; --card-accent-2:#fb7185; --card-glow:rgba(244,114,182,0.08); --card-icon-bg:rgba(244,114,182,0.08); --card-tag-bg:rgba(244,114,182,0.06);">
                    <div class="module-icon-wrap">🔧</div>
                    <div class="module-meta">
                        <div class="module-title">Workover Diary</div>
                        <div class="module-desc">Track workover operations, intervention schedules, and rig movement logs for all wells.</div>
                    </div>
                    <div class="module-footer">
                        <span class="module-tag" style="color:#fb7185; border-color:rgba(244,114,182,0.25);">Field Ops</span>
                        <span class="module-arrow">→</span>
                    </div>
                </a>

                <a href="rfs_diary.php" class="module-card"
                   style="--card-accent-1:#facc15; --card-accent-2:#fde68a; --card-glow:rgba(250,204,21,0.08); --card-icon-bg:rgba(250,204,21,0.08); --card-tag-bg:rgba(250,204,21,0.06);">
                    <div class="module-icon-wrap">📋</div>
                    <div class="module-meta">
                        <div class="module-title">RFS Diary</div>
                        <div class="module-desc">Ready-for-service records capturing well completion status and flow test certifications.</div>
                    </div>
                    <div class="module-footer">
                        <span class="module-tag" style="color:#fde68a; border-color:rgba(250,204,21,0.25);">Completion</span>
                        <span class="module-arrow">→</span>
                    </div>
                </a>

                <a href="comprehensive_analysis.php" class="module-card"
                   style="--card-accent-1:#3b82f6; --card-accent-2:#60a5fa; --card-glow:rgba(59,130,246,0.1); --card-icon-bg:rgba(59,130,246,0.08); --card-tag-bg:rgba(59,130,246,0.06);">
                    <div class="module-icon-wrap">🔬</div>
                    <div class="module-meta">
                        <div class="module-title">Comprehensive Analysis</div>
                        <div class="module-desc">Gateway to Production Analysis and Reservoir Analysis with multi-well SBHP/FBHP charts.</div>
                    </div>
                    <div class="module-footer">
                        <span class="module-tag" style="color:#60a5fa; border-color:rgba(59,130,246,0.25);">Analytics</span>
                        <span class="module-arrow">→</span>
                    </div>
                </a>

                <a href="location_map.php" class="module-card"
                   style="--card-accent-1:#06b6d4; --card-accent-2:#22d3ee; --card-glow:rgba(6,182,212,0.08); --card-icon-bg:rgba(6,182,212,0.08); --card-tag-bg:rgba(6,182,212,0.06);">
                    <div class="module-icon-wrap">📍</div>
                    <div class="module-meta">
                        <div class="module-title">Well Location Registry</div>
                        <div class="module-desc">Geospatial coordinate database of all registered wells across the Tripura Asset.</div>
                    </div>
                    <div class="module-footer">
                        <span class="module-tag" style="color:#22d3ee; border-color:rgba(6,182,212,0.25);">Geospatial</span>
                        <span class="module-arrow">→</span>
                    </div>
                </a>

                <a href="dpr_analysis.php" class="module-card"
                   style="--card-accent-1:#fb923c; --card-accent-2:#fdba74; --card-glow:rgba(251,146,60,0.08); --card-icon-bg:rgba(251,146,60,0.08); --card-tag-bg:rgba(251,146,60,0.06);">
                    <div class="module-icon-wrap">📊</div>
                    <div class="module-meta">
                        <div class="module-title">DPR Analysis</div>
                        <div class="module-desc">Daily Production Report charts per well — oil, gas, water volumes and pressure trends.</div>
                    </div>
                    <div class="module-footer">
                        <span class="module-tag" style="color:#fdba74; border-color:rgba(251,146,60,0.25);">Reports</span>
                        <span class="module-arrow">→</span>
                    </div>
                </a>

            </div>
        </section>

        <!-- FIELD HIGHLIGHT STRIP -->
        <div class="highlight-strip anim-5">
            <div class="highlight-card">
                <div class="highlight-num" style="background: linear-gradient(135deg, var(--primary-light), var(--secondary-light)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;" data-count="9">0</div>
                <div class="highlight-label">Producing Fields</div>
                <div class="highlight-sub">↑ Agartala Dome, Baramura, Konaban + 6 more</div>
            </div>
            <div class="highlight-card">
                <div class="highlight-num" style="color: #00ff87;" data-count="246">0</div>
                <div class="highlight-label">CSV Records Loaded</div>
                <div class="highlight-sub">↑ Pressure.csv + RFS dataset synced</div>
            </div>
            <div class="highlight-card">
                <div class="highlight-num" style="color: var(--secondary-light);" data-count="5">0</div>
                <div class="highlight-label">Diary Registers Active</div>
                <div class="highlight-sub">Testing · Workover · RFS · Utility · Details</div>
            </div>
        </div>

        <!-- BOTTOM GRID: ACTIVITY + QUICK ACTIONS -->
        <div class="bottom-grid anim-6">

            <!-- Activity Feed -->
            <div class="activity-feed">
                <div class="section-header" style="margin-bottom: 16px;">
                    <h2 class="section-title" style="font-size: 1rem;">Recent System Activity</h2>
                    <span style="font-size: 0.72rem; color: var(--text-muted);">Auto-refresh: 30s</span>
                </div>
                <div class="feed-item">
                    <div class="feed-dot" style="background: #00ff87;"></div>
                    <div class="feed-content">
                        <strong>Pressure CSV dataset loaded</strong>
                        <span>Production Analysis engine initialized — 9 fields, 87 wells indexed</span>
                    </div>
                    <div class="feed-time">Now</div>
                </div>
                <div class="feed-item">
                    <div class="feed-dot" style="background: var(--primary);"></div>
                    <div class="feed-content">
                        <strong>DPR Analysis module accessed</strong>
                        <span>Wellwise daily production charts rendered successfully</span>
                    </div>
                    <div class="feed-time">12m ago</div>
                </div>
                <div class="feed-item">
                    <div class="feed-dot" style="background: var(--secondary);"></div>
                    <div class="feed-content">
                        <strong>Workover diary entry logged</strong>
                        <span>New intervention record added for Agartala Dome well</span>
                    </div>
                    <div class="feed-time">1h ago</div>
                </div>
                <div class="feed-item">
                    <div class="feed-dot" style="background: #a855f7;"></div>
                    <div class="feed-content">
                        <strong>Well Testing Diary exported</strong>
                        <span>SheetJS Excel export completed — 23 test records</span>
                    </div>
                    <div class="feed-time">3h ago</div>
                </div>
                <div class="feed-item">
                    <div class="feed-dot" style="background: var(--text-muted);"></div>
                    <div class="feed-content">
                        <strong>System login recorded</strong>
                        <span>User <strong style="color: var(--text-color);"><?= htmlspecialchars($username) ?></strong> authenticated via portal</span>
                    </div>
                    <div class="feed-time">Today</div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="quick-actions">
                <div class="section-header" style="margin-bottom: 4px;">
                    <h2 class="section-title" style="font-size: 1rem;">Quick Actions</h2>
                </div>
                <a href="tripura_dashboard.php" class="quick-btn">
                    <div class="q-icon">🛢️</div>
                    View Production Dashboard
                    <span class="q-arrow">›</span>
                </a>
                <a href="wellwise_analysis.php" class="quick-btn">
                    <div class="q-icon">📈</div>
                    Wellwise Pressure Analysis
                    <span class="q-arrow">›</span>
                </a>
                <a href="sandwise_analysis.php" class="quick-btn">
                    <div class="q-icon">🏔️</div>
                    Sandwise Reservoir Analysis
                    <span class="q-arrow">›</span>
                </a>
                <a href="well_testing_diary.php" class="quick-btn">
                    <div class="q-icon">🧪</div>
                    Log Well Test Entry
                    <span class="q-arrow">›</span>
                </a>
                <a href="workover_diary.php" class="quick-btn">
                    <div class="q-icon">🔧</div>
                    Workover Diary Entry
                    <span class="q-arrow">›</span>
                </a>
                <a href="location_map.php" class="quick-btn">
                    <div class="q-icon">📍</div>
                    Well Location Registry
                    <span class="q-arrow">›</span>
                </a>
                <a href="change_password.php" class="quick-btn">
                    <div class="q-icon">🔐</div>
                    Account Settings
                    <span class="q-arrow">›</span>
                </a>
            </div>
        </div>

        <!-- FOOTER -->
        <footer class="site-footer">
            <div class="footer-brand">
                <span>ONGC</span> Tripura Asset — Well Data Analytics Portal
            </div>
            <div style="font-size: 0.75rem; color: rgba(148,163,184,0.5); display: flex; gap: 20px;">
                <span>🔒 Secure Session</span>
                <span>⚡ PHP + MySQL</span>
                <span>📊 Chart.js v4</span>
            </div>
            <div class="footer-meta">
                Oil & Natural Gas Corporation Ltd.<br>
                Tripura Asset Field Command System
            </div>
        </footer>

    </div><!-- /.main-content -->
</div><!-- /.app-shell -->

<?php if (!$loggedIn) { ?>
<!-- ACCESS LOCK OVERLAY -->
<div class="lock-overlay">
    <div class="lock-card">
        <div class="lock-icon">🔐</div>
        <div class="lock-title">Secure Terminal Access</div>
        <div class="lock-sub">
            This command center is restricted to authorized ONGC personnel only.<br>
            Please authenticate to proceed. For account creation, contact your local database administrator.
        </div>
        <a href="login.php" class="lock-btn">Login to Terminal</a>
    </div>
</div>
<?php } ?>

<script>
/* ─── LIVE CLOCK ─── */
function updateClock() {
    const now = new Date();
    const h = String(now.getHours()).padStart(2, '0');
    const m = String(now.getMinutes()).padStart(2, '0');
    const s = String(now.getSeconds()).padStart(2, '0');
    const el = document.getElementById('clock-time');
    if (el) el.textContent = `${h}:${m}:${s}`;
}
setInterval(updateClock, 1000);
updateClock();

/* ─── ANIMATED COUNTER ─── */
function animateCount(el, target, duration = 1400) {
    let start = 0;
    const step = target / (duration / 16);
    const timer = setInterval(() => {
        start += step;
        if (start >= target) {
            el.textContent = target;
            clearInterval(timer);
        } else {
            el.textContent = Math.floor(start);
        }
    }, 16);
}

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            const targets = entry.target.querySelectorAll('[data-count]');
            targets.forEach(el => {
                animateCount(el, parseInt(el.dataset.count));
                delete el.dataset.count;
            });
            observer.unobserve(entry.target);
        }
    });
}, { threshold: 0.3 });

document.querySelectorAll('.stat-ticker, .highlight-strip').forEach(el => observer.observe(el));

/* ─── PARTICLE CANVAS ─── */
const canvas = document.getElementById('hero-canvas');
const ctx = canvas.getContext('2d');

let W, H, particles = [];

function resize() {
    W = canvas.width = window.innerWidth;
    H = canvas.height = window.innerHeight;
}
resize();
window.addEventListener('resize', resize);

const COLORS = ['rgba(0,245,255,', 'rgba(255,143,0,', 'rgba(168,85,247,', 'rgba(0,255,135,'];

function Particle() {
    this.x = Math.random() * W;
    this.y = Math.random() * H;
    this.r = Math.random() * 1.5 + 0.3;
    this.vx = (Math.random() - 0.5) * 0.4;
    this.vy = (Math.random() - 0.5) * 0.4;
    this.color = COLORS[Math.floor(Math.random() * COLORS.length)];
    this.alpha = Math.random() * 0.5 + 0.1;
    this.life = Math.random() * 200 + 100;
    this.age = 0;
}

Particle.prototype.draw = function() {
    ctx.beginPath();
    ctx.arc(this.x, this.y, this.r, 0, Math.PI * 2);
    ctx.fillStyle = this.color + this.alpha + ')';
    ctx.fill();
};

Particle.prototype.update = function() {
    this.x += this.vx;
    this.y += this.vy;
    this.age++;
    if (this.x < 0 || this.x > W) this.vx *= -1;
    if (this.y < 0 || this.y > H) this.vy *= -1;
    return this.age < this.life;
};

for (let i = 0; i < 120; i++) particles.push(new Particle());

function connectParticles() {
    for (let i = 0; i < particles.length; i++) {
        for (let j = i + 1; j < particles.length; j++) {
            const dx = particles[i].x - particles[j].x;
            const dy = particles[i].y - particles[j].y;
            const dist = Math.sqrt(dx * dx + dy * dy);
            if (dist < 140) {
                ctx.strokeStyle = `rgba(0,245,255,${0.06 * (1 - dist / 140)})`;
                ctx.lineWidth = 0.5;
                ctx.beginPath();
                ctx.moveTo(particles[i].x, particles[i].y);
                ctx.lineTo(particles[j].x, particles[j].y);
                ctx.stroke();
            }
        }
    }
}

function animateParticles() {
    ctx.clearRect(0, 0, W, H);
    particles = particles.filter(p => p.update());
    while (particles.length < 120) particles.push(new Particle());
    connectParticles();
    particles.forEach(p => p.draw());
    requestAnimationFrame(animateParticles);
}
animateParticles();
</script>

</body>
</html>
