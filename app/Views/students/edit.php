<!DOCTYPE html>
<html>
<head><title>Edit Student</title></head>
<body>
    <h1>Edit Student</h1>

    <?php if (session()->getFlashdata('errors')): ?>
        <ul style="color:red">
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <li><?= $error ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="/students/update/<?= $student['id'] ?>">
        <?= csrf_field() ?>
        Name: <input type="text" name="name" value="<?= esc($student['name']) ?>"><br><br>
        Email: <input type="email" name="email" value="<?= esc($student['email']) ?>"><br><br>
        Course: <input type="text" name="course" value="<?= esc($student['course']) ?>"><br><br>
        <button type="submit">Update</button>
        <a href="/students">Cancel</a>
    </form>
</body>
</html>