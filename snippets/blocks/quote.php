<?php
// ==========================================================
// Plugins :: zeimoto :: Blocks :: Snippets :: Blocks :: Quote
// ==========================================================
//
// Renders quote text, attribution, and source metadata.
//
// ==========================================================

declare(strict_types=1);

use Kirby\Cms\Html;

/** @var \Kirby\Cms\Block $block */
$text        = $block->text();
$citation    = $block->citation();
$role        = $block->role();
$source      = $block->source();
$isExternal  = $block->isExternal()->toBool();
$sourceUrl   = $source->toUrl();
$width       = $block->width()->or("base")->value();
$hasCitation = $citation->isNotEmpty();
$hasRole     = $role->isNotEmpty();
?>

<?php if ($text->isNotEmpty()): ?>
  <div id="<?= esc($block->id()) ?>" class="mds-blocks mds-blocks-quote" data-width="<?= esc($width) ?>">
    <div class="mds-blocks-box">
      <figure class="mds-blocks-figure" itemscope itemtype="https://schema.org/Quotation">
        <blockquote class="mds-blocks-blockquote" itemprop="text" <?php if ($sourceUrl !== null): ?>cite="<?= esc($sourceUrl) ?>"<?php endif ?>><?= $text->kirbytextinline() ?></blockquote>
        <?php if ($hasCitation || $hasRole || $sourceUrl !== null): ?>
          <figcaption class="mds-blocks-figcaption">
            <?php if ($hasCitation): ?>
              <span class="mds-blocks-citation" itemprop="author" itemscope itemtype="https://schema.org/Person">— <span itemprop="name"><?= $citation->html() ?></span><?php if ($hasRole): ?><meta itemprop="jobTitle" content="<?= $role->html() ?>"><?php endif ?></span><?php if ($hasRole || $sourceUrl !== null): ?>, <?php endif ?>
            <?php endif ?>
            <?php if ($hasRole): ?>
              <span class="mds-blocks-role"><?= $role->html() ?></span><?php if ($sourceUrl !== null): ?>, <?php endif ?>
            <?php endif ?>
            <?php if ($sourceUrl !== null): ?>
              <?= Html::a($sourceUrl, html(t("zeimoto-blocks-quote-source")), [
                "class" => "mds-blocks-link",
                "itemprop" => "citation",
                "target" => $isExternal ? "_blank" : null,
                "rel" => $isExternal ? "noopener" : null,
              ]) ?>
            <?php endif ?>
          </figcaption>
        <?php endif ?>
      </figure>
    </div>
  </div>
<?php endif ?>
