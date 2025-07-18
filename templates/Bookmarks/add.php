<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Bookmark $bookmark
 */
?>
<h1>Adicionar Bookmark</h1>

<?= $this->Form->create($bookmark) ?>
<fieldset>
    <legend>Novo Bookmark</legend>
    <?php
        echo $this->Form->control('title', ['label' => 'Título']);
        echo $this->Form->control('url', ['label' => 'URL']);
        echo $this->Form->control('description', ['label' => 'Descrição']);
        echo $this->Form->control('tags._ids', [
            'type' => 'select',
            'multiple' => 'checkbox',
            'label' => 'Tags',
            'options' => $tags // você precisa passar a variável $tags no controller
        ]);
    ?>
</fieldset>
<?= $this->Form->button('Salvar') ?>
<?= $this->Form->end() ?>

<p><?= $this->Html->link('Voltar para a lista', ['action' => 'index']) ?></p>
