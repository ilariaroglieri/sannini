<?php snippet('img-module', [
  'imgLayout' => $block->img_layout()->value(),
  'alignment' => $block->alignment()->value(),
  'fullImg'   => $block->full_w_img()->toFiles()->first(),
  'mediumImg' => $block->medium_img()->toFiles()->first(),
  'smallImg'  => $block->small_img()->toFiles(),
  'smallImg1'   => $block->image_s1()->toFiles(),
  'smallImg2'   => $block->image_s2()->toFiles(),
  'smallImg3'   => $block->image_s3()->toFiles(),

  'fullImgMobile'   => $block->full_w_img_mobile()->toFiles()->first(),
  'mediumImgMobile' => $block->medium_img_mobile()->toFiles()->first(),
  'smallImgMobile'  => $block->small_img_mobile()->toFiles(),
  'smallImg1Mobile'   => $block->image_s1_mobile()->toFiles(),
  'smallImg2Mobile'   => $block->image_s2_mobile()->toFiles(),
  'smallImg3Mobile'   => $block->image_s3_mobile()->toFiles(),

  'spaceBelow' => $block->space_below()
]) ?>