<?php
  $imgLayout = $imgLayout ?? 'full';
  $alignment = $alignment ?? '';
  $isSpaceBelow = ($spaceBelow === null || $spaceBelow?->isEmpty()) ? true : $spaceBelow->isTrue();
  $spaceBelow = $isSpaceBelow ? 'space-below' : '';
?>

<section class="module img-module <?= $spaceBelow ?>">
  <div class="d-flex m-column <?= $alignment ?>">
    <?php if ($imgLayout == 'full'): ?>
      <div class="element d-whole m-whole <?= !$fullImg ? 'm-hidden' : '' ?>" data-reveal="parent">
        <div class="inner-img-element">
          <?php snippet('image-w-caption', [
            'img' => $fullImg,
            'mobileImg' => $fullImgMobile,
          ]); ?>
        </div>
      </div>
    <?php elseif ($imgLayout == 'm-s'): ?>
      <div class="element multi d-two-thirds m-whole <?= !$mediumImg ? 'm-hidden' : '' ?>" data-reveal="parent">
        <div class="inner-img-element">
          <?php snippet('image-w-caption', [
            'img' => $mediumImg,
            'mobileImg' => $mediumImgMobile,
          ]); ?>
        </div>
      </div>
      
      <?php snippet('images-slot', [
        'images' => $smallImg,
        'mobileImages' => $smallImgMobile
      ]) ?>
    <?php else: ?>
      <?php snippet('images-slot', [
        'images' => $smallImg1,
        'mobileImages' => $smallImg1Mobile
      ]) ?>
      <?php snippet('images-slot', [
        'images' => $smallImg2,
        'mobileImages' => $smallImg2Mobile
      ]) ?>
      <?php snippet('images-slot', [
        'images' => $smallImg3,
        'mobileImages' => $smallImg3Mobile
      ]) ?>
    <?php endif; ?>
  </div>
</section>