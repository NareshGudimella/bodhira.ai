<?php

namespace App\Services;

use Throwable;

/**
 * Extract a dominant-colour palette from an image using GD, then derive a
 * full theme (primary / brand / accent + light + dark shades) from it.
 *
 * Pure-PHP, no extra Composer packages required. Works on PNG / JPG / GIF / WebP.
 */
class ColorExtractor
{
    /** Sampling resolution. 80×80 = 6400 pixels — fast and stable. */
    protected const SAMPLE = 80;

    /** Bucket each channel to this many levels (5 = 32 levels per channel). */
    protected const BITS = 5;

    /**
     * Returns top-N dominant colours as hex codes (`#RRGGBB`), most frequent first.
     * Filters out near-white, near-black, and the transparent background.
     */
    public function dominantColours(string $imagePath, int $top = 5): array
    {
        $img = $this->load($imagePath);
        if (! $img) {
            return [];
        }

        $resized = imagescale($img, self::SAMPLE, self::SAMPLE);
        imagedestroy($img);
        if (! $resized) {
            return [];
        }

        $counts = [];
        for ($y = 0; $y < self::SAMPLE; $y++) {
            for ($x = 0; $x < self::SAMPLE; $x++) {
                $rgba = imagecolorat($resized, $x, $y);
                $a = ($rgba >> 24) & 0x7F;
                if ($a > 80) {
                    continue; // skip mostly-transparent pixels (logo background)
                }
                $r = ($rgba >> 16) & 0xFF;
                $g = ($rgba >> 8) & 0xFF;
                $b = $rgba & 0xFF;

                if ($this->isNearGreyscale($r, $g, $b)) {
                    continue;
                }

                $key = $this->quantize($r, $g, $b);
                if (! isset($counts[$key])) {
                    $counts[$key] = [0, 0, 0, 0]; // r, g, b, count (running average)
                }
                $counts[$key][0] += $r;
                $counts[$key][1] += $g;
                $counts[$key][2] += $b;
                $counts[$key][3]++;
            }
        }
        imagedestroy($resized);

        if (empty($counts)) {
            return [];
        }

        // Average each bucket back into a true RGB
        uasort($counts, fn ($a, $b) => $b[3] <=> $a[3]);

        $hexes = [];
        foreach (array_slice($counts, 0, $top * 3, true) as $bucket) {
            [$r, $g, $b, $n] = $bucket;
            $hex = sprintf('#%02X%02X%02X',
                (int) round($r / $n),
                (int) round($g / $n),
                (int) round($b / $n)
            );
            // De-dup near-identical buckets
            if (! $this->tooSimilarToAny($hex, $hexes)) {
                $hexes[] = $hex;
                if (count($hexes) >= $top) {
                    break;
                }
            }
        }
        return $hexes;
    }

    /**
     * Build a complete theme map from extracted dominant colours.
     * Returns CSS variables that the existing `app-web/styles.css` already uses.
     */
    public function deriveTheme(array $dominant): array
    {
        $defaults = [
            'primary'       => '#C49560',
            'primary_dark'  => '#A87840',
            'primary_light' => '#FDF4E8',
            'brand'         => '#2A0E13',
            'brand_mid'     => '#3D1520',
            'brand_lift'    => '#52202E',
            'accent'        => '#06B6D4',
        ];

        if (empty($dominant)) {
            return $defaults;
        }

        // Score = saturation × (1 − |luma−115|/115). Rewards vivid mid-tones,
        // penalises very dark or very bright colours when picking a primary.
        $score = function (string $hex) {
            $sat = $this->saturation($hex);
            $luma = $this->luma($hex);
            $brightnessFit = 1 - min(1, abs($luma - 115) / 115);
            return $sat * (0.4 + 0.6 * $brightnessFit);
        };

        $sorted = $dominant;
        usort($sorted, fn ($a, $b) => $score($b) <=> $score($a));

        $primary = $sorted[0];

        // If the best candidate is still too dark for a primary CTA colour,
        // lift it brightness-wise but keep the hue.
        if ($this->luma($primary) < 80) {
            $primary = $this->liftBrightness($primary, 110);
        }
        // Or too bright — push down.
        if ($this->luma($primary) > 200) {
            $primary = $this->shade($primary, -25);
        }

        // Brand: darkest distinct non-grey colour, or darken primary.
        $darkest = collect($dominant)->sortBy(fn ($h) => $this->luma($h))->first();
        $brand = $darkest && $this->distance($darkest, $primary) > 50
            ? $darkest
            : $this->shade($primary, -70);

        // Accent: second-best scored colour that's distinct from primary, fallback to a tint.
        $accent = null;
        foreach (array_slice($sorted, 1) as $cand) {
            if ($this->distance($cand, $primary) > 60) {
                $accent = $cand;
                break;
            }
        }
        $accent ??= $this->shade($primary, +40);

        return [
            'primary'       => $primary,
            'primary_dark'  => $this->shade($primary, -25),
            'primary_light' => $this->shade($primary, +75),
            'brand'         => $brand,
            'brand_mid'     => $this->shade($brand, +15),
            'brand_lift'    => $this->shade($brand, +30),
            'accent'        => $accent,
        ];
    }

    /** Lift a colour to a target luma while preserving the hue ratio. */
    protected function liftBrightness(string $hex, int $targetLuma): string
    {
        $current = $this->luma($hex);
        if ($current >= $targetLuma) {
            return $hex;
        }
        [$r, $g, $b] = $this->hexToRgb($hex);
        // Avoid divide-by-zero on near-black
        if ($current < 5) {
            return $this->shade($hex, +60);
        }
        $factor = $targetLuma / max($current, 1);
        $r = min(255, (int) round($r * $factor));
        $g = min(255, (int) round($g * $factor));
        $b = min(255, (int) round($b * $factor));
        return sprintf('#%02X%02X%02X', $r, $g, $b);
    }

    /** Convenience: extract + derive in one call. */
    public function themeFromImage(string $path): array
    {
        return $this->deriveTheme($this->dominantColours($path, 5));
    }

    /* ===================== internal helpers ===================== */

    protected function load(string $path)
    {
        try {
            $bytes = @file_get_contents($path);
            if (! $bytes) {
                return null;
            }
            $img = @imagecreatefromstring($bytes);
            if (! $img) {
                return null;
            }
            // Promote palette to truecolour so colour math is reliable
            if (! imageistruecolor($img)) {
                $w = imagesx($img);
                $h = imagesy($img);
                $tc = imagecreatetruecolor($w, $h);
                imagealphablending($tc, false);
                imagesavealpha($tc, true);
                imagecopy($tc, $img, 0, 0, 0, 0, $w, $h);
                imagedestroy($img);
                $img = $tc;
            }
            return $img;
        } catch (Throwable) {
            return null;
        }
    }

    protected function quantize(int $r, int $g, int $b): string
    {
        $shift = 8 - self::BITS;
        return sprintf('%d-%d-%d', $r >> $shift, $g >> $shift, $b >> $shift);
    }

    protected function isNearGreyscale(int $r, int $g, int $b): bool
    {
        $max = max($r, $g, $b);
        $min = min($r, $g, $b);
        if ($max < 30 || $min > 235) {
            // near-black / near-white (background or border)
            return true;
        }
        return ($max - $min) < 18; // very low chroma → grey
    }

    protected function tooSimilarToAny(string $hex, array $existing): bool
    {
        foreach ($existing as $other) {
            if ($this->distance($hex, $other) < 36) {
                return true;
            }
        }
        return false;
    }

    protected function distance(string $a, string $b): float
    {
        [$r1, $g1, $b1] = $this->hexToRgb($a);
        [$r2, $g2, $b2] = $this->hexToRgb($b);
        return sqrt(($r1 - $r2) ** 2 + ($g1 - $g2) ** 2 + ($b1 - $b2) ** 2);
    }

    protected function luma(string $hex): float
    {
        [$r, $g, $b] = $this->hexToRgb($hex);
        return 0.299 * $r + 0.587 * $g + 0.114 * $b;
    }

    protected function saturation(string $hex): float
    {
        [$r, $g, $b] = $this->hexToRgb($hex);
        $max = max($r, $g, $b);
        $min = min($r, $g, $b);
        return $max === 0 ? 0 : ($max - $min) / $max;
    }

    /** Mix the colour with white (+) or black (-). $pct is -100..+100. */
    public function shade(string $hex, int $pct): string
    {
        [$r, $g, $b] = $this->hexToRgb($hex);
        $pct = max(-100, min(100, $pct));
        if ($pct >= 0) {
            // toward white
            $f = $pct / 100;
            $r = (int) round($r + (255 - $r) * $f);
            $g = (int) round($g + (255 - $g) * $f);
            $b = (int) round($b + (255 - $b) * $f);
        } else {
            // toward black
            $f = 1 + ($pct / 100);
            $r = (int) round($r * $f);
            $g = (int) round($g * $f);
            $b = (int) round($b * $f);
        }
        return sprintf('#%02X%02X%02X', $r, $g, $b);
    }

    protected function hexToRgb(string $hex): array
    {
        $hex = ltrim($hex, '#');
        return [
            hexdec(substr($hex, 0, 2)),
            hexdec(substr($hex, 2, 2)),
            hexdec(substr($hex, 4, 2)),
        ];
    }
}
