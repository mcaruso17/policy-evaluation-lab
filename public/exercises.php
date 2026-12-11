<?php
require __DIR__ . '/../app/bootstrap.php';
require __DIR__ . '/../app/layout.php';

require_login();
$sets = course()['exercises'];

page_header('Lab Sessions', 'exercises.php');
page_head('Lab Sessions', 'All the lab sessions of the course in one place: the case, the data, and the version with the review, released after each session.');
?>

<?php foreach ($sets as $set):
    $rows = item_rows($set['items'] ?? []); ?>
      <section class="pel-split pel-split-tight">
        <div>
          <h2 class="pel-split-title"><?= e($set['title']) ?></h2>
          <p class="pel-split-text"><?= $set['description'] ?></p>
        </div>
        <?= $rows !== '' ? $rows : '<p class="pel-muted">Coming soon.</p>' ?>
      </section>
<?php endforeach; ?>

<?php page_footer();
