
<?php
require_once __DIR__ . '/includes/authorization.php';
requireRole('Admin');
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/validation.php';

$cardId = validateGiftCardId($_GET['card_id'] ?? null);
$card = null;
$errorMessage = null;
$errors = [];

if ($cardId === null) {
    http_response_code(400);
    $errorMessage = 'Please provide a valid gift card ID.';
} else {
    $statement = $pdo->prepare(
        'SELECT cardId, cardName, cardType, cardValue, points
         FROM GIFTCARD WHERE cardId = :card_id'
    );
    $statement->execute([':card_id' => $cardId]);
    $card = $statement->fetch();
    if ($card === false) {
        http_response_code(404);
        $errorMessage = 'The requested gift card could not be found.';
    }
}

if ($card !== null && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $validation = validateGiftCardInput($_POST);
    $form = $validation['values'];
    $errors = $validation['errors'];

    if ($errors === []) {
        $statement = $pdo->prepare(
            'UPDATE GIFTCARD
             SET cardName = :card_name, cardType = :card_type,
                 cardValue = :card_value, points = :points
             WHERE cardId = :card_id'
        );
        $statement->execute([
            ':card_name' => $form['card_name'],
            ':card_type' => $form['card_type'],
            ':card_value' => (float) $form['card_value'],
            ':points' => (int) $form['points_required'],
            ':card_id' => $cardId,
        ]);
        header('Location: card-details.php?card_id=' . rawurlencode((string) $cardId), true, 303);
        exit;
    }
} elseif ($card !== null) {
    $form = [
        'card_name' => $card['cardName'],
        'card_type' => $card['cardType'],
        'card_value' => (string) $card['cardValue'],
        'points_required' => (string) $card['points'],
    ];
}

$pageTitle = 'AirAsia Gift Cards | Update Card';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>

  <main class="container form-page">
    <?php if ($errorMessage !== null): ?>
      <p class="page-message" role="alert">
        <?= htmlspecialchars($errorMessage, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
        <a href="card-list.php">Return to Gift Card List</a>
      </p>
    <?php else: ?>
      <div class="breadcrumbs">
        <a href="card-list.php">Gift Card List</a>
        <span>/</span>
        <a href="card-details.php?card_id=<?= (int) $card['cardId'] ?>">
          <?= htmlspecialchars($card['cardName'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
        </a>
        <span>/</span>
        <span>Update card</span>
      </div>

      <section class="form-heading">
        <p class="eyebrow">CARD MANAGEMENT</p>
        <h1>Update gift card</h1>
        <p class="muted">Edit the selected gift card's information.</p>
      </section>

      <?php if ($errors !== []): ?>
        <ul class="form-errors" role="alert">
          <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>

      <form class="data-form"
            action="card-update.php?card_id=<?= (int) $card['cardId'] ?>"
            method="post">
        <div class="form-field">
          <label for="card-name">Card Name</label>
          <input id="card-name" name="card_name" type="text"
                 maxlength="100" required
                 value="<?= htmlspecialchars($form['card_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
        </div>

        <div class="form-field">
          <label for="card-type">Card Type</label>
          <select id="card-type" name="card_type" required>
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
          <button class="button button-primary" type="submit">Save Changes</button>
          <a class="button button-secondary"
             href="card-details.php?card_id=<?= (int) $card['cardId'] ?>">Cancel</a>
        </div>
      </form>
    <?php endif; ?>
  </main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
