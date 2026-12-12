<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode as QrCodeImage;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;

class QrCodeController extends Controller
{
    public function index(): View
    {
        $menuUrl = route('menu.index');

        return view('admin.qrcode.index', [
            'menuUrl' => $menuUrl,
            'qrCode' => base64_encode($this->renderPng($menuUrl, 400)),
        ]);
    }

    public function download(): Response
    {
        $png = $this->renderPng(route('menu.index'), 1000);

        return response($png, 200, [
            'Content-Type' => 'image/png',
            'Content-Disposition' => 'attachment; filename="qrmenu-qr-code.png"',
            'Content-Length' => (string) strlen($png),
        ]);
    }

    /**
     * Build a PNG QR code that points to the public menu page.
     */
    private function renderPng(string $url, int $size): string
    {
        $qrCode = new QrCodeImage(
            data: $url,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: $size,
            margin: 20,
            roundBlockSizeMode: RoundBlockSizeMode::Margin,
        );

        return (new PngWriter())->write($qrCode)->getString();
    }
}
