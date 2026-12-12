<?php
// ==========================================================
// Plugins :: zeimoto :: Blocks :: Snippets :: Image Render
// ==========================================================
//
// Selects uploaded-image rendering or external image markup.
//
// ==========================================================

declare(strict_types=1);

if ($image !== null) {
  snippet("zeimoto-blocks/image-uploaded", [
    "image" => $image,
    "class" => "mds-blocks-media",
    "alt" => $alt,
    "crop" => $crop,
    "ratio" => $ratio,
  ]);
} else {
  echo '<img ' . Kirby\Cms\Html::attr([
    "src" => $src,
    "alt" => $alt ?? "",
    "class" => "mds-blocks-media",
    "loading" => "lazy",
    "fetchpriority" => "auto",
    "data-external-image" => true,
  ]) . '>';
  echo '<div class="mds-blocks-fallback" hidden><p class="mds-blocks-message">' . html(t("zeimoto-blocks-image-unavailable")) . '</p></div>';
}
