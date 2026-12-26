<?php

/** Prints a labelled input together with its validation message. */
function field(string $name, string $label, array $values, array $errors, string $type = 'text', string $extra = ''): void
{
    $error = $errors[$name] ?? null;
    ?>
    <div class="field">
        <label for="<?= e($name) ?>"><?= e($label) ?></label>
        <input id="<?= e($name) ?>" name="<?= e($name) ?>" type="<?= e($type) ?>"
               value="<?= $type === 'password' ? '' : e($values[$name] ?? '') ?>"
               <?= $error ? 'aria-invalid="true"' : '' ?> <?= $extra ?> required>
        <small class="error" data-error-for="<?= e($name) ?>"><?= e($error) ?></small>
    </div>
    <?php
}

/** The fields shared by the registration and staff edit forms. */
function profile_fields(array $values, array $errors, array $planList): void
{
    field('first_name', 'First name', $values, $errors, 'text', 'maxlength="60" autocomplete="given-name"');
    field('last_name', 'Last name', $values, $errors, 'text', 'maxlength="60" autocomplete="family-name"');
    field('email', 'Email', $values, $errors, 'email', 'maxlength="120" autocomplete="email"');
    field('phone', 'Mobile number', $values, $errors, 'tel', 'maxlength="20" autocomplete="tel" placeholder="0917 123 4567"');
    field('birthdate', 'Date of birth', $values, $errors, 'date', 'autocomplete="bday"');
    ?>
    <div class="field">
        <label for="plan_id">Membership plan</label>
        <select id="plan_id" name="plan_id" required>
            <option value="">Choose a plan</option>
            <?php foreach ($planList as $plan): ?>
                <option value="<?= (int) $plan['id'] ?>" <?= (int) ($values['plan_id'] ?? 0) === (int) $plan['id'] ? 'selected' : '' ?>>
                    <?= e($plan['name']) ?> (<?= e(peso($plan['price'])) ?>)
                </option>
            <?php endforeach; ?>
        </select>
        <small class="error" data-error-for="plan_id"><?= e($errors['plan_id'] ?? null) ?></small>
    </div>
    <?php
}
