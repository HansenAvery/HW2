<?php
require_once __DIR__ . '/includes/authorization.php';
requireRole('Admin');
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/validation.php';

$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$rawCardId = $isPost
    ? ($_POST['card_id'] ?? null)
    : ($_GET['card_id'] ?? null);
$cardId = validateGiftCardId($rawCardId);
$card = null;
$errorMessage = null;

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
    } elseif ($isPost) {
        if (($_POST['confirm_delete'] ?? null) !== 'yes') {
            $errorMessage = 'Confirm that you want to delete this gift card.';
        } else {
            $statement = $pdo->prepare('DELETE FROM GIFTCARD WHERE cardId = :card_id');
            $statement->execute([':card_id' => $cardId]);
            if ($statement->rowCount() === 1) {
                header('Location: card-list.php', true, 303);
                exit;
            }
            http_response_code(404);
            $card = null;
            $errorMessage = 'The gift card could not be found.';
        }
    }
}

$pageTitle = 'AirAsia Gift Cards | Delete Card';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>
<main class="container form-page">
  <div class="breadcrumbs">
    <a href="card-list.php">Gift Card List</a>
    <span>/</span>
    <span>Delete card</span>
  </div>

  <section class="form-heading">
    <p class="eyebrow">CARD MANAGEMENT</p>
    <h1>Delete gift card</h1>
    <p class="muted">Confirm whether you want to permanently delete this card.</p>
  </section>

  <?php if ($errorMessage !== null): ?>
    <p class="page-message" role="alert">
      <?= htmlspecialchars($errorMessage, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
      <?php if ($card === null): ?>
        <a href="card-list.php">Return to Gift Card List</a>
      <?php endif; ?>
    </p>
  <?php endif; ?>

  <?php if ($card !== null): ?>
    <section class="detail-layout delete-summary">
      <div class="detail-image">
        <img src="images/gift-card.svg"
             alt="<?= htmlspecialchars($card['cardName'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?> gift card">
      </div>
      <div class="detail-content">
        <h2><?= htmlspecialchars($card['cardName'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h2>
        <p>Card type: <?= htmlspecialchars($card['cardType'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
        <p>Value: $<?= number_format((float) $card['cardValue'], 2) ?> USD</p>
        <p>Points required: <?= number_format((int) $card['points']) ?></p>
        <p>Card ID: GC-<?= (int) $card['cardId'] ?></p>

        <form class="delete-confirmation" action="card-delete.php" method="post">
          <input type="hidden" name="card_id" value="<?= (int) $card['cardId'] ?>">
          <div class="form-field">
            <label>
              <input type="checkbox" name="confirm_delete" value="yes" required>
              I confirm that I want to delete this gift card.
            </label>
          </div>
          <div class="form-actions">
            <button class="button button-danger-outline" type="submit">Delete Gift Card</button>
            <a class="button button-secondary"
               href="card-details.php?card_id=<?= (int) $card['cardId'] ?>">Cancel</a>
          </div>
        </form>
      </div>
    </section>
  <?php endif; ?>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
