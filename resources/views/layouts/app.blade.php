<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'CargoTrace' }} · CargoTrace Enterprise</title>
    
    <!-- Enterprise Fonts: Plus Jakarta Sans & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>

    @yield('head')

    <style>
        :root {
            /* Strict Light Mode Palette */
            --bg-page: #F8FAFC;
            --bg-page-subtle: #F1F5F9;
            --surface: #FFFFFF;
            --border-subtle: #E2E8F0;
            --border-muted: #CBD5E1;
            
            /* Text Hierarchy */
            --text-heading: #1E293B;  /* Slate-800 */
            --text-body: #334155;     /* Slate-700 */
            --text-muted: #64748B;    /* Slate-500 */
            --text-subtle: #94A3B8;   /* Slate-400 */
            
            /* Primary Brand (Corporate Blue) */
            --primary: #2563EB;
            --primary-hover: #1D4ED8;
            --primary-soft: #EFF6FF;
            --primary-border: #BFDBFE;
            --primary-text: #1E40AF;

            /* Accent & Alert Status */
            --alert-amber: #D97706;
            --alert-amber-soft: #FFFBEB;
            --alert-amber-border: #FDE68A;
            --alert-amber-text: #B45309;

            --status-success: #059669;
            --status-success-soft: #ECFDF5;
            --status-success-border: #A7F3D0;
            --status-success-text: #047857;

            --status-danger: #DC2626;
            --status-danger-soft: #FEF2F2;
            --status-danger-border: #FECACA;
            --status-danger-text: #B91C1C;

            /* Layout Measurements */
            --sidebar-width: 260px;
            --topbar-height: 64px;
            --radius-sm: 6px;
            --radius-md: 10px;
            --radius-lg: 14px;
            --radius-xl: 18px;
            
            /* Elevation */
            --shadow-subtle: 0 1px 2px 0 rgba(0, 0, 0, 0.04);
            --shadow-card: 0 1px 3px 0 rgba(15, 23, 42, 0.06), 0 1px 2px -1px rgba(15, 23, 42, 0.04);
            --shadow-float: 0 10px 25px -5px rgba(15, 23, 42, 0.08), 0 8px 10px -6px rgba(15, 23, 42, 0.04);
            --shadow-dropdown: 0 12px 28px rgba(15, 23, 42, 0.12);

            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            font-synthesis: none;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: var(--bg-page);
            color: var(--text-body);
            min-height: 100vh;
            line-height: 1.5;
            font-size: 14px;
        }

        a {
            color: var(--primary);
            text-decoration: none;
            transition: color 0.15s ease;
        }
        a:hover {
            color: var(--primary-hover);
        }

        button, input, select, textarea {
            font-family: inherit;
            font-size: inherit;
        }

        /* Monospace Utility */
        .font-mono, .code-text, .tracking-number, .timestamp, .geo-coord {
            font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace !important;
            letter-spacing: -0.02em;
        }

        .tracking-number {
            font-weight: 600;
            color: var(--text-heading);
            background: #F1F5F9;
            padding: 3px 7px;
            border-radius: 5px;
            border: 1px solid var(--border-subtle);
            font-size: 12.5px;
            display: inline-block;
        }

        /* Shell & Navigation */
        .shell {
            display: grid;
            grid-template-columns: var(--sidebar-width) minmax(0, 1fr);
            min-height: 100vh;
        }

        .sidebar {
            position: sticky;
            top: 0;
            height: 100vh;
            background: var(--surface);
            border-right: 1px solid var(--border-subtle);
            padding: 24px 16px;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            z-index: 30;
        }

        .brand-container {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 10px 22px;
            border-bottom: 1px solid var(--border-subtle);
            margin-bottom: 20px;
            text-decoration: none;
        }

        .brand-icon {
            width: 36px;
            height: 36px;
            border-radius: 9px;
            background: linear-gradient(135deg, #2563EB, #1D4ED8);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #FFFFFF;
            box-shadow: 0 3px 8px rgba(37, 99, 235, 0.25);
            flex-shrink: 0;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
        }

        .brand-title {
            font-size: 18px;
            font-weight: 800;
            letter-spacing: -0.03em;
            color: var(--text-heading);
            line-height: 1.2;
        }

        .brand-title span {
            color: var(--primary);
        }

        .brand-badge {
            font-size: 10px;
            font-weight: 600;
            color: var(--text-muted);
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .side-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--text-subtle);
            padding: 16px 12px 6px;
        }

        .nav-list {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 40px;
            padding: 8px 12px;
            border-radius: var(--radius-sm);
            color: var(--text-muted);
            font-size: 13.5px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .nav-item:hover {
            background-color: var(--bg-page-subtle);
            color: var(--text-heading);
        }

        .nav-item.active {
            background-color: var(--primary-soft);
            color: var(--primary);
            font-weight: 600;
        }

        .nav-item .lucide {
            width: 18px;
            height: 18px;
            stroke-width: 2px;
            flex-shrink: 0;
        }

        .sidebar-footer {
            margin-top: auto;
            padding-top: 20px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .sidebar-card {
            background: var(--bg-page);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-md);
            padding: 14px;
            font-size: 12px;
            color: var(--text-muted);
            line-height: 1.5;
        }

        .sidebar-card-title {
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 600;
            color: var(--text-heading);
            margin-bottom: 4px;
        }

        /* Main Workspace */
        .main {
            min-width: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .topbar {
            height: var(--topbar-height);
            background: var(--surface);
            border-bottom: 1px solid var(--border-subtle);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: var(--text-muted);
        }

        .breadcrumb a {
            color: var(--text-muted);
            text-decoration: none;
        }
        .breadcrumb a:hover {
            color: var(--text-heading);
        }

        .breadcrumb-separator {
            color: var(--text-subtle);
        }

        .breadcrumb-current {
            font-weight: 600;
            color: var(--text-heading);
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #E0E7FF;
            color: var(--primary);
            font-weight: 700;
            font-size: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #C7D2FE;
        }

        .user-meta {
            display: flex;
            flex-direction: column;
            line-height: 1.25;
        }

        .user-name {
            font-weight: 600;
            font-size: 13.5px;
            color: var(--text-heading);
        }

        .user-role-badge {
            font-size: 11px;
            font-weight: 500;
            color: var(--text-muted);
            text-transform: capitalize;
        }

        /* Content Area */
        .content {
            padding: 32px;
            max-width: 1280px;
            width: 100%;
            margin: 0 auto;
            flex: 1;
        }

        /* Typography & Headings */
        .page-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .welcome-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 600;
            color: var(--primary);
            background: var(--primary-soft);
            padding: 4px 10px;
            border-radius: 999px;
            margin-bottom: 8px;
            border: 1px solid var(--primary-border);
        }

        .headline {
            font-size: 26px;
            font-weight: 700;
            letter-spacing: -0.03em;
            color: var(--text-heading);
            line-height: 1.25;
        }

        .lead {
            font-size: 14px;
            color: var(--text-muted);
            margin-top: 6px;
            max-width: 720px;
            line-height: 1.6;
        }

        /* Enterprise Cards & Panels */
        .card, .panel {
            background: var(--surface);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-card);
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .card {
            padding: 20px;
        }

        .panel {
            padding: 24px;
            margin-top: 20px;
        }

        .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 18px;
            padding-bottom: 14px;
            border-bottom: 1px solid var(--border-subtle);
        }

        .panel-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--text-heading);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* KPI Metric Cards */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .kpi-card {
            background: var(--surface);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-lg);
            padding: 20px;
            box-shadow: var(--shadow-card);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 120px;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-float);
        }

        .kpi-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .kpi-label {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .kpi-icon-wrap {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .kpi-icon-blue {
            background: #EFF6FF;
            color: #2563EB;
            border: 1px solid #DBEAFE;
        }
        .kpi-icon-amber {
            background: #FFFBEB;
            color: #D97706;
            border: 1px solid #FEF3C7;
        }
        .kpi-icon-emerald {
            background: #ECFDF5;
            color: #059669;
            border: 1px solid #D1FAE5;
        }
        .kpi-icon-rose {
            background: #FEF2F2;
            color: #DC2626;
            border: 1px solid #FEE2E2;
        }

        .kpi-value {
            font-size: 28px;
            font-weight: 800;
            color: var(--text-heading);
            letter-spacing: -0.03em;
            margin-top: 10px;
            line-height: 1.1;
        }

        .kpi-subtitle {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 6px;
        }

        /* Buttons */
        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 38px;
            padding: 8px 16px;
            border-radius: var(--radius-sm);
            background: var(--primary);
            color: #FFFFFF !important;
            font-size: 13.5px;
            font-weight: 600;
            border: 1px solid var(--primary);
            cursor: pointer;
            text-decoration: none;
            transition: all 0.15s ease;
            box-shadow: var(--shadow-subtle);
        }

        .button:hover {
            background: var(--primary-hover);
            border-color: var(--primary-hover);
            transform: translateY(-1px);
        }

        .button:focus-visible, input:focus-visible, select:focus-visible, textarea:focus-visible {
            outline: 2px solid var(--primary);
            outline-offset: 2px;
        }

        .button-secondary {
            background: #FFFFFF !important;
            color: var(--text-heading) !important;
            border: 1px solid var(--border-subtle);
        }

        .button-secondary:hover {
            background: var(--bg-page) !important;
            border-color: var(--border-muted);
        }

        .button-danger {
            background: #DC2626 !important;
            border-color: #DC2626 !important;
            color: #FFFFFF !important;
        }

        .button-danger:hover {
            background: #B91C1C !important;
            border-color: #B91C1C !important;
        }

        .button-sm {
            min-height: 32px;
            padding: 5px 12px;
            font-size: 12.5px;
        }

        /* Form Controls */
        .field {
            margin-bottom: 16px;
        }

        .field label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-heading);
            margin-bottom: 6px;
        }

        .field input, .field select, .field textarea {
            width: 100%;
            min-height: 40px;
            padding: 8px 12px;
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-sm);
            background: var(--surface);
            color: var(--text-heading);
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .field input:focus, .field select:focus, .field textarea:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
            outline: none;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        /* Pill Status Badges (Strict Soft Pastel with High-Contrast Text) */
        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-pill::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            display: inline-block;
        }

        /* Delivered -> Soft Emerald */
        .status-delivered, .status-pill-delivered, .status-pill.delivered {
            background: var(--status-success-soft);
            color: var(--status-success-text);
            border: 1px solid var(--status-success-border);
        }
        .status-delivered::before, .status-pill-delivered::before, .status-pill.delivered::before {
            background: var(--status-success);
        }

        /* In Transit -> Soft Corporate Blue */
        .status-in-transit, .status-pill-in-transit, .status-pill.in-transit, .status-transit {
            background: var(--primary-soft);
            color: var(--primary-text);
            border: 1px solid var(--primary-border);
        }
        .status-in-transit::before, .status-pill-in-transit::before, .status-pill.in-transit::before, .status-transit::before {
            background: var(--primary);
        }

        /* Pending / Created / Booked -> Soft Amber */
        .status-pending, .status-pill-pending, .status-pill.pending, .status-created, .status-booked {
            background: var(--alert-amber-soft);
            color: var(--alert-amber-text);
            border: 1px solid var(--alert-amber-border);
        }
        .status-pending::before, .status-pill-pending::before, .status-pill.pending::before, .status-created::before, .status-booked::before {
            background: var(--alert-amber);
        }

        /* Delayed / Exception -> Soft Rose */
        .status-delayed, .status-pill-delayed, .status-pill.delayed, .status-exception, .status-danger {
            background: var(--status-danger-soft);
            color: var(--status-danger-text);
            border: 1px solid var(--status-danger-border);
        }
        .status-delayed::before, .status-pill-delayed::before, .status-pill.delayed::before, .status-danger::before {
            background: var(--status-danger);
        }

        /* Tables */
        .table-wrap {
            overflow-x: auto;
            border-radius: var(--radius-md);
        }

        .data-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            min-width: 680px;
        }

        .data-table th {
            background: var(--bg-page-subtle);
            color: var(--text-muted);
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 12px 18px;
            border-bottom: 1px solid var(--border-subtle);
            text-align: left;
            white-space: nowrap;
        }

        .data-table td {
            padding: 14px 18px;
            border-bottom: 1px solid var(--border-subtle);
            color: var(--text-body);
            font-size: 13.5px;
            background: var(--surface);
            transition: background 0.15s ease;
        }

        .data-table tr:last-child td {
            border-bottom: none;
        }

        .data-table tbody tr:hover td {
            background: #F8FAFC;
        }

        .table-link {
            color: var(--primary);
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .table-link:hover {
            color: var(--primary-hover);
            text-decoration: underline;
        }

        /* Empty State */
        .empty-state {
            padding: 48px 24px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: var(--text-muted);
        }

        .empty-state-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: var(--bg-page-subtle);
            color: var(--text-muted);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
            border: 1px solid var(--border-subtle);
        }

        .empty-state-title {
            font-size: 15px;
            font-weight: 600;
            color: var(--text-heading);
            margin-bottom: 4px;
        }

        .empty-state-desc {
            font-size: 13px;
            max-width: 420px;
            line-height: 1.5;
        }

        /* Alerts & Flash */
        .alert {
            background: var(--status-danger-soft);
            color: var(--status-danger-text);
            border: 1px solid var(--status-danger-border);
            padding: 14px 16px;
            border-radius: var(--radius-md);
            font-size: 13.5px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: var(--status-success-soft);
            color: var(--status-success-text);
            border-color: var(--status-success-border);
        }

        .error {
            color: var(--status-danger);
            font-size: 12px;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        /* Auth Layout (Strict Light Theme) */
        .auth-wrap {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: var(--bg-page);
        }

        .auth-story {
            background: #FFFFFF;
            border-right: 1px solid var(--border-subtle);
            padding: clamp(40px, 6vw, 80px);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .auth-story::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #2563EB, #38BDF8);
        }

        .auth-story h1 {
            font-size: clamp(34px, 4.5vw, 48px);
            font-weight: 800;
            letter-spacing: -0.035em;
            color: var(--text-heading);
            line-height: 1.15;
            margin: 28px 0 16px;
        }

        .auth-story p {
            color: var(--text-muted);
            font-size: 16px;
            line-height: 1.6;
            max-width: 480px;
        }

        .auth-form-wrap {
            padding: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--bg-page);
        }

        .auth-form {
            width: 100%;
            max-width: 420px;
            background: var(--surface);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-xl);
            padding: 36px;
            box-shadow: var(--shadow-card);
        }

        .auth-form h2 {
            font-size: 24px;
            font-weight: 800;
            color: var(--text-heading);
            letter-spacing: -0.025em;
            margin-bottom: 6px;
        }

        .auth-form .sub {
            color: var(--text-muted);
            font-size: 13.5px;
            margin-bottom: 24px;
        }

        .small-link {
            font-size: 13px;
            color: var(--text-muted);
            text-align: center;
            margin-top: 20px;
        }

        /* Stepper & Vertical Timeline */
        .timeline {
            position: relative;
            padding-left: 28px;
        }

        .timeline::before {
            content: '';
            position: absolute;
            top: 10px;
            bottom: 10px;
            left: 10px;
            width: 2px;
            background: var(--border-subtle);
        }

        .timeline-item {
            position: relative;
            margin-bottom: 20px;
        }

        .timeline-item:last-child {
            margin-bottom: 0;
        }

        .timeline-dot {
            position: absolute;
            left: -28px;
            top: 4px;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: var(--surface);
            border: 2px solid var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            z-index: 2;
        }

        .timeline-dot.completed {
            background: var(--primary);
            color: #FFFFFF;
        }

        .timeline-dot.current {
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.18);
        }

        /* Language Switcher */
        .lang-switcher {
            position: relative;
            display: inline-block;
        }
        .lang-trigger {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            min-height: 32px;
            padding: 5px 10px;
            background: #FFFFFF;
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-sm);
            color: var(--text-heading);
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .lang-trigger:hover {
            background: var(--bg-page);
            border-color: var(--border-muted);
        }
        .lang-menu {
            display: none;
            position: absolute;
            right: 0;
            top: calc(100% + 6px);
            min-width: 190px;
            background: #FFFFFF;
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-dropdown);
            padding: 6px;
            z-index: 60;
        }
        .lang-switcher.open .lang-menu {
            display: block;
        }
        .lang-option {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 10px;
            border-radius: var(--radius-sm);
            color: var(--text-body);
            font-size: 13px;
            text-decoration: none;
            transition: background 0.12s ease;
        }
        .lang-option:hover {
            background: var(--bg-page);
            color: var(--text-heading);
        }
        .lang-option.active {
            background: var(--primary-soft);
            color: var(--primary);
            font-weight: 600;
        }
        .lang-code {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 26px;
            height: 20px;
            border-radius: 4px;
            background: var(--bg-page-subtle);
            border: 1px solid var(--border-subtle);
            font-size: 11px;
            font-weight: 700;
            color: var(--text-heading);
        }
        .lang-option.active .lang-code {
            background: #DBEAFE;
            border-color: var(--primary-border);
            color: var(--primary);
        }

        /* Print Media Styles for Clean Receipts */
        @media print {
            @page {
                margin: 12mm;
            }
            body {
                background: #FFFFFF !important;
                color: #1E293B !important;
            }
            .sidebar, .topbar, .no-print, .receipt-actions {
                display: none !important;
            }
            .shell {
                display: block !important;
            }
            .main, .content {
                padding: 0 !important;
                margin: 0 !important;
                max-width: 100% !important;
            }
            .receipt-sheet {
                box-shadow: none !important;
                border: 1px solid #CBD5E1 !important;
                margin: 0 auto !important;
                width: 100% !important;
                max-width: 100% !important;
            }
        }

        /* Responsive Breakpoints */
        @media (max-width: 1024px) {
            .shell {
                grid-template-columns: 220px minmax(0, 1fr);
            }
            .kpi-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 768px) {
            .shell {
                display: block;
            }
            .sidebar {
                position: static;
                height: auto;
                width: 100%;
                border-right: none;
                border-bottom: 1px solid var(--border-subtle);
                padding: 14px 18px;
            }
            .brand-container {
                margin-bottom: 12px;
                padding-bottom: 12px;
            }
            .nav-list {
                flex-direction: row;
                flex-wrap: wrap;
                gap: 6px;
            }
            .nav-item {
                padding: 6px 10px;
                font-size: 12.5px;
            }
            .side-label, .sidebar-footer {
                display: none;
            }
            .topbar {
                padding: 0 18px;
            }
            .content {
                padding: 20px 16px;
            }
            .kpi-grid, .form-grid {
                grid-template-columns: 1fr;
            }
            .auth-wrap {
                grid-template-columns: 1fr;
            }
            .auth-story {
                display: none;
            }
            .auth-form-wrap {
                padding: 24px 16px;
            }
        }
    </style>
</head>
<body>
    @yield('body')

    <!-- Auto initialize Lucide Icons and Language Switcher on DOM load -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
            document.querySelectorAll('[data-lang-switcher]').forEach(function (switcher) {
                var btn = switcher.querySelector('.lang-trigger');
                if (!btn) return;
                btn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    var isOpen = switcher.classList.toggle('open');
                    btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                });
            });
            document.addEventListener('click', function () {
                document.querySelectorAll('[data-lang-switcher].open').forEach(function (s) {
                    s.classList.remove('open');
                    var b = s.querySelector('.lang-trigger');
                    if (b) b.setAttribute('aria-expanded', 'false');
                });
            });
        });
    </script>
</body>
</html>
