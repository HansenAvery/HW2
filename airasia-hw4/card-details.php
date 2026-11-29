
<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/validation.php';

$cardId = validateGiftCardId($_GET['card_id'] ?? null);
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
    }
}

$pageTitle = 'AirAsia Gift Cards | Card Details';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>

  <main class="container">
    <?php if ($errorMessage !== null): ?>
      <p class="page-message" role="alert">
        <?= htmlspecialchars($errorMessage, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
        <a href="card-list.php">Return to Gift Card List</a>
      </p>
    <?php else: ?>
      <div class="breadcrumbs">
        <a href="card-list.php">Gift Card List</a>
        <span>/</span>
        <span><?= htmlspecialchars($card['cardName'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
      </div>

      <section class="detail-layout">
        <div class="detail-image">
          <img src="images/gift-card.svg"
               alt="<?= htmlspecialchars($card['cardName'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?> gift card">
        </div>

        <div class="detail-content">
          <p class="eyebrow">GIFT CARD DETAILS</p>
          <h1><?= htmlspecialchars($card['cardName'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h1>

          <div class="detail-price">
            $<?= number_format((float) $card['cardValue'], 2) ?>
            <span>USD gift card value</span>
          </div>

          <div class="detail-facts">
            <div>
              <span>Card type</span>
              <strong><?= htmlspecialchars($card['cardType'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></strong>
            </div>
            <div>
              <span>Points required</span>
              <strong><?= number_format((int) $card['points']) ?> points</strong>
            </div>
            <div>
              <span>Card ID</span>
              <strong>GC-<?= (int) $card['cardId'] ?></strong>
            </div>
          </div>

          <div class="detail-actions">
            <a class="button button-primary"
               href="redeem.php?card_id=<?= (int) $card['cardId'] ?>">
              Redeem Gift Card
            </a>
            <?php if (($_SESSION['role'] ?? null) === 'Admin'): ?>
              <a class="button button-primary"
                 href="card-update.php?card_id=<?= (int) $card['cardId'] ?>">
                Update Gift Card
              </a>
              <a class="button button-danger-outline"
                 href="card-delete.php?card_id=<?= (int) $card['cardId'] ?>">
                Delete Gift Card
              </a>
            <?php endif; ?>
          </div>

          <a class="back-link" href="card-list.php">← Return to Gift Card List</a>
        </div>
      </section>
    <?php endif; ?>
  </main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
