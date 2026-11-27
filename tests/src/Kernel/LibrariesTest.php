<?php

declare(strict_types=1);

namespace Drupal\Tests\native_material\Kernel;

use Drupal\KernelTests\KernelTestBase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests the libraries and font files shipped by the module.
 */
#[Group('native_material')]
#[RunTestsInSeparateProcesses]
class LibrariesTest extends KernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['system', 'native_material'];

  /**
   * Each library CSS file exists and only references existing fonts.
   */
  #[DataProvider('libraryProvider')]
  public function testLibraryFiles(string $library, int $fonts): void {
    $definition = $this->container->get('library.discovery')
      ->getLibraryByName('native_material', $library);
    $this->assertNotEmpty($definition['css']);

    $found = 0;
    foreach ($definition['css'] as $css) {
      $path = $this->root . '/' . ltrim($css['data'], '/');
      $this->assertFileExists($path);
      preg_match_all("/url\('([^']+)'\)/", file_get_contents($path), $matches);
      foreach ($matches[1] as $url) {
        $this->assertFileExists(dirname($path) . '/' . $url);
        $found++;
      }
    }
    $this->assertSame($fonts, $found);
  }

  /**
   * Library names and the number of fonts each one declares.
   */
  public static function libraryProvider(): array {
    return [
      'symbols' => ['symbols', 1],
      'icons' => ['icons', 5],
    ];
  }

  /**
   * The aggregate library depends on the other two.
   */
  public function testAllLibrary(): void {
    $definition = $this->container->get('library.discovery')
      ->getLibraryByName('native_material', 'all');
    $this->assertSame(
      ['native_material/symbols', 'native_material/icons'],
      $definition['dependencies'],
    );
  }

}
