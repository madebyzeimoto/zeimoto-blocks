<?php
// ==========================================================
// Plugins :: zeimoto :: Blocks :: Snippets :: Blocks :: Code
// ==========================================================
//
// Renders escaped code while preserving its stored whitespace.
//
// ==========================================================

declare(strict_types=1);

/** @var \Kirby\Cms\Block $block */
$code     = $block->code();
$language = $block->language()->or("text")->value();
$width    = $block->width()->or("base")->value();
?>

<?php if ($code->isNotEmpty()): ?>
  <div id="<?= esc($block->id()) ?>" class="mds-blocks mds-blocks-code" data-width="<?= esc($width) ?>">
    <div class="mds-blocks-box">
      <pre class="mds-blocks-group"><code class="mds-blocks-content mds-blocks-language-<?= esc($language) ?>"><?= $code->html() ?></code></pre>
    </div>
  </div>
<?php endif ?>
