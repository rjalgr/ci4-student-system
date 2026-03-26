<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>
</head>
<body>
    <h1>Students</h1>

    <?php if (session()->getFlashdata('success')): ?>
        <p style="color:green"><?= session()->getFlashdata('success') ?></p>
    <?php endif; ?>

    <a href="/students/create">+ Add Student</a>
    <br><br>

    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Actions</th>
        </tr>
        <?php foreach ($students as $s): ?>
        <tr>
            <td><?= $s['id'] ?></td>
            <td><?= esc($s['name']) ?></td>
            <td><?= esc($s['email']) ?></td>
            <td><?= esc($s['course']) ?></td>
            <td>
                <a href="/students/edit/<?= $s['id'] ?>">Edit</a> |
                <a href="/students/delete/<?= $s['id'] ?>" onclick="return confirm('Delete this student?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>