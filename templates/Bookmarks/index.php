<h1>Bookmarks</h1>
<?php if ($identity): ?>
<?= $this->Html->link('Adicionar Bookmark', ['action' => 'add'], ['class' => 'btn btn-primary mb-3']) ?>
<?php endif; ?>
<table class="table table-striped table-hover">
    <thead>
        <tr>
            <th>Título</th>
            <th>URL</th>
            <th>Usuário</th>
            <th>Tags</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($bookmarks as $bookmark): ?>
        <tr>
            <td><?= h($bookmark->title) ?></td>
            <td><?= $this->Html->link($bookmark->url, $bookmark->url, ['target' => '_blank']) ?></td>
            <td><?= h($bookmark->user->name) ?></td>
            <td><?= implode(', ', array_map(fn($t) => h($t->title), $bookmark->tags)) ?></td>
            <td>
                <?= $this->Html->link('Editar', ['action' => 'edit', $bookmark->id], ['class' => 'btn btn-sm btn-warning']) ?>
                <?= $this->Form->postLink('Excluir', ['action' => 'delete', $bookmark->id], [
                    'confirm' => 'Tem certeza?',
                    'class' => 'btn btn-sm btn-danger ms-1'
                ]) ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

