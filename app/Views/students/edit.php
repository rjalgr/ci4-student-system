<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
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
            --warn: #f6c90e;
        }

        body {
            font-family: 'DM Mono', monospace;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 24px;
        }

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

        body::after {
            content: '';
            position: fixed;
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(246,201,14,0.06) 0%, transparent 70%);
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            z-index: 0;
            pointer-events: none;
        }

        .card {
            position: relative;
            z-index: 1;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            width: 100%;
            max-width: 520px;
            overflow: hidden;
            animation: fadeUp 0.4s ease both;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .card-top {
            padding: 32px 36px 24px;
            border-bottom: 1px solid var(--border);
            position: relative;
        }

        .card-top::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--warn), var(--accent2));
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--muted);
            text-decoration: none;
            font-size: 0.72rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 20px;
            transition: color 0.2s;
        }

        .back-link:hover { color: var(--warn); }

        .card-top h2 {
            font-family: 'Syne', sans-serif;
            font-size: 1.8rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: -0.5px;
        }

        .student-id-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(246,201,14,0.08);
            border: 1px solid rgba(246,201,14,0.2);
            color: var(--warn);
            font-size: 0.68rem;
            padding: 3px 10px;
            border-radius: 999px;
            margin-top: 8px;
            letter-spacing: 1px;
        }

        .card-body {
            padding: 32px 36px;
        }

        .errors {
            background: rgba(255,77,109,0.08);
            border: 1px solid rgba(255,77,109,0.25);
            border-radius: 10px;
            padding: 14px 18px;
            margin-bottom: 24px;
        }

        .errors p {
            font-size: 0.75rem;
            color: #ff8fa3;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .errors p:last-child { margin-bottom: 0; }
        .errors p::before { content: '▸'; }

        .field {
            margin-bottom: 22px;
        }

        label {
            display: block;
            font-size: 0.68rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--muted);
            margin-bottom: 8px;
        }

        input[type="text"],
        input[type="email"] {
            width: 100%;
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 13px 16px;
            color: var(--text);
            font-family: 'DM Mono', monospace;
            font-size: 0.85rem;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            appearance: none;
        }

        input:focus {
            border-color: var(--warn);
            box-shadow: 0 0 0 3px rgba(246,201,14,0.1);
        }

        input::placeholder { color: var(--muted); opacity: 0.5; }

        .field-hint {
            font-size: 0.68rem;
            color: var(--muted);
            margin-top: 6px;
            opacity: 0.6;
        }

        /* Changed indicator */
        input:not([value=""]):focus {
            background: rgba(246,201,14,0.03);
        }

        .btn-row {
            display: flex;
            gap: 12px;
            margin-top: 30px;
        }

        .btn-submit {
            flex: 1;
            background: var(--warn);
            color: #0a0a0f;
            border: none;
            border-radius: 10px;
            padding: 14px;
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-submit:hover {
            background: #ffd43b;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(246,201,14,0.25);
        }

        .btn-submit:active { transform: translateY(0); }

        .btn-cancel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 14px 20px;
            background: transparent;
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--muted);
            font-family: 'DM Mono', monospace;
            font-size: 0.8rem;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-cancel:hover {
            border-color: var(--muted);
            color: var(--text);
        }

        .step-num {
            position: absolute;
            right: 36px;
            top: 32px;
            font-family: 'Syne', sans-serif;
            font-size: 5rem;
            font-weight: 800;
            color: rgba(246,201,14,0.05);
            line-height: 1;
            pointer-events: none;
            user-select: none;
        }

        /* Divider */
        .divider {
            border: none;
            border-top: 1px solid var(--border);
            margin: 24px 0;
        }

        /* Danger zone */
        .danger-zone {
            background: rgba(255,77,109,0.05);
            border: 1px solid rgba(255,77,109,0.15);
            border-radius: 10px;
            padding: 16px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .danger-zone p {
            font-size: 0.72rem;
            color: var(--muted);
        }

        .danger-zone strong {
            display: block;
            font-size: 0.78rem;
            color: var(--danger);
            margin-bottom: 2px;
            font-family: 'Syne', sans-serif;
        }

        .btn-danger {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: rgba(255,77,109,0.1);
            color: var(--danger);
            border: 1px solid rgba(255,77,109,0.25);
            border-radius: 8px;
            padding: 8px 16px;
            font-family: 'DM Mono', monospace;
            font-size: 0.72rem;
            text-decoration: none;
            white-space: nowrap;
            transition: all 0.2s;
            cursor: pointer;
        }

        .btn-danger:hover {
            background: var(--danger);
            color: #fff;
            border-color: var(--danger);
        }
    </style>
</head>
<body>

<div class="card">
    <div class="card-top">
        <div class="step-num">✎</div>
        <a href="/students" class="back-link">← Back to list</a>
        <h2>Edit Student</h2>
        <div class="student-id-tag">
            ID: <?= str_pad($student['id'], 4, '0', STR_PAD_LEFT) ?> &mdash; <?= esc($student['name']) ?>
        </div>
    </div>

    <div class="card-body">

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="errors">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <p><?= esc($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="post" action="/students/update/<?= $student['id'] ?>">
            <?= csrf_field() ?>

            <div class="field">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name"
                       value="<?= esc($student['name']) ?>">
                <div class="field-hint">First and last name</div>
            </div>

            <div class="field">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email"
                       value="<?= esc($student['email']) ?>">
                <div class="field-hint">Must be a valid email</div>
            </div>

            <div class="field">
                <label for="course">Course</label>
                <input type="text" id="course" name="course"
                       value="<?= esc($student['course']) ?>">
                <div class="field-hint">Program or course enrolled</div>
            </div>

            <div class="btn-row">
                <a href="/students" class="btn-cancel">Cancel</a>
                <button type="submit" class="btn-submit">Update →</button>
            </div>
        </form>

        <hr class="divider">

        <!-- Danger Zone -->
        <div class="danger-zone">
            <div>
                <strong>Danger Zone</strong>
                <p>This will delete the student record.</p>
            </div>
            <a href="/students/delete/<?= $student['id'] ?>"
               class="btn-danger"
               onclick="return confirm('Delete <?= esc($student['name']) ?>?')">
                ✕ Delete
            </a>
        </div>

    </div>
</div>

</body>
</html>