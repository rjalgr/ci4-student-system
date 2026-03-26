<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registry</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Mono:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg: #0a0a0f;
            --surface: #13131a;
            --surface2: #1c1c28;
            --border: #2a2a3a;
            --accent: #6c63ff;
            --accent2: #ff6584;
            --accent3: #43e97b;
            --text: #e8e8f0;
            --muted: #6b6b80;
            --danger: #ff4d6d;
        }

        body {
            font-family: 'DM Mono', monospace;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Animated background grid */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(108,99,255,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(108,99,255,0.04) 1px, transparent 1px);
            background-size: 40px 40px;
            z-index: 0;
            pointer-events: none;
        }

        .wrapper {
            position: relative;
            z-index: 1;
            max-width: 1100px;
            margin: 0 auto;
            padding: 48px 24px;
        }

        /* HEADER */
        header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-bottom: 48px;
            flex-wrap: wrap;
            gap: 20px;
        }

        .header-left h1 {
            font-family: 'Syne', sans-serif;
            font-size: clamp(2rem, 5vw, 3.2rem);
            font-weight: 800;
            letter-spacing: -1px;
            line-height: 1;
            background: linear-gradient(135deg, #fff 0%, var(--accent) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .header-left p {
            color: var(--muted);
            font-size: 0.78rem;
            margin-top: 6px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(108,99,255,0.12);
            border: 1px solid rgba(108,99,255,0.3);
            color: var(--accent);
            font-family: 'DM Mono', monospace;
            font-size: 0.72rem;
            padding: 4px 10px;
            border-radius: 999px;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        .badge::before {
            content: '';
            width: 6px; height: 6px;
            background: var(--accent3);
            border-radius: 50%;
            box-shadow: 0 0 6px var(--accent3);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.4; }
        }

        /* ADD BUTTON */
        .btn-add {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--accent);
            color: #fff;
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 0.85rem;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            letter-spacing: 0.5px;
            transition: all 0.2s ease;
            border: 1px solid transparent;
            white-space: nowrap;
        }

        .btn-add:hover {
            background: transparent;
            border-color: var(--accent);
            color: var(--accent);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(108,99,255,0.3);
        }

        .btn-add svg { width: 16px; height: 16px; }

        /* FLASH MESSAGES */
        .flash {
            padding: 14px 20px;
            border-radius: 8px;
            margin-bottom: 28px;
            font-size: 0.82rem;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .flash.success {
            background: rgba(67,233,123,0.08);
            border: 1px solid rgba(67,233,123,0.3);
            color: var(--accent3);
        }

        .flash.error {
            background: rgba(255,77,109,0.08);
            border: 1px solid rgba(255,77,109,0.3);
            color: var(--danger);
        }

        /* STATS ROW */
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 16px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        .stat-card::after {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--accent), var(--accent2));
        }

        .stat-card .stat-num {
            font-family: 'Syne', sans-serif;
            font-size: 2rem;
            font-weight: 800;
            color: #fff;
        }

        .stat-card .stat-label {
            font-size: 0.7rem;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-top: 4px;
        }

        /* TABLE */
        .table-wrap {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
        }

        .table-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
        }

        .table-header span {
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 0.9rem;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            padding: 14px 24px;
            text-align: left;
            font-size: 0.68rem;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 500;
            background: var(--surface2);
            border-bottom: 1px solid var(--border);
        }

        tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background 0.15s ease;
            animation: fadeInRow 0.4s ease both;
        }

        tbody tr:last-child { border-bottom: none; }

        tbody tr:hover { background: var(--surface2); }

        @keyframes fadeInRow {
            from { opacity: 0; transform: translateX(-8px); }
            to   { opacity: 1; transform: translateX(0); }
        }

        tbody tr:nth-child(1) { animation-delay: 0.05s; }
        tbody tr:nth-child(2) { animation-delay: 0.10s; }
        tbody tr:nth-child(3) { animation-delay: 0.15s; }
        tbody tr:nth-child(4) { animation-delay: 0.20s; }
        tbody tr:nth-child(5) { animation-delay: 0.25s; }

        td {
            padding: 16px 24px;
            font-size: 0.83rem;
            vertical-align: middle;
        }

        .td-id {
            color: var(--muted);
            font-size: 0.72rem;
        }

        .td-name {
            font-family: 'Syne', sans-serif;
            font-weight: 600;
            color: #fff;
        }

        .td-email { color: var(--muted); }

        .course-pill {
            display: inline-block;
            background: rgba(108,99,255,0.12);
            border: 1px solid rgba(108,99,255,0.25);
            color: #a99fff;
            font-size: 0.7rem;
            padding: 3px 10px;
            border-radius: 999px;
            letter-spacing: 0.5px;
        }

        .actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .btn-edit, .btn-del {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-family: 'DM Mono', monospace;
            font-size: 0.72rem;
            padding: 6px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.18s ease;
            cursor: pointer;
            border: none;
            letter-spacing: 0.3px;
        }

        .btn-edit {
            background: rgba(108,99,255,0.12);
            color: #a99fff;
            border: 1px solid rgba(108,99,255,0.25);
        }

        .btn-edit:hover {
            background: var(--accent);
            color: #fff;
            border-color: var(--accent);
        }

        .btn-del {
            background: rgba(255,77,109,0.08);
            color: #ff8fa3;
            border: 1px solid rgba(255,77,109,0.2);
        }

        .btn-del:hover {
            background: var(--danger);
            color: #fff;
            border-color: var(--danger);
        }

        /* EMPTY STATE */
        .empty {
            text-align: center;
            padding: 64px 24px;
        }

        .empty-icon {
            font-size: 3rem;
            margin-bottom: 16px;
            opacity: 0.3;
        }

        .empty h3 {
            font-family: 'Syne', sans-serif;
            font-size: 1.1rem;
            color: var(--muted);
            margin-bottom: 8px;
        }

        .empty p {
            font-size: 0.78rem;
            color: var(--muted);
            opacity: 0.6;
        }

        /* AVATAR */
        .avatar {
            width: 30px; height: 30px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-family: 'Syne', sans-serif;
            font-size: 0.7rem;
            font-weight: 700;
            color: #fff;
            margin-right: 10px;
            flex-shrink: 0;
        }

        .name-cell {
            display: flex;
            align-items: center;
        }
    </style>
</head>
<body>
<div class="wrapper">

    <header>
        <div class="header-left">
            <div class="badge">CI4 CRUD SYSTEM</div>
            <h1>Student Registry</h1>
            <p>Manage all enrolled students</p>
        </div>
        <a href="/students/create" class="btn-add">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Add Student
        </a>
    </header>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="flash success">
            ✓ <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="flash error">
            ✕ <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <!-- Stats -->
    <div class="stats">
        <div class="stat-card">
            <div class="stat-num"><?= count($students) ?></div>
            <div class="stat-label">Total Students</div>
        </div>
        <div class="stat-card">
            <div class="stat-num"><?= count(array_unique(array_column($students, 'course'))) ?></div>
            <div class="stat-label">Courses</div>
        </div>
        <div class="stat-card">
            <div class="stat-num"><?= date('Y') ?></div>
            <div class="stat-label">School Year</div>
        </div>
    </div>

    <!-- Table -->
    <div class="table-wrap">
        <div class="table-header">
            <span>All Records</span>
            <span style="font-size:0.7rem"><?= count($students) ?> entries</span>
        </div>

        <?php if (empty($students)): ?>
            <div class="empty">
                <div class="empty-icon">📭</div>
                <h3>No students yet</h3>
                <p>Click "Add Student" to get started.</p>
            </div>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Student</th>
                    <th>Email</th>
                    <th>Course</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $s): ?>
                <tr>
                    <td class="td-id"><?= str_pad($s['id'], 4, '0', STR_PAD_LEFT) ?></td>
                    <td>
                        <div class="name-cell">
                            <div class="avatar"><?= strtoupper(substr($s['name'], 0, 1)) ?></div>
                            <span class="td-name"><?= esc($s['name']) ?></span>
                        </div>
                    </td>
                    <td class="td-email"><?= esc($s['email']) ?></td>
                    <td><span class="course-pill"><?= esc($s['course']) ?></span></td>
                    <td>
                        <div class="actions">
                            <a href="/students/edit/<?= $s['id'] ?>" class="btn-edit">
                                ✎ Edit
                            </a>
                            <a href="/students/delete/<?= $s['id'] ?>"
                               class="btn-del"
                               onclick="return confirm('Delete <?= esc($s['name']) ?>?')">
                                ✕ Delete
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>
</body>
</html>