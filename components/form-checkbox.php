<?php

function pd_form_checkbox(array $args = []): void {
    $id          = $args['id']          ?? uniqid('cb_');
    $name        = $args['name']        ?? 'checkbox';
    $required    = !empty($args['required']);
    $label       = $args['label']       ?? '';
    $label_class = $args['label_class'] ?? 'text-primary';
    ?>
    <label class="checkbox flex items-center gap-3 cursor-pointer">
        <input type="checkbox"
               id="<?= esc_attr($id) ?>"
               name="<?= esc_attr($name) ?>"
               class="sr-only"
               <?= $required ? 'required' : '' ?>>
        <span class="form-checkbox rounded-full" aria-hidden="true">
            <svg class="form-checkbox__check" width="12" height="9" viewBox="0 0 12 9" fill="none">
                <path d="M1 4.5L4.5 8L11 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </span>
        <span class="text-base <?= esc_attr($label_class) ?>"><?= $label ?></span>
    </label>
    <?php
}
