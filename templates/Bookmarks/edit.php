<h1>Editar Bookmark</h1>

<?= $this->Form->create($bookmark) ?>
<?= $this->Form->control('title') ?>
<?= $this->Form->control('url') ?>

<?= $this->Form->control('tags._ids', [
    'type' => 'select',
    'multiple' => true,
    'label' => 'Tags',
    'options' => $tags
]) ?>

<?= $this->Form->button('Salvar') ?>
<?= $this->Form->end() ?>
