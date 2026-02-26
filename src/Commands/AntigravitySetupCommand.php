<?php

namespace Hisoft\Conventions\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

/**
 * Command to install Antigravity instructions.
 *
 * Copies the instructions file from the package to the project root,
 * allowing Google Deepmind Antigravity to automatically load the project conventions.
 *
 * @package Hisoft\Conventions\Commands
 */
class AntigravitySetupCommand extends Command
{
    /**
     * @var string
     */
    protected $signature = 'hisoft:antigravity 
                            {--api : Install instructions for API projects (PHP only)}
                            {--inertia : Install instructions for Inertia projects (PHP + Vue/React)}
                            {--force : Overwrite existing file without confirmation}';

    /**
     * @var string
     */
    protected $description = 'Install Antigravity instructions for Hisoft conventions';

    /**
     * Execute the command.
     */
    public function handle(): int
    {
        $type = $this->resolveType();

        if ($type === null) {
            return self::FAILURE;
        }

        $source = __DIR__ . "/../../resources/antigravity/hisoft-{$type}.md";
        $target = base_path('.antigravity.md');

        if (! File::exists($source)) {
            $this->error('Instructions file not found in package.');

            return self::FAILURE;
        }

        if (File::exists($target) && ! $this->option('force')) {
            if (! $this->confirm('File .antigravity.md already exists. Overwrite?')) {
                $this->info('Operation cancelled.');

                return self::SUCCESS;
            }
        }

        File::ensureDirectoryExists(dirname($target));
        File::copy($source, $target);

        $this->info("✓ Antigravity instructions ({$type}) installed at .antigravity.md");

        return self::SUCCESS;
    }

    /**
     * Resolve the project type from options or prompt.
     */
    private function resolveType(): ?string
    {
        if ($this->option('api') && $this->option('inertia')) {
            $this->error('Cannot use both --api and --inertia options.');

            return null;
        }

        if ($this->option('api')) {
            return 'api';
        }

        if ($this->option('inertia')) {
            return 'inertia';
        }

        $choice = $this->choice(
            'What type of project is this?',
            ['api' => 'API (PHP only)', 'inertia' => 'Inertia (PHP + Vue/React)'],
            'api'
        );

        return $choice;
    }
}
