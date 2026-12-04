<?php
use PHPUnit\Framework\TestCase;

class FileTypeTest extends TestCase
{
    // digunakan untuk test per file yang dibuat
    private $projectFiles = [
        'index.php',
        'galery.php',
        'about.php',
    ];

    public function test_files_exist()
    {
        foreach ($this->projectFiles as $file) {
            $this->assertFileExists($file, "File $file tidak ditemukan!");
        }
    }

    public function test_php_files_contain_php_code() //valid extension dan syntax php
    {
        foreach ($this->projectFiles as $file) {
            if (pathinfo($file, PATHINFO_EXTENSION) === 'php') {
                $content = file_get_contents($file);
                $this->assertStringContainsString('<?php', $content, "File $file tidak mengandung kode PHP!");
            }
        }
    }

    public function test_html_files_contain_html_tags() //valid syntax html
    {
        foreach ($this->projectFiles as $file) {
            if (pathinfo($file, PATHINFO_EXTENSION) === 'php') {
                $content = file_get_contents($file);

                $this->assertMatchesRegularExpression(
                    '/<html|<head|<body|<div|<p|<span/i',
                    $content,
                    "File $file bukan HTML yang valid!"
                );
            }
        }
    }

}
