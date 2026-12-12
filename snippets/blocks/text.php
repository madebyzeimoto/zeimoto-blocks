<?php
// ==========================================================
// Plugins :: zeimoto :: Blocks :: Snippets :: Blocks :: Text
// ==========================================================
//
// Renders saved rich text within its block boundary.
//
// ==========================================================

declare(strict_types=1);

/** @var \Kirby\Cms\Block $block */
$text  = $block->text();
$width = $block->width()->or("base")->value();
?>

<?php if ($text->isNotEmpty()): ?>
  <div id="<?= esc($block->id()) ?>" class="mds-blocks mds-blocks-text" data-width="<?= esc($width) ?>">
    <div class="mds-blocks-box">
      <?= $text ?>
    </div>
  </div>
<?php endif ?>
