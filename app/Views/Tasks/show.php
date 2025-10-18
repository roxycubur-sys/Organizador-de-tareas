<?= $this->extend('layouts/default') ?>

<?= $this->section('title') ?>Task<?= $this->endSection() ?>

<?= $this->section('content') ?>

<h1>Tasks</h1>

<a href="<?= site_url("/tasks") ?>">&laquo; back to index</a>

<dl>
    <dt>ID</dt>
    <dd><?= $tasks->id ?></dd>

    <dt>Description</dt>
    <dd><?= esc($tasks->description) ?></dd>

    <dt>Created at</dt>
    <dd><?= $tasks->created_at ?></dd>

    <dt>Updated at</dt>
    <dd><?= $tasks->updated_at ?></dd>
</dl>

<a href="<?= site_url('/tasks/edit/' . $tasks->id) ?>">Edit</a>
<a href="<?= site_url('/tasks/delete/' . $tasks->id) ?>">Delete</a>


<?= $this->endSection() ?>   