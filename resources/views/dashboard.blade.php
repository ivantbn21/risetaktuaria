<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>File Management Dashboard</title>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js?v={{ time() }}"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        :root {
            --background: 0 0% 100%;
            --foreground: 0 0% 3.9%;
            --card: 0 0% 100%;
            --card-foreground: 0 0% 3.9%;
            --popover: 0 0% 100%;
            --popover-foreground: 0 0% 3.9%;
            --primary: 0 0% 9%;
            --primary-foreground: 0 0% 98%;
            --secondary: 0 0% 96.1%;
            --secondary-foreground: 0 0% 9%;
            --muted: 0 0% 96.1%;
            --muted-foreground: 0 0% 45.1%;
            --accent: 0 0% 96.1%;
            --accent-foreground: 0 0% 9%;
            --destructive: 0 84.2% 60.2%;
            --destructive-foreground: 0 0% 98%;
            --border: 0 0% 89.8%;
            --input: 0 0% 89.8%;
            --ring: 0 0% 3.9%;
            --radius: 0.5rem;
        }

        .dark {
            --background: 0 0% 3.9%;
            --foreground: 0 0% 98%;
            --card: 0 0% 3.9%;
            --card-foreground: 0 0% 98%;
            --popover: 0 0% 3.9%;
            --popover-foreground: 0 0% 98%;
            --primary: 0 0% 98%;
            --primary-foreground: 0 0% 9%;
            --secondary: 0 0% 14.9%;
            --secondary-foreground: 0 0% 98%;
            --muted: 0 0% 14.9%;
            --muted-foreground: 0 0% 63.9%;
            --accent: 0 0% 14.9%;
            --accent-foreground: 0 0% 98%;
            --destructive: 0 62.8% 30.6%;
            --destructive-foreground: 0 0% 98%;
            --border: 0 0% 14.9%;
            --input: 0 0% 14.9%;
            --ring: 0 0% 83.1%;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: hsl(var(--background));
            color: hsl(var(--foreground));
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        body.dark {
            color-scheme: dark;
        }

        .app-container {
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: hsl(var(--card));
            border-right: 1px solid hsl(var(--border));
            display: flex;
            flex-direction: column;
            padding: 1.5rem 1rem;
        }

        .logo {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 2rem;
            padding: 0 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn {
            padding: 0.625rem 1rem;
            border-radius: var(--radius);
            border: none;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.15s;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            width: 100%;
        }

        .btn-primary {
            background: hsl(var(--primary));
            color: hsl(var(--primary-foreground));
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }

        .btn-primary:hover {
            background: hsl(var(--primary) / 0.9);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .btn-ghost {
            background: transparent;
            color: hsl(var(--foreground));
            justify-content: flex-start;
        }

        .btn-ghost:hover {
            background: hsl(var(--accent));
        }

        .btn-ghost.active {
            background: hsl(var(--accent));
            color: hsl(var(--accent-foreground));
        }

        .btn-destructive {
            background: hsl(var(--destructive));
            color: white;
            font-size: 0.8125rem;
            padding: 0.5rem 0.875rem;
        }

        .btn-destructive:hover {
            background: hsl(var(--destructive) / 0.9);
        }

        .sidebar-section {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
            margin-bottom: 1.5rem;
        }

        .divider {
            height: 1px;
            background: hsl(var(--border));
            margin: 1rem 0;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .header {
            background: hsl(var(--card));
            border-bottom: 1px solid hsl(var(--border));
            padding: 1.5rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            font-size: 1.875rem;
            font-weight: 700;
            letter-spacing: -0.025em;
        }

        .search-box {
            position: relative;
            width: 320px;
        }

        .search-box input {
            width: 100%;
            padding: 0.625rem 1rem 0.625rem 2.5rem;
            border: 1px solid hsl(var(--border));
            border-radius: var(--radius);
            font-size: 0.875rem;
            background: hsl(var(--background));
            transition: all 0.15s;
        }

        .search-box input:focus {
            outline: none;
            border-color: hsl(var(--ring));
            box-shadow: 0 0 0 3px hsl(var(--ring) / 0.1);
        }

        .search-box i {
            position: absolute;
            left: 0.875rem;
            top: 50%;
            transform: translateY(-50%);
            color: hsl(var(--muted-foreground));
        }

        .content-area {
            flex: 1;
            overflow-y: auto;
            padding: 2rem;
            background: hsl(var(--muted) / 0.3);
            position: relative;
            transition: all 0.2s;
        }

        .content-area.drag-over {
            background: hsl(var(--primary) / 0.05);
            border: 2px dashed hsl(var(--primary));
        }

        .content-area.drag-over::after {
            content: '📤 Drop files here to upload';
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 600;
            color: hsl(var(--primary));
            background: hsl(var(--background) / 0.95);
            pointer-events: none;
        }

        .tabs {
            display: inline-flex;
            background: hsl(var(--muted));
            padding: 0.25rem;
            border-radius: var(--radius);
            margin-bottom: 1.5rem;
        }

        .tab {
            padding: 0.5rem 1rem;
            border: none;
            background: transparent;
            border-radius: calc(var(--radius) - 2px);
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            color: hsl(var(--muted-foreground));
            transition: all 0.15s;
        }

        .tab.active {
            background: hsl(var(--background));
            color: hsl(var(--foreground));
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        /* File Grid */
        .file-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1.25rem;
        }

        .file-card {
            background: hsl(var(--card));
            border: 1px solid hsl(var(--border));
            border-radius: calc(var(--radius) + 2px);
            padding: 1.25rem;
            cursor: pointer;
            transition: all 0.2s;
            position: relative;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }

        .file-card:hover {
            border-color: hsl(var(--foreground) / 0.2);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transform: translateY(-2px);
        }

        .file-card[style*="cursor: pointer"]:active {
            transform: translateY(0);
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        }

        .file-card.selected, .file-list-item.selected {
            background: hsl(var(--accent));
            border-color: hsl(var(--primary));
            box-shadow: 0 0 0 2px hsl(var(--primary) / 0.2);
        }

        /* Preview Modal */
        .preview-modal {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.9);
            backdrop-filter: blur(8px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 100;
            padding: 2rem;
        }

        .preview-content {
            background: hsl(var(--card));
            border: 1px solid hsl(var(--border));
            border-radius: calc(var(--radius) + 4px);
            max-width: 90vw;
            max-height: 90vh;
            overflow: auto;
            position: relative;
        }

        .preview-header {
            padding: 1.5rem;
            border-bottom: 1px solid hsl(var(--border));
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            background: hsl(var(--card));
            z-index: 10;
        }

        .preview-body {
            padding: 2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 400px;
        }

        .preview-body img {
            max-width: 100%;
            max-height: 70vh;
            object-fit: contain;
        }

        .preview-body iframe {
            width: 100%;
            height: 70vh;
            border: none;
        }

        .preview-body pre {
            background: hsl(var(--muted));
            padding: 1.5rem;
            border-radius: var(--radius);
            overflow: auto;
            max-width: 100%;
            font-family: 'Courier New', monospace;
            font-size: 0.875rem;
        }

        .file-icon {
            font-size: 3rem;
            text-align: center;
            margin-bottom: 1rem;
        }

        .file-name {
            font-weight: 600;
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
            word-break: break-word;
        }

        .file-meta {
            font-size: 0.8125rem;
            color: hsl(var(--muted-foreground));
        }

        .file-actions {
            position: absolute;
            top: 1rem;
            right: 1rem;
            display: flex;
            gap: 0.25rem;
        }

        .icon-btn {
            width: 2rem;
            height: 2rem;
            border: 1px solid hsl(var(--border));
            background: hsl(var(--background));
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.15s;
        }

        .icon-btn:hover {
            background: hsl(var(--accent));
            border-color: hsl(var(--ring));
        }

        /* File List */
        .file-list {
            background: hsl(var(--card));
            border: 1px solid hsl(var(--border));
            border-radius: calc(var(--radius) + 2px);
            overflow: hidden;
        }

        .file-list-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 1.25rem;
            border-bottom: 1px solid hsl(var(--border));
            transition: background 0.15s;
        }

        .file-list-item:last-child {
            border-bottom: none;
        }

        .file-list-item:hover {
            background: hsl(var(--muted));
        }

        .file-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .file-info-icon {
            font-size: 1.5rem;
        }

        .file-info-details strong {
            font-weight: 500;
            font-size: 0.875rem;
        }

        .file-info-details span {
            font-size: 0.8125rem;
            color: hsl(var(--muted-foreground));
            margin-left: 0.5rem;
        }

        /* Modal */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(4px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 50;
        }

        .modal {
            background: hsl(var(--card));
            border: 1px solid hsl(var(--border));
            border-radius: calc(var(--radius) + 4px);
            width: 90%;
            max-width: 480px;
            padding: 2rem;
            box-shadow: 0 20px 50px rgba(0,0,0,0.4);
        }

        .dark .modal {
            box-shadow: 0 20px 50px rgba(0,0,0,0.8);
        }

        .modal h2 {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .form-input, .form-textarea, .form-select {
            width: 100%;
            padding: 0.625rem 0.875rem;
            border: 1px solid hsl(var(--border));
            border-radius: var(--radius);
            font-size: 0.875rem;
            font-family: inherit;
            background: hsl(var(--background));
            transition: all 0.15s;
        }

        .form-input:focus, .form-textarea:focus, .form-select:focus {
            outline: none;
            border-color: hsl(var(--ring));
            box-shadow: 0 0 0 3px hsl(var(--ring) / 0.1);
        }

        .form-textarea {
            min-height: 100px;
            resize: vertical;
        }

        .modal-actions {
            display: flex;
            gap: 0.5rem;
            justify-content: flex-end;
            margin-top: 1.5rem;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
        }

        .empty-state-icon {
            font-size: 4rem;
            opacity: 0.5;
            margin-bottom: 1rem;
        }

        .empty-state h3 {
            font-size: 1.125rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .empty-state p {
            color: hsl(var(--muted-foreground));
            font-size: 0.875rem;
        }

        /* Calendar */
        .event-item {
            background: hsl(var(--muted));
            border-left: 3px solid hsl(var(--primary));
            border-radius: var(--radius);
            padding: 1rem;
            margin-bottom: 0.75rem;
            transition: all 0.15s;
        }

        .event-item:hover {
            background: hsl(var(--accent));
            border-left-width: 4px;
        }

        .event-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
        }

        .event-title {
            font-weight: 600;
            font-size: 0.9375rem;
            margin-bottom: 0.25rem;
        }

        .event-date {
            font-size: 0.8125rem;
            color: hsl(var(--muted-foreground));
        }

        .event-actions {
            display: flex;
            gap: 0.25rem;
        }

        .starred {
            color: #f59e0b;
        }

        /* Calendar Styles */
        .calendar-container {
            background: hsl(var(--card));
            border: 1px solid hsl(var(--border));
            border-radius: var(--radius);
            overflow: hidden;
        }

        .calendar-header {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            background: hsl(var(--muted));
            border-bottom: 1px solid hsl(var(--border));
        }

        .calendar-header-cell {
            padding: 0.75rem;
            text-align: center;
            font-weight: 600;
            font-size: 0.875rem;
            border-right: 1px solid hsl(var(--border));
        }

        .calendar-header-cell:last-child {
            border-right: none;
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            grid-auto-rows: minmax(100px, auto);
        }

        .calendar-day {
            border-right: 1px solid hsl(var(--border));
            border-bottom: 1px solid hsl(var(--border));
            padding: 0.5rem;
            min-height: 100px;
            position: relative;
        }

        .calendar-day:nth-child(7n) {
            border-right: none;
        }

        .calendar-day.other-month {
            background: hsl(var(--muted) / 0.3);
            color: hsl(var(--muted-foreground));
        }

        .calendar-day-number {
            font-size: 0.875rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            display: inline-flex;
        }

        .calendar-day-number.today {
            background: hsl(var(--primary));
            color: hsl(var(--primary-foreground));
            width: 28px;
            height: 28px;
            border-radius: 50%;
            align-items: center;
            justify-content: center;
        }

        .calendar-events {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .calendar-event {
            background: hsl(var(--primary) / 0.1);
            border-left: 3px solid hsl(var(--primary));
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
            cursor: pointer;
            border-radius: 2px;
            transition: all 0.15s;
        }

        .calendar-event:hover {
            background: hsl(var(--primary) / 0.2);
        }

        .calendar-event-title {
            font-weight: 500;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .calendar-more {
            font-size: 0.75rem;
            color: hsl(var(--muted-foreground));
            padding: 0.25rem 0.5rem;
        }

        /* Week View */
        .week-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            min-height: 400px;
        }

        .week-day {
            border-right: 1px solid hsl(var(--border));
            padding: 1rem;
            text-align: center;
        }

        .week-day:last-child {
            border-right: none;
        }

        .week-day.today {
            background: hsl(var(--primary) / 0.05);
        }

        .week-day-name {
            font-size: 0.875rem;
            color: hsl(var(--muted-foreground));
            margin-bottom: 0.25rem;
        }

        .week-day-number {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .week-day-number.today {
            color: hsl(var(--primary));
        }

        /* Responsive */
        @media (max-width: 768px) {
            .calendar-grid {
                grid-auto-rows: minmax(80px, auto);
            }
            
            .calendar-day {
                padding: 0.25rem;
                min-height: 80px;
            }
            
            .calendar-event {
                font-size: 0.7rem;
                padding: 0.2rem 0.4rem;
            }
            
            .week-grid {
                grid-template-columns: repeat(7, 1fr);
                min-height: 300px;
            }
            
            .week-day {
                padding: 0.5rem;
            }
            
            .week-day-number {
                font-size: 1.25rem;
            }
        }

        .theme-toggle {
            position: fixed;
            bottom: 1.5rem;
            right: 1.5rem;
            width: 3rem;
            height: 3rem;
            border-radius: 9999px;
            background: hsl(var(--card));
            border: 1px solid hsl(var(--border));
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transition: all 0.2s;
            z-index: 100;
        }

        .theme-toggle:hover {
            box-shadow: 0 6px 16px rgba(0,0,0,0.15);
            transform: scale(1.05);
        }

        .theme-toggle i {
            font-size: 1.125rem;
        }

        .user-menu {
            position: relative;
            display: inline-block;
        }

        .user-button {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: hsl(var(--muted));
            border: 1px solid hsl(var(--border));
            border-radius: var(--radius);
            cursor: pointer;
            transition: all 0.15s;
        }

        .user-button:hover {
            background: hsl(var(--accent));
        }

        .user-avatar {
            width: 2rem;
            height: 2rem;
            border-radius: 50%;
            background: hsl(var(--primary));
            color: hsl(var(--primary-foreground));
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.875rem;
        }

        .user-dropdown {
            position: absolute;
            top: calc(100% + 0.5rem);
            right: 0;
            background: hsl(var(--card));
            border: 1px solid hsl(var(--border));
            border-radius: var(--radius);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            min-width: 200px;
            z-index: 50;
        }

        .user-dropdown-item {
            padding: 0.75rem 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            transition: background 0.15s;
            border: none;
            background: none;
            width: 100%;
            text-align: left;
            font-size: 0.875rem;
            color: hsl(var(--foreground));
        }

        .user-dropdown-item:hover {
            background: hsl(var(--muted));
        }

        .user-dropdown-divider {
            height: 1px;
            background: hsl(var(--border));
            margin: 0.25rem 0;
        }

        .user-info {
            padding: 0.75rem 1rem;
            border-bottom: 1px solid hsl(var(--border));
        }

        .user-info-name {
            font-weight: 600;
            font-size: 0.875rem;
        }

        .user-info-email {
            font-size: 0.75rem;
            color: hsl(var(--muted-foreground));
        }

        [x-cloak] {
            display: none !important;
        }
    </style>
</head>
<body>
    <div class="app-container" x-data="fileManager()">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="logo">
                <i class="fas fa-folder"></i>
                File Manager
            </div>

            <div class="sidebar-section">
                <button class="btn btn-primary" @click="openModal('upload')">
                    <i class="fas fa-upload"></i>
                    Upload File
                </button>
                <button class="btn btn-primary" @click="openModal('folder')">
                    <i class="fas fa-folder-plus"></i>
                    New Folder
                </button>
                <button class="btn btn-primary" @click="openModal('event')">
                    <i class="fas fa-calendar-plus"></i>
                    Add Event
                </button>
            </div>

            <div class="divider"></div>

            <div class="sidebar-section">
                <button class="btn btn-ghost" :class="{ 'active': currentView === 'all' }" @click="loadFiles('all')">
                    <i class="fas fa-folder-open"></i>
                    All Files
                </button>
                <button class="btn btn-ghost" :class="{ 'active': currentView === 'starred' }" @click="loadFiles('starred')">
                    <i class="fas fa-star"></i>
                    Starred
                </button>
                <button class="btn btn-ghost" :class="{ 'active': currentView === 'trash' }" @click="loadFiles('trash')">
                    <i class="fas fa-trash"></i>
                    Trash
                </button>
                <button class="btn btn-ghost" :class="{ 'active': currentView === 'calendar' }" @click="showCalendar()">
                    <i class="fas fa-calendar"></i>
                    Calendar
                </button>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="header" style="display: flex; justify-content: space-between; align-items: center;">
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <h1 x-text="pageTitle"></h1>

                <!-- User Menu -->
                <div x-data="{ userMenuOpen: false }" class="user-menu">
                    <button @click="userMenuOpen = !userMenuOpen" class="user-button" type="button">
                        <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                        <span style="font-size: 0.875rem; font-weight: 500;">{{ auth()->user()->name }}</span>
                        <i class="fas fa-chevron-down" style="font-size: 0.75rem;"></i>
                    </button>
                    
                    <div x-show="userMenuOpen" 
                         @click.away="userMenuOpen = false" 
                         x-transition
                         class="user-dropdown" 
                         style="display: none;"
                         x-cloak>
                        <div class="user-info">
                            <div class="user-info-name">{{ auth()->user()->name }}</div>
                            <div class="user-info-email">{{ auth()->user()->email }}</div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" id="logout-form">
                            @csrf
                            <button type="submit" class="user-dropdown-item">
                                <i class="fas fa-sign-out-alt"></i>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <!-- Breadcrumb & Search Section -->
            <div style="background: hsl(var(--card)); border-bottom: 1px solid hsl(var(--border)); padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <!-- Breadcrumb Navigation -->
                    <div x-show="breadcrumbs.length > 0" style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.875rem; color: hsl(var(--muted-foreground));">
                        <button @click="goToRoot()" style="background: none; border: none; color: hsl(var(--primary)); cursor: pointer; padding: 0.25rem 0.5rem; border-radius: 0.25rem; transition: all 0.15s;">
                            <i class="fas fa-home"></i> Home
                        </button>
                        <template x-for="(crumb, index) in breadcrumbs" :key="index">
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <span>/</span>
                                <button 
                                    @click="goToBreadcrumb(index)" 
                                    x-text="crumb.name"
                                    style="background: none; border: none; color: hsl(var(--primary)); cursor: pointer; padding: 0.25rem 0.5rem; border-radius: 0.25rem; transition: all 0.15s;"
                                    :style="index === breadcrumbs.length - 1 ? 'font-weight: 600; color: hsl(var(--foreground));' : ''"
                                ></button>
                            </div>
                        </template>
                    </div>
                    <!-- Clipboard Indicator -->
                    <div x-show="clipboard" style="margin-top: 0.5rem; padding: 0.5rem 0.75rem; background: hsl(var(--accent)); border-radius: 0.375rem; font-size: 0.8125rem; display: inline-flex; align-items: center; gap: 0.5rem;">
                        <i class="fas fa-clipboard"></i>
                        <span x-text="clipboard ? `${clipboardType === 'file' ? '📄' : '📁'} ${clipboard.name} copied - Press Ctrl+V to paste` : ''"></span>
                    </div>
                </div>
                <div class="search-box" style="position: relative; width: 320px;">
                    <i class="fas fa-search"></i>
                    <input 
                        type="text" 
                        placeholder="Search files..." 
                        x-model="searchQuery" 
                        @input="performSearch()"
                        @keyup.enter="performSearch()"
                    >
                    <button 
                        x-show="searchQuery" 
                        @click="searchQuery = ''; performSearch();"
                        style="position: absolute; right: 0.75rem; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: hsl(var(--muted-foreground)); padding: 0.25rem;"
                        title="Clear search"
                    >
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>

            <div class="content-area"
                 @dragover.prevent="dragOver = true"
                 @dragleave.prevent="dragOver = false"
                 @drop.prevent="handleDrop($event)"
                 :class="{ 'drag-over': dragOver }">
                <!-- Clear Search Button -->
                <div x-show="searchQuery && searchQuery.trim() !== ''" style="margin-bottom: 1rem;">
                    <button @click="searchQuery = ''; performSearch();" class="btn btn-ghost" style="padding: 0.5rem 1rem; font-size: 0.875rem;">
                        <i class="fas fa-times"></i> Clear Search
                    </button>
                </div>

                <!-- Tabs for Grid/List View -->
                <div x-show="currentView !== 'calendar'">
                    <div class="tabs">
                        <button class="tab" :class="{ 'active': displayMode === 'grid' }" @click="displayMode = 'grid'">
                            <i class="fas fa-th"></i> Grid View
                        </button>
                        <button class="tab" :class="{ 'active': displayMode === 'list' }" @click="displayMode = 'list'">
                            <i class="fas fa-list"></i> List View
                        </button>
                    </div>
                </div>

                <!-- File Grid View -->
                <div x-show="currentView !== 'calendar' && displayMode === 'grid'">
                    <template x-if="files.length === 0 && folders.length === 0">
                        <div class="empty-state">
                            <template x-if="searchQuery && searchQuery.trim() !== ''">
                                <div>
                                    <div class="empty-state-icon">🔍</div>
                                    <h3>No results found</h3>
                                    <p x-text="`No files or folders match '${searchQuery}'`"></p>
                                    <button @click="searchQuery = ''; searchFiles();" class="btn btn-primary" style="margin-top: 1rem;">
                                        Clear Search
                                    </button>
                                </div>
                            </template>
                            <template x-if="!searchQuery || searchQuery.trim() === ''">
                                <div>
                                    <div class="empty-state-icon">📂</div>
                                    <h3>No files found</h3>
                                    <p>Upload your first file to get started</p>
                                </div>
                            </template>
                        </div>
                    </template>

                    <div class="file-grid">
                        <!-- Folders -->
                        <template x-for="folder in folders" :key="'folder-' + folder.id">
                            <div class="file-card" 
                                 @click="selectItem('folder', folder.id)" 
                                 @dblclick="openFolder(folder.id)" 
                                 style="cursor: pointer;">
                                <div class="file-actions">
                                    <button class="icon-btn" @click.stop="downloadFolder(folder.id)" title="Download as ZIP">
                                        <i class="fas fa-download"></i>
                                    </button>
                                    <button class="icon-btn" @click.stop="openEditFolderModal(folder)" title="Edit folder">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="icon-btn" @click.stop="deleteFolder(folder.id)" title="Delete folder">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                                <div class="file-icon">📁</div>
                                <div class="file-name" x-text="folder.name"></div>
                                <div class="file-meta">Folder • Double-click to open</div>
                            </div>
                        </template>

                        <!-- Files -->
                        <template x-for="file in files" :key="'file-' + file.id">
                            <div class="file-card" @click="selectItem('file', file.id)" @dblclick="previewFile(file)" style="cursor: pointer;">
                                <div class="file-actions">
                                    <button class="icon-btn" @click.stop="toggleStar(file.id)" title="Star file">
                                        <i :class="file.is_starred ? 'fas fa-star starred' : 'far fa-star'"></i>
                                    </button>
                                    <button class="icon-btn" @click.stop="openEditModal(file)" title="Edit file">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </div>
                                <div class="file-icon" x-html="getFileIcon(file.type)"></div>
                                <div class="file-name" x-text="file.name"></div>
                                <div class="file-meta" x-text="formatSize(file.size) + ' • Double-click to preview'"></div>
                                <div style="margin-top: 0.75rem; display: flex; gap: 0.5rem; flex-wrap: wrap;">
                                    <template x-if="currentView === 'trash'">
                                        <button 
                                            class="btn btn-primary" 
                                            style="font-size: 0.8125rem; padding: 0.5rem 0.75rem;"
                                            @click.stop="restoreFile(file.id)"
                                        >
                                            <i class="fas fa-undo"></i> Restore
                                        </button>
                                    </template>
                                    <button 
                                        class="btn-destructive" 
                                        @click.stop="currentView === 'trash' ? deleteFile(file.id) : moveToTrash(file.id)"
                                        x-text="currentView === 'trash' ? 'Delete Forever' : 'Move to Trash'"
                                    ></button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- File List View -->
                <div x-show="currentView !== 'calendar' && displayMode === 'list'">
                    <template x-if="files.length === 0 && folders.length === 0">
                        <div class="empty-state">
                            <template x-if="searchQuery && searchQuery.trim() !== ''">
                                <div>
                                    <div class="empty-state-icon">🔍</div>
                                    <h3>No results found</h3>
                                    <p x-text="`No files or folders match '${searchQuery}'`"></p>
                                    <button @click="searchQuery = ''; searchFiles();" class="btn btn-primary" style="margin-top: 1rem;">
                                        Clear Search
                                    </button>
                                </div>
                            </template>
                            <template x-if="!searchQuery || searchQuery.trim() === ''">
                                <div>
                                    <div class="empty-state-icon">📂</div>
                                    <h3>No files found</h3>
                                    <p>Upload your first file to get started</p>
                                </div>
                            </template>
                        </div>
                    </template>

                    <div class="file-list" x-show="files.length > 0 || folders.length > 0">
                        <!-- Folders -->
                        <template x-for="folder in folders" :key="'folder-' + folder.id">
                            <div class="file-list-item" 
                                 @click="selectItem('folder', folder.id)"
                                 @dblclick="openFolder(folder.id)" 
                                 style="cursor: pointer;">
                                <div class="file-info">
                                    <div class="file-info-icon">📁</div>
                                    <div class="file-info-details">
                                        <strong x-text="folder.name"></strong>
                                        <span>Folder • Double-click to open</span>
                                    </div>
                                </div>
                                <div style="display: flex; gap: 0.5rem;">
                                    <button class="icon-btn" @click.stop="downloadFolder(folder.id)" title="Download as ZIP">
                                        <i class="fas fa-download"></i>
                                    </button>
                                    <button class="icon-btn" @click.stop="openEditFolderModal(folder)" title="Edit folder">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="icon-btn" @click.stop="deleteFolder(folder.id)" title="Delete folder">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </template>

                        <!-- Files -->
                        <template x-for="file in files" :key="'file-' + file.id">
                            <div class="file-list-item" @click="selectItem('file', file.id)" @dblclick="previewFile(file)" style="cursor: pointer;">
                                <div class="file-info">
                                    <div class="file-info-icon" x-html="getFileIcon(file.type)"></div>
                                    <div class="file-info-details">
                                        <strong x-text="file.name"></strong>
                                        <span x-text="formatSize(file.size) + ' • Double-click to preview'"></span>
                                    </div>
                                </div>
                                <div style="display: flex; gap: 0.5rem;">
                                    <template x-if="currentView === 'trash'">
                                        <button class="icon-btn" @click.stop="restoreFile(file.id)" title="Restore">
                                            <i class="fas fa-undo"></i>
                                        </button>
                                    </template>
                                    <button class="icon-btn" @click.stop="toggleStar(file.id)" title="Star">
                                        <i :class="file.is_starred ? 'fas fa-star starred' : 'far fa-star'"></i>
                                    </button>
                                    <button class="icon-btn" @click.stop="openEditModal(file)" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="icon-btn" @click.stop="currentView === 'trash' ? deleteFile(file.id) : moveToTrash(file.id)" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Calendar View -->
                <div x-show="currentView === 'calendar'">
                    <!-- Calendar Controls -->
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                            <button @click="previousPeriod()" class="icon-btn" title="Previous">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                            <button @click="goToToday()" class="btn btn-ghost" style="padding: 0.5rem 1rem; font-size: 0.875rem;">
                                Today
                            </button>
                            <button @click="nextPeriod()" class="icon-btn" title="Next">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                            <h2 style="font-size: 1.25rem; font-weight: 600; margin-left: 1rem;" x-text="calendarTitle"></h2>
                        </div>
                        
                        <div class="tabs" style="margin: 0;">
                            <button class="tab" :class="{ 'active': calendarView === 'month' }" @click="calendarView = 'month'; renderCalendar()">
                                Month
                            </button>
                            <button class="tab" :class="{ 'active': calendarView === 'week' }" @click="calendarView = 'week'; renderCalendar()">
                                Week
                            </button>
                            <button class="tab" :class="{ 'active': calendarView === 'day' }" @click="calendarView = 'day'; renderCalendar()">
                                Day
                            </button>
                        </div>
                    </div>

                    <!-- Month View -->
                    <div x-show="calendarView === 'month'" class="calendar-container">
                        <!-- Day Headers -->
                        <div class="calendar-header">
                            <template x-for="day in ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat']">
                                <div class="calendar-header-cell" x-text="day"></div>
                            </template>
                        </div>
                        
                        <!-- Calendar Grid -->
                        <div class="calendar-grid">
                            <template x-for="(day, index) in calendarDays" :key="index">
                                <div class="calendar-day" :class="{ 'other-month': !day.isCurrentMonth }">
                                    <!-- Date Number -->
                                    <div class="calendar-day-number" :class="{ 'today': day.isToday }" x-text="day.date"></div>
                                    
                                    <!-- Events -->
                                    <div class="calendar-events">
                                        <template x-for="event in day.events.slice(0, 3)" :key="event.id">
                                            <div @click="editEvent(event)" class="calendar-event" :title="event.title">
                                                <div class="calendar-event-title" x-text="event.title"></div>
                                            </div>
                                        </template>
                                        <template x-if="day.events.length > 3">
                                            <div class="calendar-more" x-text="`+${day.events.length - 3} more`"></div>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Week View -->
                    <div x-show="calendarView === 'week'" class="calendar-container">
                        <div class="week-grid">
                            <template x-for="(day, index) in weekDays" :key="day.date">
                                <div class="week-day" :class="{ 'today': day.isToday }">
                                    <div class="week-day-name" x-text="day.dayName"></div>
                                    <div class="week-day-number" :class="{ 'today': day.isToday }" x-text="day.date"></div>
                                    <div class="calendar-events">
                                        <template x-for="event in day.events" :key="event.id">
                                            <div @click="editEvent(event)" class="calendar-event" style="text-align: left;">
                                                <div style="font-weight: 600; margin-bottom: 0.25rem;" x-text="event.title"></div>
                                                <div style="font-size: 0.75rem; color: hsl(var(--muted-foreground));" x-text="new Date(event.event_date).toLocaleTimeString('id-ID', {hour: '2-digit', minute: '2-digit'})"></div>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Day View -->
                    <div x-show="calendarView === 'day'" style="background: hsl(var(--card)); border: 1px solid hsl(var(--border)); border-radius: var(--radius); padding: 1.5rem;">
                        <h3 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 1rem;" x-text="dayViewTitle"></h3>
                        <template x-if="dayEvents.length === 0">
                            <div style="text-align: center; padding: 3rem; color: hsl(var(--muted-foreground));">
                                <i class="far fa-calendar" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                                <p>No events scheduled for this day</p>
                            </div>
                        </template>
                        <template x-for="event in dayEvents" :key="event.id">
                            <div class="event-item">
                                <div class="event-header">
                                    <div>
                                        <div class="event-title" x-text="event.title"></div>
                                        <div class="event-date">
                                            <i class="far fa-clock"></i>
                                            <span x-text="new Date(event.event_date).toLocaleTimeString('id-ID', {hour: '2-digit', minute: '2-digit'})"></span>
                                        </div>
                                        <p x-show="event.description" x-text="event.description" style="margin-top: 0.5rem; font-size: 0.875rem; color: hsl(var(--muted-foreground));"></p>
                                    </div>
                                    <div class="event-actions">
                                        <button class="icon-btn" @click="editEvent(event)">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="icon-btn" @click="deleteEvent(event.id)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </main>

        <!-- Upload Modal -->
        <div x-show="modals.upload" class="modal-overlay" @click.self="closeModal('upload')">
            <div class="modal">
                <h2><i class="fas fa-upload"></i> Upload File</h2>
                <div class="form-group">
                    <label class="form-label">Select File</label>
                    <input type="file" class="form-input" x-ref="fileInput">
                </div>
                <div class="form-group">
                    <label class="form-label">Destination Folder</label>
                    <select class="form-select" x-model="uploadData.folder_id">
                        <option value="">Root Folder</option>
                        <template x-for="folder in allFolders" :key="folder.id">
                            <option :value="folder.id">
                                <span x-text="'  '.repeat(getFolderDepth(folder)) + folder.name"></span>
                            </option>
                        </template>
                    </select>
                </div>
                <div class="modal-actions">
                    <button class="btn btn-ghost" @click="closeModal('upload')">Cancel</button>
                    <button class="btn btn-primary" @click="uploadFile()">Upload File</button>
                </div>
            </div>
        </div>

        <!-- Folder Modal -->
        <div x-show="modals.folder" class="modal-overlay" @click.self="closeModal('folder')">
            <div class="modal">
                <h2><i class="fas fa-folder-plus"></i> Create New Folder</h2>
                <div class="form-group">
                    <label class="form-label">Folder Name</label>
                    <input type="text" class="form-input" placeholder="Enter folder name" x-model="folderData.name">
                </div>
                <div class="modal-actions">
                    <button class="btn btn-ghost" @click="closeModal('folder')">Cancel</button>
                    <button class="btn btn-primary" @click="createFolder()">Create Folder</button>
                </div>
            </div>
        </div>

        <!-- Event Modal -->
        <div x-show="modals.event" class="modal-overlay" @click.self="closeModal('event')">
            <div class="modal">
                <h2>
                    <i :class="eventData.id ? 'fas fa-edit' : 'fas fa-calendar-plus'"></i>
                    <span x-text="eventData.id ? 'Edit Event' : 'Add Event'"></span>
                </h2>
                <div class="form-group">
                    <label class="form-label">Event Title</label>
                    <input type="text" class="form-input" placeholder="Enter event title" x-model="eventData.title">
                </div>
                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea class="form-textarea" placeholder="Add event description (optional)" x-model="eventData.description"></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Date & Time</label>
                    <input type="datetime-local" class="form-input" x-model="eventData.event_date">
                </div>
                <div class="modal-actions">
                    <button class="btn btn-ghost" @click="closeModal('event')">Cancel</button>
                    <button class="btn btn-primary" @click="saveEvent()">Save Event</button>
                </div>
            </div>
        </div>

        <!-- Edit File Modal -->
        <div x-show="modals.edit" class="modal-overlay" @click.self="closeModal('edit')">
            <div class="modal">
                <h2><i class="fas fa-edit"></i> Edit File</h2>
                <div class="form-group">
                    <label class="form-label">File Name</label>
                    <input type="text" class="form-input" placeholder="Enter file name" x-model="editData.name">
                </div>
                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea class="form-textarea" placeholder="Add file description (optional)" x-model="editData.description"></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Tags</label>
                    <input type="text" class="form-input" placeholder="e.g. work, important, project" x-model="editData.tags">
                </div>
                <div class="modal-actions">
                    <button class="btn btn-ghost" @click="closeModal('edit')">Cancel</button>
                    <button class="btn btn-primary" @click="updateFile()">Save Changes</button>
                </div>
            </div>
        </div>

        <!-- Edit Folder Modal -->
        <div x-show="modals.editFolder" class="modal-overlay" @click.self="closeModal('editFolder')">
            <div class="modal">
                <h2><i class="fas fa-folder-open"></i> Edit Folder</h2>
                <div class="form-group">
                    <label class="form-label">Folder Name</label>
                    <input type="text" class="form-input" placeholder="Enter folder name" x-model="editFolderData.name">
                </div>
                <div class="modal-actions">
                    <button class="btn btn-ghost" @click="closeModal('editFolder')">Cancel</button>
                    <button class="btn btn-primary" @click="updateFolder()">Save Changes</button>
                </div>
            </div>
        </div>

        <!-- Preview Modal -->
        <div x-show="modals.preview" class="preview-modal" @click.self="closeModal('preview')">
            <div class="preview-content">
                <div class="preview-header">
                    <div>
                        <h2 style="font-size: 1.25rem; font-weight: 600;" x-text="previewFile?.name"></h2>
                        <p style="font-size: 0.875rem; color: hsl(var(--muted-foreground)); margin-top: 0.25rem;" x-text="previewFile ? formatSize(previewFile.size) : ''"></p>
                    </div>
                    <div style="display: flex; gap: 0.5rem;">
                        <button class="btn btn-ghost" @click="downloadFile(previewFile)">
                            <i class="fas fa-download"></i> Download
                        </button>
                        <button class="icon-btn" @click="closeModal('preview')">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                <div class="preview-body">
                    <!-- Image Preview -->
                    <template x-if="previewFile && previewFile.type && previewFile.type.includes('image')">
                        <img :src="'/storage/' + previewFile.path" :alt="previewFile.name" style="max-width: 100%; max-height: 70vh;">
                    </template>
                    
                    <!-- PDF Preview -->
                    <template x-if="previewFile && previewFile.type && previewFile.type.includes('pdf')">
                        <iframe :src="'/storage/' + previewFile.path" style="width: 100%; height: 70vh;"></iframe>
                    </template>
                    
                    <!-- Video Preview -->
                    <template x-if="previewFile && previewFile.type && previewFile.type.includes('video')">
                        <video controls style="max-width: 100%; max-height: 70vh;">
                            <source :src="'/storage/' + previewFile.path" :type="previewFile.type">
                        </video>
                    </template>
                    
                    <!-- Audio Preview -->
                    <template x-if="previewFile && previewFile.type && previewFile.type.includes('audio')">
                        <audio controls style="width: 100%;">
                            <source :src="'/storage/' + previewFile.path" :type="previewFile.type">
                        </audio>
                    </template>
                    
                    <!-- Text Preview -->
                    <template x-if="previewFile && previewFile.type && (previewFile.type.includes('text') || previewFile.name.endsWith('.txt') || previewFile.name.endsWith('.md'))">
                        <div style="width: 100%; max-width: 800px;">
                            <pre x-text="previewTextContent"></pre>
                        </div>
                    </template>
                    
                    <!-- Unsupported -->
                    <template x-if="previewFile && !canPreview(previewFile)">
                        <div style="text-align: center; padding: 3rem;">
                            <i class="fas fa-file" style="font-size: 4rem; color: hsl(var(--muted-foreground)); margin-bottom: 1rem;"></i>
                            <h3 style="font-size: 1.125rem; font-weight: 600; margin-bottom: 0.5rem;">Preview not available</h3>
                            <p style="color: hsl(var(--muted-foreground)); margin-bottom: 1.5rem;">This file type cannot be previewed</p>
                            <button class="btn btn-primary" @click="downloadFile(previewFile)">
                                <i class="fas fa-download"></i> Download File
                            </button>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- Theme Toggle Button -->
        <button class="theme-toggle" @click="toggleTheme()" title="Toggle theme">
            <i :class="isDark ? 'fas fa-sun' : 'fas fa-moon'"></i>
        </button>
    </div>

    <script>
        function fileManager() {
            return {
                files: [],
                folders: [],
                allFolders: [],
                events: [],
                currentView: 'all',
                displayMode: 'grid',
                pageTitle: 'All Files',
                searchQuery: '',
                isDark: false,
                currentFolderId: null,
                breadcrumbs: [],
                clipboard: null,
                clipboardType: null,
                searchTimeout: null,
                dragOver: false,
                calendarView: 'month',
                currentDate: new Date(),
                calendarDays: [],
                weekDays: [],
                dayEvents: [],
                calendarTitle: '',
                dayViewTitle: '',
                modals: {
                    upload: false,
                    folder: false,
                    event: false,
                    edit: false,
                    editFolder: false,
                    preview: false
                },
                previewFile: null,
                previewTextContent: '',
                uploadData: { folder_id: '' },
                folderData: { name: '' },
                eventData: { id: null, title: '', description: '', event_date: '' },
                editData: { id: null, name: '', description: '', tags: '' },
                editFolderData: { id: null, name: '' },

                init() {
                    this.loadFiles('all');
                    this.loadFolders();
                    
                    // Load theme preference
                    const savedTheme = localStorage.getItem('theme');
                    if (savedTheme === 'dark') {
                        this.isDark = true;
                        document.body.classList.add('dark');
                    }

                    // Setup keyboard shortcuts
                    document.addEventListener('keydown', (e) => {
                        // Ctrl+C or Cmd+C - Copy
                        if ((e.ctrlKey || e.metaKey) && e.key === 'c') {
                            const selected = document.querySelector('.file-card.selected, .file-list-item.selected');
                            if (selected) {
                                e.preventDefault();
                                this.copySelected();
                            }
                        }
                        
                        // Ctrl+V or Cmd+V - Paste
                        if ((e.ctrlKey || e.metaKey) && e.key === 'v') {
                            if (this.clipboard) {
                                e.preventDefault();
                                this.paste();
                            }
                        }
                    });
                },

                toggleTheme() {
                    this.isDark = !this.isDark;
                    document.body.classList.toggle('dark');
                    localStorage.setItem('theme', this.isDark ? 'dark' : 'light');
                },

                async apiCall(url, method = 'GET', data = null) {
                    const options = {
                        method,
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    };
                    if (data) options.body = JSON.stringify(data);
                    const response = await fetch(url, options);
                    return response.json();
                },

                async loadFiles(view, folderId = null) {
                    this.currentView = view;
                    this.currentFolderId = folderId;
                    
                    // Clear search when changing view
                    if (view !== this.currentView) {
                        this.searchQuery = '';
                    }
                    
                    let url = '/api/files';
                    
                    if (view === 'starred') {
                        url += '?starred=1';
                        this.pageTitle = '⭐ Starred Files';
                    } else if (view === 'trash') {
                        url += '?trashed=1';
                        this.pageTitle = '🗑️ Trash';
                    } else {
                        this.pageTitle = folderId ? 'Folder Contents' : 'All Files';
                    }

                    // Add folder filter if inside a folder
                    if (folderId) {
                        url += (url.includes('?') ? '&' : '?') + 'folder_id=' + folderId;
                    }
                    
                    this.files = await this.apiCall(url);
                    await this.loadFolders(folderId);
                },

                async loadFolders(parentId = null) {
                    // Don't show folders in Starred or Trash views
                    if (this.currentView === 'starred' || this.currentView === 'trash') {
                        this.folders = [];
                        
                        // Still load all folders for dropdown selector
                        const allFolders = await this.apiCall('/api/folders');
                        this.allFolders = allFolders;
                        return;
                    }
                    
                    let url = '/api/folders';
                    const allFolders = await this.apiCall(url);
                    
                    if (parentId) {
                        // Load subfolders of current folder for display
                        this.folders = allFolders.filter(f => f.parent_id === parentId);
                    } else {
                        // Load root folders only for display
                        this.folders = allFolders.filter(f => !f.parent_id);
                    }
                    
                    // Keep all folders for dropdown selector
                    this.allFolders = allFolders;
                },

                async showCalendar() {
                    this.currentView = 'calendar';
                    this.pageTitle = '📅 Calendar';
                    this.events = await this.apiCall('/api/events');
                    this.renderCalendar();
                },

                async uploadFile() {
                    const fileInput = this.$refs.fileInput;
                    if (!fileInput.files[0]) {
                        alert('Please select a file');
                        return;
                    }

                    const formData = new FormData();
                    formData.append('file', fileInput.files[0]);
                    
                    // Use selected folder or current folder
                    const targetFolder = this.uploadData.folder_id || this.currentFolderId;
                    if (targetFolder) {
                        formData.append('folder_id', targetFolder);
                    }

                    const response = await fetch('/api/files', {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                        body: formData
                    });

                    if (response.ok) {
                        this.closeModal('upload');
                        this.loadFiles(this.currentView, this.currentFolderId);
                        this.uploadData.folder_id = '';
                        alert('File uploaded successfully!');
                    }
                },

                async handleDrop(event) {
                    this.dragOver = false;
                    
                    const files = event.dataTransfer.files;
                    if (files.length === 0) return;
                    
                    // Upload multiple files
                    for (let i = 0; i < files.length; i++) {
                        const formData = new FormData();
                        formData.append('file', files[i]);
                        
                        if (this.currentFolderId) {
                            formData.append('folder_id', this.currentFolderId);
                        }
                        
                        await fetch('/api/files', {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                            body: formData
                        });
                    }
                    
                    this.loadFiles(this.currentView, this.currentFolderId);
                    alert(`${files.length} file(s) uploaded successfully!`);
                },

                async createFolder() {
                    if (!this.folderData.name) {
                        alert('Please enter folder name');
                        return;
                    }
                    
                    const data = {
                        name: this.folderData.name,
                        parent_id: this.currentFolderId
                    };
                    
                    await this.apiCall('/api/folders', 'POST', data);
                    this.closeModal('folder');
                    this.loadFiles(this.currentView, this.currentFolderId);
                    this.folderData.name = '';
                    alert('Folder created!');
                },

                async deleteFolder(id) {
                    if (confirm('Delete this folder and all its contents?')) {
                        await this.apiCall(`/api/folders/${id}`, 'DELETE');
                        this.loadFiles(this.currentView, this.currentFolderId);
                    }
                },

                downloadFolder(id) {
                    // Create temporary link and trigger download
                    window.location.href = `/api/folders/${id}/download`;
                },

                async openFolder(id) {
                    // Navigate into folder
                    await this.loadFiles('all', id);
                    
                    // Update breadcrumbs
                    const folder = this.folders.find(f => f.id === id) || 
                                   (await this.apiCall(`/api/folders/${id}`));
                    if (folder) {
                        this.breadcrumbs.push({ id: folder.id, name: folder.name });
                    }
                },

                async goToRoot() {
                    this.breadcrumbs = [];
                    await this.loadFiles('all');
                },

                async goToBreadcrumb(index) {
                    // Navigate to specific breadcrumb
                    const folderId = this.breadcrumbs[index].id;
                    this.breadcrumbs = this.breadcrumbs.slice(0, index + 1);
                    await this.loadFiles('all', folderId);
                },

                openEditFolderModal(folder) {
                    this.editFolderData = {
                        id: folder.id,
                        name: folder.name
                    };
                    this.openModal('editFolder');
                },

                async updateFolder() {
                    if (!this.editFolderData.name) {
                        alert('Please enter folder name');
                        return;
                    }
                    await this.apiCall(`/api/folders/${this.editFolderData.id}`, 'PUT', {
                        name: this.editFolderData.name
                    });
                    this.closeModal('editFolder');
                    this.loadFiles(this.currentView, this.currentFolderId);
                    alert('Folder updated!');
                },

                async saveEvent() {
                    if (!this.eventData.title || !this.eventData.event_date) {
                        alert('Please fill in required fields');
                        return;
                    }

                    const method = this.eventData.id ? 'PUT' : 'POST';
                    const url = this.eventData.id ? `/api/events/${this.eventData.id}` : '/api/events';
                    
                    await this.apiCall(url, method, {
                        title: this.eventData.title,
                        description: this.eventData.description,
                        event_date: this.eventData.event_date
                    });

                    this.closeModal('event');
                    this.showCalendar();
                    alert('Event saved!');
                },

                async toggleStar(id) {
                    await this.apiCall(`/api/files/${id}/star`, 'POST');
                    await this.loadFiles(this.currentView, this.currentFolderId);
                },

                async moveToTrash(id) {
                    await this.apiCall(`/api/files/${id}/trash`, 'POST');
                    await this.loadFiles(this.currentView, this.currentFolderId);
                },

                async restoreFile(id) {
                    await this.apiCall(`/api/files/${id}/restore`, 'POST');
                    await this.loadFiles(this.currentView, this.currentFolderId);
                    alert('File restored successfully!');
                },

                searchFiles() {
                    // Debounce search
                    clearTimeout(this.searchTimeout);
                    
                    this.searchTimeout = setTimeout(() => {
                        this.performSearch();
                    }, 300);
                },

                async performSearch() {
                    const hasSearch = this.searchQuery && this.searchQuery.trim() !== '';
                    
                    // Debug
                    console.log('performSearch called with query:', this.searchQuery);
                    
                    // Build files URL
                    let url = '/api/files';
                    const params = [];
                    
                    // Add view filter
                    if (this.currentView === 'starred') {
                        params.push('starred=1');
                    } else if (this.currentView === 'trash') {
                        params.push('trashed=1');
                    }
                    
                    // Add folder filter
                    if (this.currentFolderId) {
                        params.push('folder_id=' + this.currentFolderId);
                    }
                    
                    // Add search query
                    if (hasSearch) {
                        params.push('search=' + encodeURIComponent(this.searchQuery.trim()));
                    }
                    
                    // Build URL
                    if (params.length > 0) {
                        url += '?' + params.join('&');
                    }
                    
                    // Load files
                    this.files = await this.apiCall(url);
                    
                    // Handle folders
                    if (this.currentView === 'all') {
                        if (hasSearch) {
                            // Search folders
                            const allFolders = await this.apiCall('/api/folders');
                            const searchLower = this.searchQuery.trim().toLowerCase();
                            
                            if (this.currentFolderId) {
                                this.folders = allFolders.filter(f => 
                                    f.parent_id === this.currentFolderId && 
                                    f.name.toLowerCase().includes(searchLower)
                                );
                            } else {
                                this.folders = allFolders.filter(f => 
                                    !f.parent_id && 
                                    f.name.toLowerCase().includes(searchLower)
                                );
                            }
                        } else {
                            // No search - load normal folders
                            await this.loadFolders(this.currentFolderId);
                        }
                    } else {
                        // Not in All Files view - no folders
                        this.folders = [];
                    }
                },

                async deleteFile(id) {
                    if (confirm('Permanently delete this file?')) {
                        await this.apiCall(`/api/files/${id}`, 'DELETE');
                        await this.loadFiles(this.currentView, this.currentFolderId);
                    }
                },

                async deleteEvent(id) {
                    if (confirm('Delete this event?')) {
                        await this.apiCall(`/api/events/${id}`, 'DELETE');
                        this.showCalendar();
                    }
                },

                async updateFile() {
                    await this.apiCall(`/api/files/${this.editData.id}`, 'PUT', {
                        name: this.editData.name,
                        description: this.editData.description,
                        tags: this.editData.tags
                    });
                    this.closeModal('edit');
                    this.loadFiles(this.currentView);
                },

                openModal(modal) {
                    this.modals[modal] = true;
                },

                closeModal(modal) {
                    this.modals[modal] = false;
                    if (modal === 'event') {
                        this.eventData = { id: null, title: '', description: '', event_date: '' };
                    }
                    if (modal === 'editFolder') {
                        this.editFolderData = { id: null, name: '' };
                    }
                    if (modal === 'preview') {
                        this.previewFile = null;
                        this.previewTextContent = '';
                    }
                },

                openEditModal(file) {
                    this.editData = {
                        id: file.id,
                        name: file.name,
                        description: file.description || '',
                        tags: file.tags || ''
                    };
                    this.openModal('edit');
                },

                editEvent(event) {
                    this.eventData = {
                        id: event.id,
                        title: event.title,
                        description: event.description || '',
                        event_date: event.event_date.slice(0, 16)
                    };
                    this.openModal('event');
                },

                searchFiles() {
                    // Implement search logic here
                },

                getFileIcon(type) {
                    if (!type) return '📄';
                    if (type.includes('image')) return '🖼️';
                    if (type.includes('video')) return '🎥';
                    if (type.includes('audio')) return '🎵';
                    if (type.includes('pdf')) return '📕';
                    if (type.includes('zip') || type.includes('rar')) return '📦';
                    return '📄';
                },

                formatSize(bytes) {
                    if (bytes < 1024) return bytes + ' B';
                    if (bytes < 1048576) return (bytes / 1024).toFixed(2) + ' KB';
                    return (bytes / 1048576).toFixed(2) + ' MB';
                },

                formatDate(dateString) {
                    const date = new Date(dateString);
                    return date.toLocaleDateString('id-ID', {
                        weekday: 'long',
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    });
                },

                renderCalendar() {
                    if (this.calendarView === 'month') {
                        this.renderMonthView();
                    } else if (this.calendarView === 'week') {
                        this.renderWeekView();
                    } else {
                        this.renderDayView();
                    }
                },

                renderMonthView() {
                    const year = this.currentDate.getFullYear();
                    const month = this.currentDate.getMonth();
                    
                    this.calendarTitle = new Date(year, month).toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });
                    
                    const firstDay = new Date(year, month, 1);
                    const lastDay = new Date(year, month + 1, 0);
                    const startDate = new Date(firstDay);
                    startDate.setDate(startDate.getDate() - firstDay.getDay());
                    
                    const days = [];
                    const today = new Date();
                    today.setHours(0, 0, 0, 0);
                    
                    for (let i = 0; i < 42; i++) {
                        const date = new Date(startDate);
                        date.setDate(startDate.getDate() + i);
                        
                        const dayEvents = this.events.filter(event => {
                            const eventDate = new Date(event.event_date);
                            return eventDate.getDate() === date.getDate() &&
                                   eventDate.getMonth() === date.getMonth() &&
                                   eventDate.getFullYear() === date.getFullYear();
                        });
                        
                        days.push({
                            date: date.getDate(),
                            isCurrentMonth: date.getMonth() === month,
                            isToday: date.getTime() === today.getTime(),
                            events: dayEvents
                        });
                    }
                    
                    this.calendarDays = days;
                },

                renderWeekView() {
                    const startOfWeek = new Date(this.currentDate);
                    startOfWeek.setDate(this.currentDate.getDate() - this.currentDate.getDay());
                    
                    const endOfWeek = new Date(startOfWeek);
                    endOfWeek.setDate(startOfWeek.getDate() + 6);
                    
                    this.calendarTitle = `${startOfWeek.toLocaleDateString('id-ID', { month: 'short', day: 'numeric' })} - ${endOfWeek.toLocaleDateString('id-ID', { month: 'short', day: 'numeric', year: 'numeric' })}`;
                    
                    const days = [];
                    const today = new Date();
                    today.setHours(0, 0, 0, 0);
                    
                    for (let i = 0; i < 7; i++) {
                        const date = new Date(startOfWeek);
                        date.setDate(startOfWeek.getDate() + i);
                        
                        const dayEvents = this.events.filter(event => {
                            const eventDate = new Date(event.event_date);
                            return eventDate.getDate() === date.getDate() &&
                                   eventDate.getMonth() === date.getMonth() &&
                                   eventDate.getFullYear() === date.getFullYear();
                        });
                        
                        days.push({
                            date: date.getDate(),
                            dayName: date.toLocaleDateString('id-ID', { weekday: 'short' }),
                            isToday: date.getTime() === today.getTime(),
                            events: dayEvents
                        });
                    }
                    
                    this.weekDays = days;
                },

                renderDayView() {
                    this.calendarTitle = this.currentDate.toLocaleDateString('id-ID', { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' });
                    this.dayViewTitle = this.currentDate.toLocaleDateString('id-ID', { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' });
                    
                    this.dayEvents = this.events.filter(event => {
                        const eventDate = new Date(event.event_date);
                        return eventDate.getDate() === this.currentDate.getDate() &&
                               eventDate.getMonth() === this.currentDate.getMonth() &&
                               eventDate.getFullYear() === this.currentDate.getFullYear();
                    }).sort((a, b) => new Date(a.event_date) - new Date(b.event_date));
                },

                previousPeriod() {
                    if (this.calendarView === 'month') {
                        this.currentDate.setMonth(this.currentDate.getMonth() - 1);
                    } else if (this.calendarView === 'week') {
                        this.currentDate.setDate(this.currentDate.getDate() - 7);
                    } else {
                        this.currentDate.setDate(this.currentDate.getDate() - 1);
                    }
                    this.renderCalendar();
                },

                nextPeriod() {
                    if (this.calendarView === 'month') {
                        this.currentDate.setMonth(this.currentDate.getMonth() + 1);
                    } else if (this.calendarView === 'week') {
                        this.currentDate.setDate(this.currentDate.getDate() + 7);
                    } else {
                        this.currentDate.setDate(this.currentDate.getDate() + 1);
                    }
                    this.renderCalendar();
                },

                goToToday() {
                    this.currentDate = new Date();
                    this.renderCalendar();
                },

                getFolderDepth(folder) {
                    let depth = 0;
                    let current = folder;
                    while (current.parent_id) {
                        depth++;
                        current = this.allFolders.find(f => f.id === current.parent_id) || {};
                    }
                    return depth;
                },

                selectItem(type, id) {
                    // Remove previous selection
                    document.querySelectorAll('.file-card, .file-list-item').forEach(el => {
                        el.classList.remove('selected');
                    });
                    
                    // Add selection to clicked item
                    event.currentTarget.classList.add('selected');
                    
                    // Store selected item info
                    this.selectedItem = { type, id };
                },

                copySelected() {
                    if (!this.selectedItem) return;
                    
                    // Store full item data, not just ID
                    if (this.selectedItem.type === 'file') {
                        const file = this.files.find(f => f.id === this.selectedItem.id);
                        if (file) {
                            this.clipboard = { ...file };
                            this.clipboardType = 'file';
                        }
                    } else {
                        const folder = this.folders.find(f => f.id === this.selectedItem.id) || 
                                      this.allFolders.find(f => f.id === this.selectedItem.id);
                        if (folder) {
                            this.clipboard = { ...folder };
                            this.clipboardType = 'folder';
                        }
                    }
                    
                    if (this.clipboard) {
                        alert(`${this.clipboardType === 'file' ? 'File' : 'Folder'} copied! Press Ctrl+V to paste.`);
                    }
                },

                async previewFile(file) {
                    this.previewFile = file;
                    this.previewTextContent = '';
                    
                    // Load text content if it's a text file
                    if (file.type && (file.type.includes('text') || file.name.endsWith('.txt') || file.name.endsWith('.md'))) {
                        try {
                            const response = await fetch('/storage/' + file.path);
                            this.previewTextContent = await response.text();
                        } catch (error) {
                            this.previewTextContent = 'Error loading file content';
                        }
                    }
                    
                    this.openModal('preview');
                },

                downloadFile(file) {
                    if (!file) return;
                    
                    // Create temporary link and trigger download
                    const link = document.createElement('a');
                    link.href = '/storage/' + file.path;
                    link.download = file.name;
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                },

                canPreview(file) {
                    if (!file || !file.type) return false;
                    
                    const previewableTypes = ['image', 'pdf', 'video', 'audio', 'text'];
                    const textExtensions = ['.txt', '.md', '.json', '.xml', '.csv'];
                    
                    return previewableTypes.some(type => file.type.includes(type)) ||
                           textExtensions.some(ext => file.name.endsWith(ext));
                },

                async paste() {
                    if (!this.clipboard || !this.clipboardType) {
                        alert('Nothing to paste');
                        return;
                    }
                    
                    try {
                        if (this.clipboardType === 'file') {
                            // Move file to current folder
                            await this.apiCall(`/api/files/${this.clipboard.id}`, 'PUT', {
                                folder_id: this.currentFolderId,
                                name: this.clipboard.name,
                                description: this.clipboard.description,
                                tags: this.clipboard.tags
                            });
                            
                            alert('File moved successfully!');
                        } else {
                            // Move folder
                            // Check if trying to move folder into itself or its subfolder
                            if (this.clipboard.id === this.currentFolderId) {
                                alert('Cannot move folder into itself');
                                return;
                            }
                            
                            await this.apiCall(`/api/folders/${this.clipboard.id}`, 'PUT', {
                                name: this.clipboard.name,
                                parent_id: this.currentFolderId
                            });
                            
                            alert('Folder moved successfully!');
                        }
                        
                        // Refresh view
                        await this.loadFiles(this.currentView, this.currentFolderId);
                        
                        // Clear clipboard after successful paste
                        this.clipboard = null;
                        this.clipboardType = null;
                        
                    } catch (error) {
                        console.error('Paste error:', error);
                        alert('Failed to paste. Please try again.');
                    }
                }
            }
        }
    </script>
</body>
</html>
