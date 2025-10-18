<?= $this->extend("layouts/default") ?>

<?= $this->section("title") ?>Delete tasks<?= $this->endSection() ?>

<?= $this->section("content") ?>

<h1>Delete tasks</h1>

<p>Are you sure?</p>

<form action="<?= site_url('tasks/delete/' . $tasks->id) ?>" method="post">

    <?= csrf_field() ?>
    
    <button type="submit">Yes</button>
    <a href="<?= site_url('tasks/show/' . $tasks->id) ?>">Cancel</a>
</form>

<?= $this->endSection() ?> 
