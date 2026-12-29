<?php

namespace Tests\Feature;

use Tests\TestCase;

class SecurityTest extends TestCase
{
    public function test_public_pages_send_security_headers(): void
    {
        $response = $this->get('/mentions-legales');

        $response->assertOk();
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        $this->assertFalse($response->headers->has('X-Powered-By'));
    }

    public function test_login_page_sends_security_headers(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
    }

    public function test_hsts_header_is_sent_only_over_https_in_production(): void
    {
        $this->app['env'] = 'production';

        $plain = $this->get('http://localhost/login');
        $this->assertFalse($plain->headers->has('Strict-Transport-Security'));

        $secure = $this->get('https://localhost/login');
        $this->assertSame('max-age=31536000', $secure->headers->get('Strict-Transport-Security'));

        $this->app['env'] = 'testing';
    }
}
