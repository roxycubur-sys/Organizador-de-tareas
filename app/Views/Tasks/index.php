<?= $this->extend("layouts/default") ?>

<?= $this->section("title") ?>Tasks<?= $this->endSection() ?>

<?= $this->section("content") ?>
     
    <h1>Tasks</h1>

    <a href="<?= site_url("/tasks/new") ?>">New task</a>

    <ul>
        <?php foreach($tasks as $tasks): ?>

            <li>
                <a href="<?= site_url("/tasks/show/" . $tasks->id) ?>">
                    <?= esc($tasks->description) ?>
                </a>
            </li>

        <?php endforeach; ?>
    </ul>

    <?= $this->endSection() ?>

