<div class="line"><h1>Товары и гарантии</h1>
<a class="button" href="/products/create">＋ Добавить товар</a></div>
<?php if ($notice): ?><p role="status"><?= e($notice) ?></p><?php endif ?>
<section>
<div class="line filter">
<form action="/products/list">
<label for="brand">Бренд</label>
<select id="brand" name="brand">
<option value="">Все бренды</option>
<?php foreach ($brands as $value): ?>
<option <?= $value === $brand ? 'selected' : '' ?> value="<?= e($value) ?>"><?= e($value) ?></option>
<?php endforeach ?>
</select>
<button class="secondary">Применить</button>
<?php if ($brand !== ''): ?><a href="/products/list?brand=">Сбросить</a><?php endif ?>
</form>
<span>Найдено товаров — <?= count($rows) ?></span>
</div>
<div class="scroll">
<table>
<thead><tr><th>Товар</th><th>Бренд</th><th>Покупка</th><th>Срок</th><th aria-sort="descending">Гарантия до ↓</th><th>Статус</th><th></th></tr></thead>
<tbody>
<?php foreach ($rows as $row): ?>
<tr>
<td><strong><?= e($row['name']) ?></strong></td>
<td><?= e($row['brand']) ?></td>
<td><?= date('d.m.Y', strtotime($row['purchased_on'])) ?></td>
<td><?= (int)$row['duration_months'] ?> мес.</td>
<td><?= date('d.m.Y', strtotime($row['expires_on'])) ?></td>
<td><span class="badge <?= $row['active'] ? '' : 'expired' ?>"><?= $row['active'] ? 'Действует' : 'Истекла' ?></span></td>
<td><a href="/products/edit/<?= (int)$row['id'] ?>" aria-label="Изменить <?= e($row['name']) ?>">Изменить</a></td>
</tr>
<?php endforeach ?>
<?php if (!$rows): ?><tr><td colspan="7">Товаров пока нет.</td></tr><?php endif ?>
</tbody></table>
</div></section>
