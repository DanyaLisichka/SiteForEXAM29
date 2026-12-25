<div class="editor">
<a href="/products/list">← Все товары</a>
<h1><?= e($title) ?></h1>
<section>
<form method="post">
<input type="hidden" name="csrf" value="<?= e($token) ?>">
<?php foreach ($errors as $error): ?><p role="alert"><?= e($error) ?></p><?php endforeach ?>
<label>Название товара<input name="name" required maxlength="120" value="<?= e($data['name']) ?>"></label>
<label>Бренд<input name="brand" required maxlength="60" value="<?= e($data['brand']) ?>"></label>
<div class="dates">
<label>Дата покупки<input type="date" name="purchased_on" required min="1000-01-01" max="<?= date('Y-m-d') ?>" value="<?= e($data['purchased_on']) ?>"></label>
<label>Гарантия в месяцах<input type="number" name="duration_months" min="1" max="120" required value="<?= e($data['duration_months']) ?>"></label>
</div>
<output></output>
<button>Сохранить</button> <a href="/products/list">Отмена</a>
</form>
</section>
</div>
