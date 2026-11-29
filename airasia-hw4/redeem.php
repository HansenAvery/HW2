<?php
require_once __DIR__ . '/includes/authorization.php';
requireRole('Admin', 'Customer');
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/validation.php';

$cards = $pdo->query(
    'SELECT cardId, cardName, cardType, cardValue, points
     FROM GIFTCARD ORDER BY cardId'
)->fetchAll();

$accountStatement = $pdo->prepare(
    'SELECT accountId, accountType, points
     FROM ACCOUNT WHERE userId = :user_id ORDER BY accountId LIMIT 1'
);
$accountStatement->execute([':user_id' => $_SESSION['userId']]);
$account = $accountStatement->fetch();

$hasCardSelection = array_key_exists('card_id', $_GET);
$cardId = $hasCardSelection ? validateGiftCardId($_GET['card_id']) : null;
$selectedCard = null;
$errorMessages = [
    'invalid_card' => 'Select a valid gift card.',
    'card_not_found' => 'That gift card is no longer available.',
    'account_unavailable' => 'No reward account is linked to your profile.',
    'insufficient_points' => 'You do not have enough points for this gift card.',
    'balance_changed' => 'Your point balance changed. Please review it and try again.',
];
$errorCode = is_string($_GET['error'] ?? null) ? $_GET['error'] : '';
$errorMessage = $errorMessages[$errorCode] ?? null;

if ($hasCardSelection && $cardId === null) {
    $errorMessage = $errorMessages['invalid_card'];
} elseif ($cardId !== null) {
    $statement = $pdo->prepare(
        'SELECT cardId, cardName, cardType, cardValue, points
         FROM GIFTCARD WHERE cardId = :card_id'
    );
    $statement->execute([':card_id' => $cardId]);
    $selectedCard = $statement->fetch();
    if ($selectedCard === false) {
        $selectedCard = null;
        $errorMessage = $errorMessages['card_not_found'];
    }
}

$confirmation = null;
$redemptionId = validateGiftCardId($_GET['redemption_id'] ?? null);
if ($redemptionId !== null) {
    $statement = $pdo->prepare(
        'SELECT g.cardName, g.cardValue, r.pointsUsed, a.points AS remainingPoints
         FROM REDEMPTION r
         JOIN GIFTCARD g ON g.cardId = r.cardId
         JOIN ACCOUNT a ON a.userId = r.userId
         WHERE r.redemptionId = :redemption_id AND r.userId = :user_id
         ORDER BY a.accountId LIMIT 1'
    );
    $statement->execute([
        ':redemption_id' => $redemptionId,
        ':user_id' => $_SESSION['userId'],
    ]);
    $confirmation = $statement->fetch();
    if ($confirmation === false) {
        $confirmation = null;
    }
}

$pageTitle = 'AirAsia Gift Cards | Redeem Points';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>

  <main class="container">
    <section class="page-heading">
      <div>
        <p class="eyebrow">REWARDS STORE</p>
        <h1>Redeem gift cards</h1>
        <p class="muted">Select a gift card and confirm how many points it uses.</p>
      </div>
    </section>

    <?php if ($confirmation !== null): ?>
      <section class="page-message" role="status">
        <h2>Redemption confirmed</h2>
        <p>
          <?= htmlspecialchars($confirmation['cardName'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
          ($<?= number_format((float) $confirmation['cardValue'], 2) ?>) redeemed for
          <?= number_format((int) $confirmation['pointsUsed']) ?> points.
        </p>
        <p>
          Available balance:
          <strong><?= number_format((int) $confirmation['remainingPoints']) ?> points</strong>
        </p>
      </section>
    <?php endif; ?>

    <?php if ($errorMessage !== null): ?>
      <p class="page-message" role="alert">
        <?= htmlspecialchars($errorMessage, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
      </p>
    <?php endif; ?>

    <?php if ($account === false): ?>
      <p class="page-message" role="alert">
        No reward account is linked to your profile, so you cannot redeem points.
      </p>
    <?php else: ?>
      <p class="muted">
        <?= htmlspecialchars($account['accountType'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
        account balance: <strong><?= number_format((int) $account['points']) ?> points</strong>
      </p>
    <?php endif; ?>

    <?php if ($selectedCard !== null): ?>
      <section class="detail-layout">
        <div class="detail-content">
          <p class="eyebrow">REDEMPTION DETAILS</p>
          <h2><?= htmlspecialchars($selectedCard['cardName'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h2>
          <div class="detail-facts">
            <div>
              <span>Gift card value</span>
              <strong>$<?= number_format((float) $selectedCard['cardValue'], 2) ?> USD</strong>
            </div>
            <div>
              <span>Points required</span>
              <strong><?= number_format((int) $selectedCard['points']) ?> points</strong>
            </div>
          </div>

          <?php if ($account !== false && (int) $account['points'] < (int) $selectedCard['points']): ?>
            <p class="page-message" role="alert">
              You do not have enough points for this gift card.
            </p>
          <?php endif; ?>

          <?php if ($account !== false): ?>
            <form class="form-actions" action="process-redemption.php" method="post">
              <input type="hidden" name="card_id" value="<?= (int) $selectedCard['cardId'] ?>">
              <button class="button button-primary" type="submit"
                      <?= (int) $account['points'] < (int) $selectedCard['points'] ? 'disabled' : '' ?>>
                Confirm Redemption
              </button>
              <a class="button button-secondary" href="redeem.php">Choose another card</a>
            </form>
          <?php endif; ?>
        </div>
      </section>
    <?php endif; ?>

    <div class="section-heading">
      <h2>Available gift cards</h2>
      <span class="muted"><?= count($cards) ?> cards</span>
    </div>

    <section class="card-grid" aria-label="Available gift cards to redeem">
      <?php if ($cards === []): ?>
        <p class="empty-state">No gift cards are available to redeem.</p>
      <?php else: ?>
        <?php foreach ($cards as $card): ?>
          <article class="gift-card-item">
            <div class="gift-card-link">
              <span class="card-type"><?= htmlspecialchars($card['cardType'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
              <h3><?= htmlspecialchars($card['cardName'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h3>
              <p class="card-value">$<?= number_format((float) $card['cardValue'], 2) ?> USD</p>
              <div class="points">
                <span>Points required</span>
                <strong><?= number_format((int) $card['points']) ?> pts</strong>
              </div>
              <a class="text-link" href="redeem.php?card_id=<?= (int) $card['cardId'] ?>">
                Select to redeem
              </a>
            </div>
          </article>
        <?php endforeach; ?>
      <?php endif; ?>
    </section>
  </main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
