<?php

namespace App\Services;

use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class QrCodeService
{
    /**
     * Generate an inline SVG string for the given token.
     */
    public static function generateSvg(string $content, int $size = 260, int $margin = 2): string
    {
        try {
            $renderer = new ImageRenderer(
                new RendererStyle($size, $margin),
                new SvgImageBackEnd()
            );
            $writer = new Writer($renderer);
            return $writer->writeString($content);
        } catch (\Throwable $e) {
            // Fallback lightweight SVG placeholder if any exception occurs
            $safeContent = htmlspecialchars($content);
            return <<<SVG
            <svg xmlns="http://www.w3.org/2000/svg" width="{$size}" height="{$size}" viewBox="0 0 {$size} {$size}">
                <rect width="100%" height="100%" fill="#f8fafc" stroke="#cbd5e1" stroke-width="2"/>
                <text x="50%" y="45%" text-anchor="middle" font-family="sans-serif" font-size="14" fill="#0f172a" font-weight="bold">QR TOKEN</text>
                <text x="50%" y="60%" text-anchor="middle" font-family="monospace" font-size="11" fill="#475569">{$safeContent}</text>
            </svg>
            SVG;
        }
    }
}
