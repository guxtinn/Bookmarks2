<h1>Cadastro</h1>

<?= $this->Form->create($user) ?>
<?= $this->Form->control('name') ?>
<?= $this->Form->control('email') ?>
<?= $this->Form->control('password') ?>
<?= $this->Form->button('Registrar') ?>
<?= $this->Form->end() ?>
