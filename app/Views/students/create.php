<!DOCTYPE html>
<html>
<head><title>Add Student</title></head>
<body>
    <h1>Add Student</h1>

    <?php if (session()->getFlashdata('errors')): ?>
        <ul style="color:red">
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <li><?= $error ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="/students/store">
        <?= csrf_field() ?>
        Name: <input type="text" name="name" value="<?= old('name') ?>"><br><br>
        Email: <input type="email" name="email" value="<?= old('email') ?>"><br><br>
        Course: <input type="text" name="course" value="<?= old('course') ?>"><br><br>
        <button type="submit">Save</button>
        <a href="/students">Cancel</a>
    </form>
</body>
</html>