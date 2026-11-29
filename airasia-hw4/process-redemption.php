<?php
require_once __DIR__ . '/includes/authorization.php';
requireRole('Admin', 'Customer');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: redeem.php', true, 303);
    exit;
}

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/validation.php';

$cardId = validateGiftCardId($_POST['card_id'] ?? null);
if ($cardId === null) {
    header('Location: redeem.php?error=invalid_card', true, 303);
    exit;
}

$errorCode = null;
$redemptionId = null;
$pdo->beginTransaction();

try {
    $statement = $pdo->prepare(
        'SELECT cardId, points
         FROM GIFTCARD WHERE cardId = :card_id'
    );
    $statement->execute([':card_id' => $cardId]);
    $card = $statement->fetch();

    if ($card === false) {
        $errorCode = 'card_not_found';
    } else {
        $statement = $pdo->prepare(
            'SELECT accountId, points
             FROM ACCOUNT WHERE userId = :user_id ORDER BY accountId LIMIT 1'
        );
        $statement->execute([':user_id' => $_SESSION['userId']]);
        $account = $statement->fetch();

        if ($account === false) {
            $errorCode = 'account_unavailable';
        } elseif ((int) $card['points'] < 1) {
            $errorCode = 'card_not_found';
        } elseif ((int) $account['points'] < (int) $card['points']) {
            $errorCode = 'insufficient_points';
        } else {
            $statement = $pdo->prepare(
                'INSERT INTO REDEMPTION (userId, cardId, pointsUsed)
                 VALUES (:user_id, :card_id, :points_used)'
            );
            $statement->execute([
                ':user_id' => $_SESSION['userId'],
                ':card_id' => $cardId,
                ':points_used' => (int) $card['points'],
            ]);
            $redemptionId = (int) $pdo->lastInsertId();

            $statement = $pdo->prepare(
                'UPDATE ACCOUNT
                 SET points = points - :points
                 WHERE accountId = :account_id AND userId = :user_id
                   AND points >= :required_points'
            );
            $statement->execute([
                ':points' => (int) $card['points'],
                ':account_id' => $account['accountId'],
                ':user_id' => $_SESSION['userId'],
                ':required_points' => (int) $card['points'],
            ]);

            if ($statement->rowCount() !== 1) {
                $errorCode = 'balance_changed';
                $redemptionId = null;
            }
        }
    }

    if ($errorCode !== null) {
        $pdo->rollBack();
    } else {
        $pdo->commit();
    }
} catch (Throwable $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    throw $exception;
}

if ($errorCode !== null) {
    header(
        'Location: redeem.php?card_id=' . rawurlencode((string) $cardId)
        . '&error=' . rawurlencode($errorCode),
        true,
        303
    );
    exit;
}

header(
    'Location: redeem.php?redemption_id=' . rawurlencode((string) $redemptionId),
    true,
    303
);
exit;
