<?php
// ==========================================================
// Plugins :: zeimoto :: Blocks :: Snippets :: Blocks :: List
// ==========================================================
//
// Renders the saved list markup within its block boundary.
//
// ==========================================================

declare(strict_types=1);

/** @var \Kirby\Cms\Block $block */
$text  = $block->text();
$width = $block->width()->or("base")->value();
?>

<?php if ($text->isNotEmpty()): ?>
  <div id="<?= esc($block->id()) ?>" class="mds-blocks mds-blocks-list" data-width="<?= esc($width) ?>">
    <div class="mds-blocks-box">
      <?= $text ?>
    </div>
  </div>
<?php endif ?>
