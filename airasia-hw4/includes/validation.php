<?php
function allowedGiftCardTypes(): array
{
    return [
        'Shopping',
        'Food & Beverage',
        'Transportation',
        'Travel',
        'Entertainment',
        'Gaming',
        'Electronics',
    ];
}

function validateGiftCardId(mixed $value): ?int
{
    if (!is_string($value) && !is_int($value)) {
        return null;
    }

    $cardId = filter_var(
        $value,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    return $cardId === false ? null : $cardId;
}

function validateGiftCardInput(array $input): array
{
    $values = [
        'card_name' => is_string($input['card_name'] ?? null)
            ? trim($input['card_name'])
            : '',
        'card_type' => is_string($input['card_type'] ?? null)
            ? trim($input['card_type'])
            : '',
        'card_value' => is_string($input['card_value'] ?? null)
            ? trim($input['card_value'])
            : '',
        'points_required' => is_string($input['points_required'] ?? null)
            ? trim($input['points_required'])
            : '',
    ];
    $errors = [];

    if ($values['card_name'] === '') {
        $errors['card_name'] = 'Card name is required.';
    } elseif (strlen($values['card_name']) > 100) {
        $errors['card_name'] = 'Card name must be 100 characters or fewer.';
    }

    if (!in_array($values['card_type'], allowedGiftCardTypes(), true)) {
        $errors['card_type'] = 'Select a valid card type.';
    }

    if (
        preg_match('/^\d+(?:\.\d{1,2})?$/D', $values['card_value']) !== 1
        || !is_finite((float) $values['card_value'])
        || (float) $values['card_value'] <= 0
    ) {
        $errors['card_value'] = 'Enter a card value greater than zero with up to two decimal places.';
    }

    $points = filter_var(
        $values['points_required'],
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );
    if ($points === false) {
        $errors['points_required'] = 'Points required must be a positive whole number.';
    } else {
        $values['points_required'] = (string) $points;
    }

    return ['values' => $values, 'errors' => $errors];
}

function validateCustomerInput(array $input): array
{
    $values = [
        'username' => is_string($input['username'] ?? null)
            ? trim($input['username'])
            : '',
        'first_name' => is_string($input['first_name'] ?? null)
            ? trim($input['first_name'])
            : '',
        'last_name' => is_string($input['last_name'] ?? null)
            ? trim($input['last_name'])
            : '',
    ];
    $errors = [];

    foreach ([
        'username' => 'Username',
        'first_name' => 'First name',
        'last_name' => 'Last name',
    ] as $field => $label) {
        if ($values[$field] === '') {
            $errors[$field] = $label . ' is required.';
        } elseif (strlen($values[$field]) > 100) {
            $errors[$field] = $label . ' must be 100 characters or fewer.';
        }
    }

    $password = $input['password'] ?? null;
    if (!is_string($password) || $password === '') {
        $errors['password'] = 'Password is required.';
    } elseif (strlen($password) > 72) {
        $errors['password'] = 'Password must be 72 bytes or fewer.';
    }

    return ['values' => $values, 'errors' => $errors];
}
