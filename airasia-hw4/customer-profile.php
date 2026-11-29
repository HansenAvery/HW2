<?php
require_once __DIR__ . '/includes/authorization.php';
requireRole('Customer');
require_once __DIR__ . '/includes/db.php';

$statement = $pdo->prepare(
    'SELECT u.userName, u.firstName, u.lastName,
            a.accountId, a.accountType, a.points
     FROM USER u
     LEFT JOIN ACCOUNT a ON a.userId = u.userId
     WHERE u.userId = :user_id
     ORDER BY a.accountId'
);
$statement->execute([':user_id' => $_SESSION['userId']]);
$profileRows = $statement->fetchAll();
$customer = $profileRows[0] ?? null;

$pageTitle = 'AirAsia Gift Cards | Customer Profile';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>

  <main class="container">
    <section class="page-heading">
      <div>
        <p class="eyebrow">MY ACCOUNT</p>
        <h1>Customer profile</h1>
        <p class="muted">View your account details and available reward points.</p>
      </div>
    </section>

    <?php if ($customer === null): ?>
      <p class="page-message" role="alert">Your profile could not be found.</p>
    <?php else: ?>
      <section class="detail-content">
        <h2>Personal details</h2>
        <div class="detail-facts">
          <div>
            <span>Username</span>
            <strong><?= htmlspecialchars($customer['userName'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></strong>
          </div>
          <div>
            <span>First name</span>
            <strong><?= htmlspecialchars($customer['firstName'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></strong>
          </div>
          <div>
            <span>Last name</span>
            <strong><?= htmlspecialchars($customer['lastName'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></strong>
          </div>
        </div>

        <h2>Reward points</h2>
        <?php $hasAccount = false; ?>
        <?php foreach ($profileRows as $account): ?>
          <?php if ($account['accountId'] === null): ?>
            <?php continue; ?>
          <?php endif; ?>
          <?php $hasAccount = true; ?>
          <div class="detail-facts">
            <div>
              <span>Account type</span>
              <strong><?= htmlspecialchars($account['accountType'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></strong>
            </div>
            <div>
              <span>Available reward points</span>
              <strong><?= number_format((int) $account['points']) ?></strong>
            </div>
          </div>
        <?php endforeach; ?>
        <?php if (!$hasAccount): ?>
          <p class="muted">No reward account is currently linked to your profile.</p>
        <?php endif; ?>
      </section>
    <?php endif; ?>
  </main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
