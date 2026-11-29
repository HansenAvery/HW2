<?php
require_once __DIR__ . '/includes/authorization.php';
requireRole('Admin');
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/validation.php';

$form = [
    'username' => '',
    'first_name' => '',
    'last_name' => '',
];
$errors = [];
$created = ($_GET['created'] ?? '') === '1';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $validation = validateCustomerInput($_POST);
    $form = $validation['values'];
    $errors = $validation['errors'];

    if ($errors === []) {
        $statement = $pdo->prepare('SELECT 1 FROM USER WHERE userName = :username');
        $statement->execute([':username' => $form['username']]);
        if ($statement->fetchColumn() !== false) {
            $errors['username'] = 'That username is already in use.';
        }
    }

    if ($errors === []) {
        $passwordHash = password_hash($_POST['password'], PASSWORD_DEFAULT);

        try {
            $pdo->beginTransaction();
            $statement = $pdo->prepare(
                'INSERT INTO USER (userName, password, firstName, lastName, role)
                 VALUES (:username, :password, :first_name, :last_name, :role)'
            );
            $statement->execute([
                ':username' => $form['username'],
                ':password' => $passwordHash,
                ':first_name' => $form['first_name'],
                ':last_name' => $form['last_name'],
                ':role' => 'Customer',
            ]);

            $userId = (int) $pdo->lastInsertId();
            $statement = $pdo->prepare(
                'INSERT INTO ACCOUNT (userId, accountType, points)
                 VALUES (:user_id, :account_type, :points)'
            );
            $statement->execute([
                ':user_id' => $userId,
                ':account_type' => 'Standard',
                ':points' => 0,
            ]);
            $pdo->commit();
        } catch (PDOException $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }

        header('Location: cust-add.php?created=1', true, 303);
        exit;
    }
}

$pageTitle = 'AirAsia Gift Cards | Add Customer';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>

  <main class="container form-page">
    <div class="breadcrumbs">
      <a href="card-list.php">Gift cards</a>
      <span>/</span>
      <span>Add customer</span>
    </div>

    <section class="form-heading">
      <p class="eyebrow">CUSTOMER MANAGEMENT</p>
      <h1>Add a customer</h1>
      <p class="muted">Create a customer account for the rewards program.</p>
    </section>

    <?php if ($created): ?>
      <p class="page-message" role="status">Customer account created successfully.</p>
    <?php endif; ?>

    <?php if ($errors !== []): ?>
      <ul class="form-errors" role="alert">
        <?php foreach ($errors as $error): ?>
          <li><?= htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <form class="data-form" action="cust-add.php" method="post">
      <div class="form-field">
        <label for="username">Username</label>
        <input id="username" name="username" type="text"
               maxlength="100" autocomplete="username" required
               value="<?= htmlspecialchars($form['username'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
      </div>

      <div class="form-field">
        <label for="first-name">First name</label>
        <input id="first-name" name="first_name" type="text"
               maxlength="100" autocomplete="given-name" required
               value="<?= htmlspecialchars($form['first_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
      </div>

      <div class="form-field">
        <label for="last-name">Last name</label>
        <input id="last-name" name="last_name" type="text"
               maxlength="100" autocomplete="family-name" required
               value="<?= htmlspecialchars($form['last_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
      </div>

      <div class="form-field">
        <label for="password">Password</label>
        <input id="password" name="password" type="password"
               maxlength="72" autocomplete="new-password" required>
      </div>

      <div class="form-actions">
        <button class="button button-primary" type="submit">Create Customer</button>
        <a class="button button-secondary" href="card-list.php">Cancel</a>
      </div>
    </form>
  </main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
