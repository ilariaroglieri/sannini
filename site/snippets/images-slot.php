<?php
  $count = count($images);
  $w = $count === 1 ? '' : 'd-half';
  $mobileImages = $mobileImages ?? null;
?>

<div class="element multi d-one-third m-whole <?php if ($count > 1): ?>d-flex flex-row m-column <?php elseif ($count == 0): ?>m-hidden<?php endif; ?>" data-reveal="parent">
  <?php foreach ($images->values() as $i => $img): ?>
    <div class="inner-img-element">
      <?= snippet('image-w-caption', [
        'img' => $img,
        'mobileImg' => $mobileImages?->nth($i),
        'classes' => 'm-whole reveal-child'
      ]) ?>
    </div>
  <?php endforeach ?>
</div>
