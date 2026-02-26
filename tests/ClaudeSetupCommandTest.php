<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

beforeEach(function (): void {
    File::delete(base_path('.claude.md'));
});

it('installs claude instructions file for api projects', function (): void {
    Artisan::call('hisoft:claude', ['--api' => true]);

    expect(base_path('.claude.md'))->toBeFile();

    $content = File::get(base_path('.claude.md'));
    expect($content)->toContain('Hisoft Laravel Conventions (API)');
    expect($content)->toContain('.ai/upstream/conventions.md');
    expect($content)->toContain('.ai/upstream/crud.md');
    expect($content)->toContain('.ai/upstream/resources.md');
    expect($content)->toContain('.ai/local/overrides.md');
});

it('installs claude instructions file for inertia projects', function (): void {
    Artisan::call('hisoft:claude', ['--inertia' => true]);

    expect(base_path('.claude.md'))->toBeFile();

    $content = File::get(base_path('.claude.md'));
    expect($content)->toContain('Hisoft Laravel Conventions (Inertia)');
    expect($content)->toContain('.ai/upstream/conventions.md');
    expect($content)->toContain('.ai/upstream/pages.md');
    expect($content)->toContain('.ai/upstream/forms.md');
    expect($content)->toContain('.ai/upstream/props.md');
    expect($content)->toContain('.ai/upstream/components.md');
    expect($content)->toContain('.ai/local/overrides.md');
});

it('prompts for project type when no option is provided for claude', function (): void {
    $this->artisan('hisoft:claude')
        ->expectsChoice('What type of project is this?', 'api', ['api' => 'API (PHP only)', 'inertia' => 'Inertia (PHP + Vue/React)'])
        ->assertSuccessful();

    expect(base_path('.claude.md'))->toBeFile();

    $content = File::get(base_path('.claude.md'));
    expect($content)->toContain('.ai/upstream/conventions.md');
});

it('fails when both api and inertia options are provided for claude', function (): void {
    $this->artisan('hisoft:claude', ['--api' => true, '--inertia' => true])
        ->assertFailed();
});

it('does not overwrite existing claude file without force flag', function (): void {
    // First install
    Artisan::call('hisoft:claude', ['--api' => true]);

    // Modify the file
    $targetPath = base_path('.claude.md');
    $customContent = "# Custom Instructions\n\nThis was modified.";
    File::put($targetPath, $customContent);

    // Run again without --force, simulating "no" response to confirmation
    $this->artisan('hisoft:claude', ['--api' => true])
        ->expectsConfirmation('File .claude.md already exists. Overwrite?', 'no')
        ->assertSuccessful();

    // File should remain unchanged
    expect(File::get($targetPath))->toBe($customContent);
});

it('overwrites existing claude file with force flag', function (): void {
    // First install
    Artisan::call('hisoft:claude', ['--api' => true]);

    // Modify the file
    $targetPath = base_path('.claude.md');
    $customContent = "# Custom Instructions\n\nThis was modified.";
    File::put($targetPath, $customContent);

    // Run again with --force
    Artisan::call('hisoft:claude', ['--api' => true, '--force' => true]);

    // File should be overwritten with original content
    $content = File::get($targetPath);
    expect($content)->toContain('Hisoft Laravel Conventions');
    expect($content)->not->toBe($customContent);
});
