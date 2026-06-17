# AI Context Generator

A clean, minimalist CLI tool designed for vanilla PHP developers to package their codebases into single, comment-free Markdown context files optimized for Large Language Models (LLMs) like GPT-4o, Claude, Gemini, and Cursor.

It smart-scans your project directory, strips cluttering PHP comments/docblocks to save LLM token context, and outputs a neatly structured markdown report of your codebase.

## Features

- **Token Optimization:** Automatically strips PHP comments (`//`, `#`) and DocBlocks (`/** ... */`) to keep token usage low.
- **Fluent & Dynamic Configuration:** Easily customize excluded directories, allowed extensions, and output filenames at runtime without editing the core package.
- **Clean Markdown Output:** Generates formatted markdown using clear code fences (` ```php `) and path hierarchies that LLMs instantly understand.

## Installation

You can install this package via Composer locally as a development dependency:

```bash
composer require --dev bidibidi/ai-context-generator
```

## Basic Usage (PHP)

By default, the package looks for standard web development files (php, sql, json, js) and skips noisy folders like vendor, node_modules, and .git.

Create a simple script (e.g., generate-context.php) in your project root:

### -PHP

```php
<?php

require_once __DIR__ . '/vendor/autoload.php';

use AiContext\Generator;

// Initialize the generator
$generator = new Generator();

// Automatically scans the directory and generates 'project_context.md'
$generator->generate(__DIR__);
```

Run the script from your terminal or visit url:
```
php generate-context.php
```

### Overriding Defaults Completely:
```
<?php

use AiContext\Generator;

$generator = (new Generator())
    ->setExcludedDirs(['.git', 'vendor', 'storage', 'tests']) // Fresh array of exclusions
    ->setAllowedExtensions(['php', 'twig', 'yaml'])          // Only parse these extensions
    ->setOutputFileName('llm_prompt_context.md');             // Custom output file name

$generator->generate('/path/to/your/project');
```


### -CLI
```
ai-context  (vendor/bin/ai-context)
```

### Custom Output & Target Directory:
```
ai-context --out="claude_context.md" --dir="/my-project"
```

### Custom Exclusions & Extensions:
```
ai-context --exclude="vendor,.git,tests,storage" --ext="php,json,yaml"
```

### Custom All:
```
ai-context --out="ai_context.md" --exclude="vendor,node_modules" --ext="php,js" --dir="/my-project"
```