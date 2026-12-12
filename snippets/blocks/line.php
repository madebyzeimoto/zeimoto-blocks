<?php
// ==========================================================
// Plugins :: zeimoto :: Blocks :: Snippets :: Blocks :: Line
// ==========================================================
//
// Renders a divider within the selected block width.
//
// ==========================================================

declare(strict_types=1);

/** @var \Kirby\Cms\Block $block */
$width = $block->width()->or("base")->value();
?>

<div id="<?= esc($block->id()) ?>" class="mds-blocks mds-blocks-line" data-width="<?= esc($width) ?>">
  <div class="mds-blocks-box">
    <hr class="mds-blocks-divider">
  </div>
</div>
