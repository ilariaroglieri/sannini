<?php
  $showCaption = $showCaption ?? true;
  $mobileImg = $mobileImg ?? null;
  $orientationM = '';
  $classes = $classes ?? '';
?>

<?php if ($img !== null):
	$orientation = $img->dimensions()->orientation();
  $mobileCrop = $img->mobileCropVertical()->toBool() ?? false;
  $mobileSpaceBelow = $img->addSpaceBelowMobile()->toBool() === true ? 'm-space-below' : '';

  // Focus desktop
  $focus = $img->focus()->isNotEmpty() ? $img->focus()->value() : 'center';

  if ($mobileImg !== null):
    $orientationM = 'm-' . $mobileImg->dimensions()->orientation();
    $focusM = $mobileImg->focus()->isNotEmpty() ? $mobileImg->focus()->value() : 'center';
  else:
    $orientationM = $mobileCrop ? 'm-portrait' : 'm-' . $orientation;
    $focusM = $focus;
  endif;
?>

  <figure class="<?= $classes .' '. $orientation .' '. $orientationM . ' ' . $mobileSpaceBelow ?>">
    <picture>
      <?php if ($mobileImg): ?>
        <source media="(max-width: 640px)" srcset="<?= $mobileImg->url() ?>">
      <?php endif ?>
      <img
        src="<?= $img->url() ?>"
        style="--focus: <?=  $focus; ?>; --focus-m: <?= $focusM ?>; ?>;"
        alt="<?= $img->alt()->esc() ?>">
    </picture>
    <?php if (($showCaption == true) && ($img->caption()->isNotEmpty())): ?>
      <figcaption class="s-small"><?= html($img->caption()) ?></figcaption>
    <?php endif ?>
  </figure>

<?php endif; ?>