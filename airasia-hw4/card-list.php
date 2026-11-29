
<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
$query = $pdo->query(
    'SELECT cardId, cardName, cardType, cardValue, points FROM GIFTCARD ORDER BY cardId'
);
$cards = $query->fetchAll();

$pageTitle = 'AirAsia Gift Cards | Browse Cards';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>

  <main class="container">
    <section class="page-heading">
      <div>
        <p class="eyebrow">REWARDS STORE</p>
        <h1>Gift cards</h1>
        <p class="muted">Choose a gift card and redeem your points.</p>
      </div>
      <?php if (($_SESSION['role'] ?? null) === 'Admin'): ?>
        <a class="button button-primary" href="card-add.php">＋ Add Gift Card</a>
      <?php endif; ?>
    </section>

    <section class="welcome-strip">
      <div>
        <strong>Make your points go further</strong>
        <p>Browse popular gift cards available in the rewards store.</p>
      </div>
      <img src="images/gift-card.svg" alt="" class="strip-art">
    </section>

    <div class="section-heading">
      <h2>Available gift cards</h2>
      <span class="muted"><?= count($cards) ?> cards</span>
    </div>

    <section class="card-grid" aria-label="Available gift cards">
      <?php if ($cards === []): ?>
        <p class="empty-state">No gift cards are available yet.</p>
      <?php else: ?>
        <?php foreach ($cards as $card): ?>
          <?php
          $cardUrl = 'card-details.php?card_id=' . rawurlencode((string) $card['cardId']);
          $cardName = htmlspecialchars($card['cardName'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
          ?>
          <article class="gift-card-item">
            <a class="gift-card-link" href="<?= $cardUrl ?>">
              <img src="images/gift-card.svg" alt="<?= $cardName ?> gift card">
              <span class="card-type"><?= htmlspecialchars($card['cardType'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
              <h3><?= $cardName ?></h3>
              <p class="card-value">$<?= number_format((float) $card['cardValue'], 2) ?> USD</p>
              <div class="points">
                <span>Points required</span>
                <strong><?= number_format((int) $card['points']) ?> pts</strong>
              </div>
              <span class="text-link">View details →</span>
            </a>
          </article>
        <?php endforeach; ?>
      <?php endif; ?>
    </section>
  </main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
