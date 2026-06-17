<?php

declare(strict_types=1);

namespace AiContext;

class Generator
{
    
    private array $excludedDirs = [
        '.git',
        'vendor',
        'node_modules',
        'uploads',
        'assets'
    ];

    private array $allowedExtensions = ['php', 'sql', 'json', 'js'];

    private string $outputFileName = 'project_context.md';

   

    public function setExcludedDirs(array $dirs): self
    {
        $this->excludedDirs = $dirs;
        return $this;
    }

    public function addExcludedDir(string $dir): self
    {
        $this->excludedDirs[] = $dir;
        return $this;
    }

    public function setAllowedExtensions(array $extensions): self
    {
        $this->allowedExtensions = $extensions;
        return $this;
    }

    public function addAllowedExtension(string $extension): self
    {
        $this->allowedExtensions[] = $extension;
        return $this;
    }

    public function setOutputFileName(string $fileName): self
    {
        $this->outputFileName = $fileName;
        return $this;
    }

    // --- ANA MANTIK ---

    public function generate(string $targetDir): void
    {
        $markdownContent = "# PROJECT SOURCE CODE CONTEXT\n\n";
        $markdownContent .= "This document was automatically generated to provide context for AI models.\n\n";
        $markdownContent .= "---\n\n";

        $this->scanDirectory($targetDir, $targetDir, $markdownContent);

        $outputPath = $targetDir . DIRECTORY_SEPARATOR . $this->outputFileName;
        file_put_contents($outputPath, $markdownContent);
    }

    private function scanDirectory(string $baseDir, string $currentDir, string &$markdownContent): void
    {
        $items = scandir($currentDir);

        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }

            $absolutePath = $currentDir . DIRECTORY_SEPARATOR . $item;
            $relativePath = ltrim(str_replace($baseDir, '', $absolutePath), DIRECTORY_SEPARATOR);

            if (is_dir($absolutePath)) {
                // self:: yerine $this-> kullanıyoruz
                if (in_array($item, $this->excludedDirs, true)) {
                    continue;
                }
                $this->scanDirectory($baseDir, $absolutePath, $markdownContent);
            } else {
                $extension = pathinfo($absolutePath, PATHINFO_EXTENSION);
                // self:: yerine $this-> kullanıyoruz
                if (!in_array($extension, $this->allowedExtensions, true)) {
                    continue;
                }

                if ($item === $this->outputFileName) {
                    continue;
                }

                $content = file_get_contents($absolutePath);

                if ($extension === 'php') {
                    $content = $this->stripComments($content);
                }

                $markdownContent .= "## File Path: `{$relativePath}`\n\n";
                $markdownContent .= "```{$extension}\n";
                $markdownContent .= trim($content) . "\n";
                $markdownContent .= "```\n\n";
                $markdownContent .= "---\n\n";
            }
        }
    }

    private function stripComments(string $code): string
    {
        try {
            $tokens = token_get_all($code);
            $cleanCode = '';

            foreach ($tokens as $token) {
                if (is_array($token)) {
                    if ($token[0] === T_COMMENT || $token[0] === T_DOC_COMMENT) {
                        continue;
                    }
                    $cleanCode .= $token[1];
                } else {
                    $cleanCode .= $token;
                }
            }

            return (string) preg_replace("/(^[\r\n]*|[\r\n]+)[\s\t]*[\r\n]+/", "\n", $cleanCode);
        } catch (\Throwable $e) {
            return $code;
        }
    }
}