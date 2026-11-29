
<?php
require_once __DIR__ . '/includes/authorization.php';
requireRole('Admin');
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/validation.php';

$form = [
    'card_name' => '',
    'card_type' => '',
    'card_value' => '',
    'points_required' => '',
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $validation = validateGiftCardInput($_POST);
    $form = $validation['values'];
    $errors = $validation['errors'];

    if ($errors === []) {
        $statement = $pdo->prepare(
            'INSERT INTO GIFTCARD (cardName, cardType, cardValue, points)
             VALUES (:card_name, :card_type, :card_value, :points)'
        );
        $statement->execute([
            ':card_name' => $form['card_name'],
            ':card_type' => $form['card_type'],
            ':card_value' => (float) $form['card_value'],
            ':points' => (int) $form['points_required'],
        ]);
        header('Location: card-list.php', true, 303);
        exit;
    }
}

$pageTitle = 'AirAsia Gift Cards | Add Card';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>

  <main class="container form-page">
    <div class="breadcrumbs">
      <a href="card-list.php">Gift cards</a>
      <span>/</span>
      <span>Add card</span>
    </div>

    <section class="form-heading">
      <p class="eyebrow">CARD MANAGEMENT</p>
      <h1>Add a new gift card</h1>
      <p class="muted">
        Enter the details below to add a gift card to the catalog.
      </p>
    </section>

    <?php if ($errors !== []): ?>
      <ul class="form-errors" role="alert">
        <?php foreach ($errors as $error): ?>
          <li><?= htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <form class="data-form" action="card-add.php" method="post">
      <div class="form-field">
        <label for="card-name">Card Name</label>
        <input id="card-name" name="card_name" type="text"
               maxlength="100" required
               value="<?= htmlspecialchars($form['card_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
      </div>

      <div class="form-field">
        <label for="card-type">Card Type</label>
        <select id="card-type" name="card_type" required>
          <option value="">Select a card type</option>
          <?php foreach (allowedGiftCardTypes() as $type): ?>
            <option value="<?= htmlspecialchars($type, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
              <?= $form['card_type'] === $type ? 'selected' : '' ?>>
              <?= htmlspecialchars($type, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-field">
        <label for="card-value">Card Value (USD)</label>
        <input id="card-value" name="card_value" type="number"
               min="0.01" step="0.01" required
               value="<?= htmlspecialchars($form['card_value'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
      </div>

      <div class="form-field">
        <label for="points">Points Required</label>
        <input id="points" name="points_required" type="number"
               min="1" step="1" required
               value="<?= htmlspecialchars($form['points_required'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
      </div>

      <div class="form-actions">
        <button class="button button-primary" type="submit">Save</button>
        <a class="button button-secondary" href="card-list.php">Cancel</a>
      </div>
    </form>
  </main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
