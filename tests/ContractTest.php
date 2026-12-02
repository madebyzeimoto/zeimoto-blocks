<?php
// ==========================================================
// Tests :: Blocks Contracts
// ==========================================================
//
// Exercises the plugin public behavior with disposable Kirby fixtures.
//
// ==========================================================

declare(strict_types=1);

namespace Zeimoto\Blocks\Tests;

use Kirby\Cms\Block;
use Kirby\Cms\Blueprint;
use Kirby\Data\Json;
use Kirby\Data\Yaml;
use Kirby\Form\Field;
use Kirby\Toolkit\I18n;
use PHPUnit\Framework\Attributes\DataProvider;

final class ContractTest extends PluginTestCase
{
  public function testWidthVocabularyMatchesTheMdsScale(): void
  {
    $this->app();
    $field = Blueprint::extend("fields/zeimoto-blocks/width");
    self::assertSame(
      ["narrowest", "narrower", "narrow", "base", "wide", "wider", "widest"],
      array_keys($field["options"]),
    );
    self::assertSame("narrow", $field["default"]);

    $block = new Block(["type" => "code", "content" => ["code" => "test", "width" => "widest"]]);
    self::assertStringContainsString('data-width="widest"', snippet("blocks/code", ["block" => $block], true));

    $block = new Block(["type" => "code", "content" => ["code" => "test"]]);
    self::assertStringContainsString('data-width="narrow"', snippet("blocks/code", ["block" => $block], true));
  }

  public function testListToolbarSurvivesFieldsetSerialization(): void
  {
    $app = $this->app();
    $fieldset = new \Kirby\Cms\Fieldset([
      "type" => "list",
      "fields" => ["text" => [
        "type" => "zeimoto-blocks-list",
        "marks" => ["bold", "italic", "link"],
        "nodes" => ["bulletList", "orderedList"],
        "toolbar" => ["inline" => false],
      ]],
    ]);
    $field = $fieldset->fields()["text"];
    self::assertSame(["inline" => false], $field["toolbar"]);
    self::assertSame(["bold", "italic", "link"], $field["marks"]);
    self::assertSame(["bulletList", "orderedList"], $field["nodes"]);
    $class = Field::resolve("zeimoto-blocks-list");
    $default = new $class(name: "text", model: $app->site());
    self::assertNull($default->toolbar());
  }

  public function testRichTextBlockBlueprintsDefaultToMatchingFixedToolbars(): void
  {
    $this->app();
    foreach (["heading", "text", "list", "quote", "lead", "image", "gallery", "video"] as $type) {
      $fieldset = new \Kirby\Cms\Fieldset([
        ...\Kirby\Cms\Blueprint::extend("blocks/" . $type),
        "type" => $type,
      ]);
      $field = $fieldset->fields()[in_array($type, ["image", "gallery", "video"], true) ? "caption" : "text"];
      self::assertSame(["inline" => false], $field["toolbar"], $type);
      self::assertSame(["bold", "italic", "strike", "|", "link", "|", "clear"], $field["marks"], $type);
    }
  }

  public function testCodeEscapesTextAndPreservesWhitespace(): void
  {
    $this->app();
    $block = new Block(["type" => "code", "content" => ["code" => "  <script>bad()</script>\n", "language" => "html", "width" => "narrow"]]);
    $html = snippet("blocks/code", ["block" => $block], true);
    self::assertStringContainsString("  &lt;script&gt;bad()&lt;/script&gt;\n", $html);
    self::assertStringContainsString("data-width=\"narrow\"", $html);
    self::assertStringNotContainsString("<script>", $html);
  }

  public static function headings(): array
  {
    return [["h3", "h3"], ["script", "h2"], ["h1", "h2"]];
  }

  #[DataProvider("headings")]
  public function testHeadingLevelVocabulary(string $stored, string $expected): void
  {
    $this->app();
    $html = snippet("blocks/heading", ["block" => new Block(["type" => "heading", "content" => ["text" => "Title", "level" => $stored]])], true);
    self::assertStringContainsString("<" . $expected . " ", $html);
  }

  public function testLeadRendersTextAndPageCta(): void
  {
    $this->app([], ["children" => [["slug" => "about", "num" => 1, "content" => ["title" => "About"]]]]);
    $html = snippet("blocks/lead", ["block" => new Block(["type" => "lead", "content" => ["text" => "Hello <strong>world</strong>", "cta" => "- about", "ctaLabel" => "Learn & more"]])], true);
    self::assertStringContainsString('class="mds-blocks-lead" data-width="narrow"', $html);
    self::assertStringContainsString('class="mds-blocks-lead-text mds-lead">Hello <strong>world</strong></p>', $html);
    self::assertStringContainsString('href="http://localhost/about"', $html);
    self::assertStringContainsString(">Learn &amp; more</a>", $html);

    $html = snippet("blocks/lead", ["block" => new Block(["type" => "lead", "content" => ["cta" => "- about", "width" => "base"]])], true);
    self::assertStringContainsString('class="mds-blocks-lead" data-width="base"', $html);
    self::assertStringContainsString(">Read more</a>", $html);
    self::assertStringNotContainsString("mds-blocks-lead-text", $html);

    $html = snippet("blocks/lead", ["block" => new Block(["type" => "lead", "content" => ["text" => "Only text"]])], true);
    self::assertStringNotContainsString("mds-blocks-lead-button", $html);
  }

  public function testFrontendTextUsesNamespacedPluginTranslations(): void
  {
    $this->app();
    self::assertSame("Read more", t("zeimoto-blocks-lead-cta"));
    self::assertSame("Source", t("zeimoto-blocks-quote-source"));
    self::assertSame("This image is currently unavailable.", t("zeimoto-blocks-image-unavailable"));

    $html = snippet("blocks/quote", ["block" => new Block(["type" => "quote", "content" => ["text" => "Quoted", "source" => "https://example.com"]])], true);
    self::assertStringContainsString('class="mds-blocks-quote-source"', $html);
    self::assertStringContainsString(">Source</a>", $html);
  }

  public function testPanelTextUsesNamespacedPluginTranslations(): void
  {
    $this->app();
    self::assertSame("Lead", t("zeimoto-blocks.blocks.lead.name"));
    self::assertSame("Auto", t("zeimoto-blocks.fields.ratio-placeholder"));
    self::assertSame(["*" => "zeimoto-blocks.blocks.lead.name"], Blueprint::extend("blocks/lead")["name"]);
    self::assertSame(["*" => "zeimoto-blocks.fields.ratio-placeholder"], Blueprint::extend("fields/zeimoto-blocks/ratio")["placeholder"]);
    self::assertSame("Width", t("zeimoto-blocks.fields.width.label"));
    self::assertSame("Narrowest", t("zeimoto-blocks.fields.width.options.narrowest"));
    self::assertSame(["*" => "zeimoto-blocks.fields.width.options.narrowest"], Blueprint::extend("fields/zeimoto-blocks/width")["options"]["narrowest"]);
  }

  public function testBlueprintTranslationKeysExist(): void
  {
    $translations = (require dirname(__DIR__) . "/languages/flatten-blueprint-translations.php")(
      require dirname(__DIR__) . "/languages/blueprints/en.php",
    );
    $keys = [];
    foreach ([...glob(dirname(__DIR__) . "/blueprints/blocks/*.yml"), ...glob(dirname(__DIR__) . "/blueprints/fields/*.yml")] as $file) {
      $blueprint = Yaml::read($file);
      array_walk_recursive($blueprint, function (mixed $value, string|int $key) use (&$keys): void {
        if ($key === "*") {
          $keys[] = $value;
        }
      });
    }

    self::assertNotEmpty($keys);
    self::assertSame([], array_values(array_diff($keys, array_keys($translations))));
  }

  public function testBlueprintTextUsesTranslationKeys(): void
  {
    $app = $this->app();
    $core = Json::read($app->root("i18n:translations") . "/en.json");
    // Heading levels and the example URL read the same in every language.
    $literals = ["H2", "H3", "H4", "H5", "H6", "https://example.com"];
    $properties = ["label", "title", "name", "help", "placeholder", "empty", "text"];
    // Children of these keys are names chosen by the blueprint, not properties.
    $names = ["fields", "tabs", "columns", "sections", "fieldsets", "options"];
    $problems = [];
    $check = function (string $file, string $key, mixed $value, bool $toggle = false) use (&$check, &$problems, $literals, $core): void {
      // A toggle's text is a list of two values, each translated separately.
      if ($key === "text" && is_array($value) && array_is_list($value)) {
        foreach ($value as $item) {
          $check($file, $key, $item, true);
        }
        return;
      }
      $text = is_array($value) && array_keys($value) === ["*"] ? $value["*"] : $value;
      // Kirby's words for a state can read wrongly beside the plugin's, such as
      // German "Gesperrt" for disabled, so the plugin owns both toggle words.
      if ($toggle && is_string($text) && array_key_exists($text, $core)) {
        $problems[] = $file . ": " . $key . " " . json_encode($value) . " is a Kirby core key";
        return;
      }
      if (!is_string($text) || (I18n::translate($text, null, "en") === null && !in_array($text, $literals, true))) {
        $problems[] = $file . ": " . $key . " " . json_encode($value);
      }
    };
    $walk = function (array $data, string $file, bool $named = false) use (&$walk, $check, $properties, $names): void {
      foreach ($data as $key => $value) {
        if (!$named && in_array($key, $properties, true) && $value !== false) {
          $check($file, $key, $value);
          continue;
        }
        if (is_array($value)) {
          $walk($value, $file, !$named && in_array($key, $names, true));
        }
      }
    };
    foreach ([...glob(dirname(__DIR__) . "/blueprints/blocks/*.yml"), ...glob(dirname(__DIR__) . "/blueprints/fields/*.yml")] as $file) {
      $walk(Yaml::read($file), basename(dirname($file)) . "/" . basename($file));
    }

    self::assertSame([], $problems);
  }

  public function testEmptyImageAndTextRemainQuiet(): void
  {
    $this->app();
    foreach (["text", "lead", "image", "gallery"] as $type) {
      self::assertSame("", trim(snippet("blocks/" . $type, ["block" => new Block(["type" => $type])], true)));
    }
  }
}
