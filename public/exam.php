<?php
require __DIR__ . '/../app/bootstrap.php';
require __DIR__ . '/../app/layout.php';

require_login();
$exam  = course()['exam'];
$admin = is_admin();

/* ── Report presentations: the admin adds, edits and deletes them here. They
   live in the server database (data/, never on GitHub: students' names). ── */
const PRES_DEFAULT_DURATION = '15–20 min + Q&A';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_admin();
    check_csrf();
    $action = $_POST['action'] ?? '';
    $id     = (int) ($_POST['id'] ?? 0);
    $day    = trim((string) ($_POST['day'] ?? ''));
    $fields = [
        'day'        => $day,
        'position'   => max(1, (int) ($_POST['position'] ?? 1)),
        'presenters' => trim((string) ($_POST['presenters'] ?? '')),
        'title'      => trim((string) ($_POST['title'] ?? '')),
        'duration'   => trim((string) ($_POST['duration'] ?? '')) ?: PRES_DEFAULT_DURATION,
        'notes'      => trim((string) ($_POST['notes'] ?? '')),
    ];
    $valid = preg_match('/^\d{4}-\d{2}-\d{2}$/', $day) && $fields['presenters'] !== '';

    if ($action === 'delete' && $id) {
        db()->prepare('DELETE FROM presentations WHERE id = ?')->execute([$id]);
        flash('Presentation deleted.');
    } elseif (in_array($action, ['add', 'update'], true) && !$valid) {
        flash('Give at least a date and the presenters.');
    } elseif ($action === 'add') {
        db()->prepare('INSERT INTO presentations (day, position, presenters, title, duration, notes, updated_at)
                       VALUES (?, ?, ?, ?, ?, ?, ?)')
            ->execute([...array_values($fields), now()]);
        flash('Presentation added.');
    } elseif ($action === 'update' && $id) {
        db()->prepare('UPDATE presentations SET day = ?, position = ?, presenters = ?, title = ?, duration = ?,
                       notes = ?, updated_at = ? WHERE id = ?')
            ->execute([...array_values($fields), now(), $id]);
        flash('Presentation updated.');
    }
    redirect('exam.php#presentations');
}

$presentations = db()->query('SELECT * FROM presentations ORDER BY day, position, id')->fetchAll();
$byDay = [];
foreach ($presentations as $p) {
    $byDay[$p['day']][] = $p;
}

function pres_day(string $ymd): string
{
    $t = strtotime($ymd);
    return $t ? date('l j F Y', $t) : $ymd;
}

/* The same fields for "add" and "edit". */
function pres_form(string $action, array $p = []): void
{
    ?>
          <form method="post" class="pel-form pel-form-compact">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="<?= e($action) ?>">
<?php if (!empty($p['id'])): ?>
            <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
<?php endif; ?>
            <div class="pel-row">
              <label>Date
                <input type="date" name="day" required value="<?= e($p['day'] ?? '') ?>">
              </label>
              <label>Order on the day
                <input type="number" name="position" min="1" value="<?= (int) ($p['position'] ?? 1) ?>">
              </label>
            </div>
            <label>Presenters
              <input type="text" name="presenters" required placeholder="Name Surname, Name Surname"
                     value="<?= e($p['presenters'] ?? '') ?>">
            </label>
            <label>Title (optional)
              <input type="text" name="title" placeholder="To be announced" value="<?= e($p['title'] ?? '') ?>">
            </label>
            <div class="pel-row">
              <label>Duration
                <input type="text" name="duration" value="<?= e($p['duration'] ?? PRES_DEFAULT_DURATION) ?>">
              </label>
              <label>Notes (optional, e.g. time or room)
                <input type="text" name="notes" value="<?= e($p['notes'] ?? '') ?>">
              </label>
            </div>
            <button type="submit" class="btn btn-secondary"><?= $action === 'add' ? 'Add presentation' : 'Save changes' ?></button>
          </form>
<?php
}

page_header('Exam', 'exam.php');
page_head('Exam', $exam['intro'] ?? '');
?>

<?php section_title('Assessment'); ?>
      <div class="pel-cards pel-cards-3">
<?php foreach ($exam['parts'] ?? [] as $i => $p): ?>
        <article class="pel-card">
          <p class="pel-kicker">Part <?= $i + 1 ?></p>
          <p class="pel-card-title"><?= e($p['title']) ?></p>
          <p class="pel-card-text"><?= $p['description'] ?></p>
        </article>
<?php endforeach; ?>
      </div>

      <section class="pel-split pel-split-tight" id="presentations">
        <h2 class="pel-split-title">Report presentations</h2>
        <div>
<?php if (!empty($exam['presentations_intro'])): ?>
          <p class="pel-muted"><?= $exam['presentations_intro'] ?></p>
<?php endif; ?>
<?php if (!$byDay): ?>
          <p class="pel-muted">The schedule will be published here.</p>
<?php endif; ?>
<?php foreach ($byDay as $day => $rows): ?>
          <p class="section-label"><?= e(pres_day($day)) ?></p>
          <dl class="pel-list pel-list-pres">
<?php foreach ($rows as $n => $p): ?>
            <div>
              <dt><?= $n + 1 ?></dt>
              <dd>
                <strong><?= e($p['presenters']) ?></strong><br>
                <?= e($p['title'] !== '' ? $p['title'] : 'Title to be announced') ?>
                <span class="pel-muted"> · <?= e($p['duration']) ?><?= $p['notes'] !== '' ? ' · ' . e($p['notes']) : '' ?></span>
<?php if ($admin): ?>
                <details class="pel-edit">
                  <summary>Edit</summary>
<?php pres_form('update', $p); ?>
                  <form method="post" class="pel-actions">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                    <button name="action" value="delete" class="pel-danger"
                            onclick="return confirm('Delete this presentation?')">Delete</button>
                  </form>
                </details>
<?php endif; ?>
              </dd>
            </div>
<?php endforeach; ?>
          </dl>
<?php endforeach; ?>
<?php if ($admin): ?>
          <details class="pel-edit pel-edit-add">
            <summary>Add a presentation (only you see this)</summary>
<?php pres_form('add'); ?>
          </details>
<?php endif; ?>
        </div>
      </section>

      <section class="pel-split pel-split-tight">
        <h2 class="pel-split-title">Exam sessions</h2>
<?php if (empty($exam['sessions'])): ?>
        <p class="pel-muted">Dates will be published here and on the university portal.</p>
<?php else: ?>
        <dl class="pel-list">
<?php foreach ($exam['sessions'] as $s): ?>
          <div><dt><?= e($s['date']) ?></dt><dd><?= e($s['details'] ?? '') ?></dd></div>
<?php endforeach; ?>
        </dl>
<?php endif; ?>
      </section>

      <section class="pel-split pel-split-tight">
        <h2 class="pel-split-title">Past exams and sample questions</h2>
<?php $rows = item_rows($exam['items'] ?? []); ?>
        <?= $rows !== '' ? $rows : '<p class="pel-muted">Coming soon.</p>' ?>
      </section>

<?php page_footer();
