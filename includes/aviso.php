<?php $flash = consumirFlash(); ?>
<?php if ($flash): ?>
<p class="aviso <?= $flash['tipo'] === 'erro' ? 'aviso-erro' : 'aviso-ok' ?>"><?= e($flash['texto']) ?></p>
<?php endif; ?>
