<?php
// ==========================================================
// Plugins :: zeimoto :: Blocks :: Snippets :: Blocks :: Gallery
// ==========================================================
//
// Renders uploaded gallery images, captions, and lightbox links.
//
// ==========================================================

declare(strict_types=1);

use Kirby\Cms\Html;

/** @var \Kirby\Cms\Block $block */
$caption = $block->caption();
$crop    = $block->crop()->isTrue();
$images  = $block->images()->toFiles();
$ratio   = $block->ratio()->or("auto")->value();
$width   = $block->width()->or("base")->value();
?>

<?php if ($images->isNotEmpty()): ?>
  <div id="<?= esc($block->id()) ?>" class="mds-blocks mds-blocks-gallery" data-width="<?= esc($width) ?>">
    <div class="mds-blocks-box">
      <figure class="mds-blocks-figure"<?= Html::attr(["data-ratio" => $ratio, "data-crop" => $crop], null, " ") ?>>
        <ul class="mds-blocks-grid">
          <?php foreach ($images as $image): ?>
            <li class="mds-blocks-item">
              <a href="<?= esc($image->url()) ?>" class="mds-blocks-link mds-lightgallery-item" data-no-swup>
                <?php snippet("zeimoto-blocks/image-uploaded", [
                  "image" => $image,
                  "class" => "mds-blocks-media",
                  "crop" => $crop,
                  "ratio" => $ratio,
                ]); ?>
              </a>
            </li>
          <?php endforeach ?>
        </ul>
        <?php if ($caption->isNotEmpty()): ?>
          <figcaption class="mds-blocks-figcaption">
            <?= $caption ?>
          </figcaption>
        <?php endif ?>
      </figure>
    </div>
  </div>
<?php endif ?>
