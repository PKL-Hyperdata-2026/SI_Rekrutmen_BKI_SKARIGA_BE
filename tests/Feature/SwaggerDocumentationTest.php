<?php

declare(strict_types=1);

test('swagger ui and docs endpoints are accessible when enabled', function (): void {
    config()->set('l5-swagger.enabled', true);

    $this->artisan('l5-swagger:generate')->assertSuccessful();

    $this->get('/api/documentation')
        ->assertOk()
        ->assertSee('https://cdn.jsdelivr.net/npm/@scalar/api-reference', false)
        ->assertSee('id="api-reference"', false)
        ->assertSee('data-url="', false);
    $this->get('/docs')
        ->assertOk()
        ->assertJsonPath('openapi', '3.0.0')
        ->assertJsonPath('components.securitySchemes.sanctum.type', 'http');
});

test('swagger ui and docs endpoints return 404 when disabled', function (): void {
    config()->set('l5-swagger.enabled', false);

    $this->get('/api/documentation')->assertNotFound();
    $this->get('/docs')->assertNotFound();
});

test('generated openapi spec documents core api paths', function (): void {
    $this->artisan('l5-swagger:generate')->assertSuccessful();

    $specPath = storage_path('api-docs/api-docs.json');
    expect(file_exists($specPath))->toBeTrue();

    $spec = json_decode((string) file_get_contents($specPath), true, 512, JSON_THROW_ON_ERROR);

    expect($spec['paths'])->toHaveKeys([
        '/api/login',
        '/api/me',
        '/api/notification',
        '/api/admin/dashboard',
        '/api/admin/users',
        '/api/hrd/dashboard',
        '/api/job-vacancies',
        '/api/alumni/tracer-study',
    ]);
});
