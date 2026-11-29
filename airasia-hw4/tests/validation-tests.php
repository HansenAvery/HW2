<?php
require_once __DIR__ . '/../includes/validation.php';

$validGiftCard = [
    'card_name' => 'Test Gift Card',
    'card_type' => 'Shopping',
    'card_value' => '25.00',
    'points_required' => '2500',
];
$validCustomer = [
    'username' => 'newcustomer',
    'first_name' => 'New',
    'last_name' => 'Customer',
    'password' => 'test-password',
];

$tests = [
    'Valid Gift Card data' => static fn(): bool =>
        validateGiftCardInput($validGiftCard)['errors'] === [],
    'Blank Card Name' => static fn(): bool =>
        isset(validateGiftCardInput(array_merge($validGiftCard, ['card_name' => '']))['errors']['card_name']),
    'Altered or invalid Card Type' => static fn(): bool =>
        isset(validateGiftCardInput(array_merge($validGiftCard, ['card_type' => 'Not a valid type']))['errors']['card_type']),
    'Zero or negative Card Value' => static fn(): bool =>
        isset(validateGiftCardInput(array_merge($validGiftCard, ['card_value' => '0']))['errors']['card_value'])
        && isset(validateGiftCardInput(array_merge($validGiftCard, ['card_value' => '-1']))['errors']['card_value']),
    'Invalid Points Required' => static fn(): bool =>
        isset(validateGiftCardInput(array_merge($validGiftCard, ['points_required' => '2.5']))['errors']['points_required'])
        && isset(validateGiftCardInput(array_merge($validGiftCard, ['points_required' => '0']))['errors']['points_required']),
    'Valid Gift Card identifier' => static fn(): bool =>
        validateGiftCardId('12') === 12,
    'Invalid Gift Card identifier' => static fn(): bool =>
        validateGiftCardId('1 OR 1=1') === null
        && validateGiftCardId('0') === null
        && validateGiftCardId(['12']) === null,
    'Valid Customer data excludes password from returned values' => static fn(): bool =>
        validateCustomerInput($validCustomer)['errors'] === []
        && !array_key_exists('password', validateCustomerInput($validCustomer)['values']),
    'Customer required fields' => static fn(): bool =>
        count(validateCustomerInput([
            'username' => '',
            'first_name' => '',
            'last_name' => '',
            'password' => '',
        ])['errors']) === 4,
    'Customer fields respect database size limits' => static fn(): bool =>
        isset(validateCustomerInput([
            'username' => str_repeat('u', 101),
            'first_name' => 'First',
            'last_name' => 'Last',
            'password' => 'password',
        ])['errors']['username'])
        && isset(validateCustomerInput(array_merge($validCustomer, [
            'password' => str_repeat('p', 73),
        ]))['errors']['password']),
];

$results = [];
$passedCount = 0;
foreach ($tests as $name => $test) {
    $passed = $test();
    $results[] = ['name' => $name, 'passed' => $passed];
    if ($passed) {
        $passedCount++;
    }
}
$testCount = count($results);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Gift Card Validation Tests</title>
  <link rel="stylesheet" href="../css/style.css">
  <style>
    .validation-tests { margin: 0; padding: 0; list-style: none; }
    .validation-tests li { display: flex; gap: 16px; padding: 12px 0; border-bottom: 1px solid var(--line); }
    .validation-tests .pass { color: var(--green); font-weight: 800; }
    .validation-tests .fail { color: var(--red); font-weight: 800; }
  </style>
</head>
<body>
  <main class="container">
    <p class="eyebrow">TESTS</p>
    <h1>Gift Card Validation Tests</h1>
    <p class="muted">
      These tests call the validation functions only; they do not connect to or modify the database.
    </p>

    <ul class="validation-tests">
      <?php foreach ($results as $result): ?>
        <li>
          <strong class="<?= $result['passed'] ? 'pass' : 'fail' ?>">
            <?= $result['passed'] ? 'PASS' : 'FAIL' ?>
          </strong>
          <span><?= htmlspecialchars($result['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
        </li>
      <?php endforeach; ?>
    </ul>

    <p><strong><?= $passedCount ?> of <?= $testCount ?> tests passed.</strong></p>
    <a class="button button-secondary" href="../card-list.php">Return to Gift Card List</a>
  </main>
</body>
</html>
