<?php $detail = $programDetails[$index] ?? []; ?>
<div class="broadcast-cover cover-<?= ($index % 4) + 1 ?><?= !empty($detail['image']) ? ' has-official-cover' : '' ?>" aria-hidden="true">
<?php if (!empty($detail['image'])): ?><img src="<?= e($detail['image']) ?>" alt="" width="<?= (int) ($detail['width'] ?? 720) ?>" height="<?= (int) ($detail['height'] ?? 900) ?>" loading="lazy"><?php else: ?><div><span>FONTE TV</span><span>ARTE PROVISÓRIA</span></div><strong><?= e($title) ?></strong><i></i><span class="cover-bottom">INFORMAÇÃO, EDUCAÇÃO E FÉ.</span><?php endif; ?>
</div>
