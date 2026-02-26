<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

beforeEach(function (): void {
    File::delete(base_path('.antigravity.md'));
});

it('installs antigravity instructions file for api projects', function (): void {
    Artisan::call('hisoft:antigravity', ['--api' => true]);

    expect(base_path('.antigravity.md'))->toBeFile();

    $content = File::get(base_path('.antigravity.md'));
    expect($content)->toContain('Hisoft Laravel Conventions (API)');
    expect($content)->toContain('.ai/upstream/conventions.md');
    expect($content)->toContain('.ai/upstream/crud.md');
    expect($content)->toContain('.ai/upstream/resources.md');
    expect($content)->toContain('.ai/local/overrides.md');
});

it('installs antigravity instructions file for inertia projects', function (): void {
    Artisan::call('hisoft:antigravity', ['--inertia' => true]);

    expect(base_path('.antigravity.md'))->toBeFile();

    $content = File::get(base_path('.antigravity.md'));
    expect($content)->toContain('Hisoft Laravel Conventions (Inertia)');
    expect($content)->toContain('.ai/upstream/conventions.md');
    expect($content)->toContain('.ai/upstream/pages.md');
    expect($content)->toContain('.ai/upstream/forms.md');
    expect($content)->toContain('.ai/upstream/props.md');
    expect($content)->toContain('.ai/upstream/components.md');
    expect($content)->toContain('.ai/local/overrides.md');
});

it('prompts for project type when no option is provided for antigravity', function (): void {
    $this->artisan('hisoft:antigravity')
        ->expectsChoice('What type of project is this?', 'api', ['api' => 'API (PHP only)', 'inertia' => 'Inertia (PHP + Vue/React)'])
        ->assertSuccessful();

    expect(base_path('.antigravity.md'))->toBeFile();

    $content = File::get(base_path('.antigravity.md'));
    expect($content)->toContain('.ai/upstream/conventions.md');
});

it('fails when both api and inertia options are provided for antigravity', function (): void {
    $this->artisan('hisoft:antigravity', ['--api' => true, '--inertia' => true])
        ->assertFailed();
});

it('does not overwrite existing antigravity file without force flag', function (): void {
    // First install
    Artisan::call('hisoft:antigravity', ['--api' => true]);

    // Modify the file
    $targetPath = base_path('.antigravity.md');
    $customContent = "# Custom Instructions\n\nThis was modified.";
    File::put($targetPath, $customContent);

    // Run again without --force, simulating "no" response to confirmation
    $this->artisan('hisoft:antigravity', ['--api' => true])
        ->expectsConfirmation('File .antigravity.md already exists. Overwrite?', 'no')
        ->assertSuccessful();

    // File should remain unchanged
    expect(File::get($targetPath))->toBe($customContent);
});

it('overwrites existing antigravity file with force flag', function (): void {
    // First install
    Artisan::call('hisoft:antigravity', ['--api' => true]);

    // Modify the file
    $targetPath = base_path('.antigravity.md');
    $customContent = "# Custom Instructions\n\nThis was modified.";
    File::put($targetPath, $customContent);

    // Run again with --force
    Artisan::call('hisoft:antigravity', ['--api' => true, '--force' => true]);

    // File should be overwritten with original content
    $content = File::get($targetPath);
    expect($content)->toContain('Hisoft Laravel Conventions');
    expect($content)->not->toBe($customContent);
});
