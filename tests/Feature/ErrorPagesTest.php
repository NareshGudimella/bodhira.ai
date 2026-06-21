<?php

namespace Tests\Feature;

use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    public function test_unknown_page_returns_custom_404(): void
    {
        $r = $this->get('/this-page-does-not-exist');
        $r->assertNotFound();
        $r->assertSeeText("We couldn't find that page");
    }

    public function test_legal_pages_render(): void
    {
        $this->get('/terms')->assertOk()->assertSee('Terms of Service');
        $this->get('/privacy')->assertOk()->assertSee('Privacy Policy');
        $this->get('/refund')->assertOk()->assertSee('Refund');
    }

    public function test_security_headers_present_on_web(): void
    {
        $r = $this->get('/login');
        $r->assertHeader('X-Content-Type-Options', 'nosniff');
        $r->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $r->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $this->assertNotNull($r->headers->get('Content-Security-Policy'));
    }
}
