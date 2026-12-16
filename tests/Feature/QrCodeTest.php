<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QrCodeTest extends TestCase
{
    use RefreshDatabase;

    public function test_qr_code_page_shows_the_menu_url_and_png_image(): void
    {
        $this->get(route('admin.qrcode.index'))
            ->assertOk()
            ->assertSee('Unduh QR Code (PNG)')
            ->assertSee(route('menu.index'))
            ->assertSee('data:image/png;base64,', false);
    }

    public function test_qr_code_can_be_downloaded_as_png(): void
    {
        $response = $this->get(route('admin.qrcode.download'));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'image/png');

        $this->assertStringContainsString(
            'filename="qrmenu-qr-code.png"',
            $response->headers->get('Content-Disposition')
        );

        $content = $response->getContent();

        // A real PNG file starts with this signature.
        $this->assertSame("\x89PNG\r\n\x1a\n", substr($content, 0, 8));
        $this->assertGreaterThan(1000, strlen($content));
    }
}
