<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Str;

class WatermarkService
{
    /**
     * Apply a dynamic diagonal watermark to an image (JPG/PNG) or PDF binary.
     */
    public function apply(string $binary, string $mimeType, string $watermarkText): string
    {
        if ($mimeType === 'application/pdf') {
            return $this->applyToPdf($binary, $watermarkText);
        }

        return $this->applyToImage($binary, $mimeType, $watermarkText);
    }

    private function applyToImage(string $binary, string $mimeType, string $watermarkText): string
    {
        $image = @imagecreatefromstring($binary);
        if (! $image) {
            return $binary;
        }

        $width = imagesx($image);
        $height = imagesy($image);

        imagealphablending($image, true);
        imagesavealpha($image, true);

        // Semi-transparent rose/crimson watermark for high visibility on IDs & light documents
        $textColor = imagecolorallocatealpha($image, 190, 18, 60, 72);
        $shadowColor = imagecolorallocatealpha($image, 255, 255, 255, 88);

        $ttfFont = $this->findTrueTypeFont();

        if ($ttfFont && function_exists('imagettftext')) {
            $fontSize = max(12, (int) round(min($width, $height) * 0.026));
            $stepY = max(110, (int) round($height / 4));
            $stepX = max(260, (int) round($width / 2));

            for ($y = -$height / 4; $y < $height * 1.25; $y += $stepY) {
                for ($x = -$width / 4; $x < $width * 1.1; $x += $stepX) {
                    imagettftext($image, $fontSize, 24, (int) $x + 1, (int) $y + 1, $shadowColor, $ttfFont, $watermarkText);
                    imagettftext($image, $fontSize, 24, (int) $x, (int) $y, $textColor, $ttfFont, $watermarkText);
                }
            }
        } else {
            // Built-in GD fallback when no TTF font is installed on host
            $font = 4;
            $stepY = max(60, (int) round($height / 5));
            for ($y = 20; $y < $height; $y += $stepY) {
                imagestring($image, $font, 20, $y, $watermarkText, $textColor);
            }
        }

        ob_start();
        if ($mimeType === 'image/png') {
            imagepng($image, null, 6);
        } else {
            imagejpeg($image, null, 90);
        }
        $output = ob_get_clean();
        imagedestroy($image);

        return is_string($output) && $output !== '' ? $output : $binary;
    }

    private function applyToPdf(string $binary, string $watermarkText): string
    {
        $scriptPath = base_path('scripts/watermark_pdf.py');
        if (! is_file($scriptPath)) {
            return $this->appendPdfWatermarkMetadata($binary, $watermarkText);
        }

        $tmpDir = storage_path('app/private/tmp');
        if (! is_dir($tmpDir)) {
            @mkdir($tmpDir, 0750, true);
        }

        $id = Str::uuid()->toString();
        $inFile = "{$tmpDir}/in_{$id}.pdf";
        $outFile = "{$tmpDir}/out_{$id}.pdf";

        try {
            file_put_contents($inFile, $binary);

            $result = Process::timeout(10)->run([
                'python3',
                $scriptPath,
                $inFile,
                $outFile,
                $watermarkText,
            ]);

            if ($result->successful() && is_file($outFile) && filesize($outFile) > 0) {
                $watermarked = file_get_contents($outFile);
                if (is_string($watermarked) && $watermarked !== '') {
                    return $watermarked;
                }
            }

            Log::warning('PDF watermark helper fallback triggered', [
                'error' => trim($result->errorOutput()),
            ]);

            return $this->appendPdfWatermarkMetadata($binary, $watermarkText);
        } finally {
            // Always purge temporary files immediately
            if (is_file($inFile)) {
                @unlink($inFile);
            }
            if (is_file($outFile)) {
                @unlink($outFile);
            }
        }
    }

    private function appendPdfWatermarkMetadata(string $binary, string $watermarkText): string
    {
        $sanitized = str_replace(["\r", "\n"], ' ', $watermarkText);
        return $binary . "\n% DataGw-Watermark: {$sanitized}\n";
    }

    private function findTrueTypeFont(): ?string
    {
        $candidates = [
            public_path('fonts/IBMPlexMono-Medium.ttf'),
            '/usr/share/fonts/truetype/dejavu/DejaVuSansMono.ttf',
            '/usr/share/fonts/truetype/liberation/LiberationMono-Regular.ttf',
            '/System/Library/Fonts/Supplemental/Courier New.ttf',
            '/System/Library/Fonts/SFNSMono.ttf',
        ];

        foreach ($candidates as $path) {
            if (is_file($path) && is_readable($path)) {
                return $path;
            }
        }

        return null;
    }
}
