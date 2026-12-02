<?php
/** @var \Institution\Model\Entity\Institution $institution */
/** @var \Cake\ORM\Entity $passport */
/** @var bool $canEdit */
$fields = [
    'legacy_ikod' => ['Рамзи муассиса дар EMIS KASB', 'number'],
    'license_number' => ['Рақами иҷозатнома', 'text'],
    'license_valid_from' => ['Оғози амали иҷозатнома', 'date'],
    'license_valid_until' => ['Анҷоми амали иҷозатнома', 'date'],
    'accreditation_number' => ['Рақами аккредитатсия', 'text'],
    'accreditation_valid_from' => ['Оғози аккредитатсия', 'date'],
    'accreditation_valid_until' => ['Анҷоми аккредитатсия', 'date'],
    'building_count' => ['Шумораи биноҳо', 'number'],
    'classroom_count' => ['Шумораи синфхонаҳо', 'number'],
    'computer_count' => ['Шумораи компютерҳо', 'number'],
    'dormitory_count' => ['Шумораи хобгоҳҳо', 'number'],
];
?>
<section class="content-header">
    <h1><?= h('Маълумоти муассиса — EMIS KASB') ?></h1>
    <p><?= h($institution->name) ?> (<?= h($institution->code) ?>)</p>
    <p><?= h('Ному суроға ва маълумоти асосии муассиса дар бахши стандартии OpenEMIS таҳрир мешаванд.') ?></p>
</section>
<section class="content">
    <div class="box box-primary"><div class="box-body">
        <?= $this->Form->create($passport, ['url' => ['plugin' => 'Institution', 'controller' => 'KasbProfiles', 'action' => 'index']]) ?>
        <?php foreach ($fields as $field => [$label, $type]): ?>
            <?php
            $options = ['label' => $label, 'type' => $type, 'disabled' => !$canEdit];
            if ($type === 'number') {
                $options['min'] = 0;
                $options['step'] = 1;
            }
            echo $this->Form->control($field, $options);
            if ($passport->getError($field)) {
                echo '<p class="text-danger">' . h(implode('; ', $passport->getError($field))) . '</p>';
            }
            ?>
        <?php endforeach; ?>
        <?php if ($canEdit): ?>
            <?= $this->Form->button('Сабт кардан', ['class' => 'btn btn-primary']) ?>
        <?php endif; ?>
        <?= $this->Form->end() ?>
    </div></div>
</section>
