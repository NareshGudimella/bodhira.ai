<?php

namespace App\Support;

use RuntimeException;

/**
 * Minimal pure-PHP MP4 "faststart" remuxer.
 *
 * Rewrites an MP4 file so the `moov` atom (containing metadata + the codec
 * sample tables that the player needs to start playback) appears BEFORE the
 * `mdat` atom (raw video bytes). Browsers need this to start playback
 * progressively — without it, they download the entire file looking for the
 * moov index.
 *
 * This is the same fix as `ffmpeg -i in.mp4 -c copy -movflags +faststart out.mp4`
 * but works without ffmpeg installed.
 *
 * Patches all `stco` (32-bit chunk offset) and `co64` (64-bit chunk offset)
 * tables inside the moov box so each chunk position points to the new mdat
 * location after the rewrite.
 */
class Mp4Faststart
{
    /** Container box types whose children we need to walk to find stco/co64. */
    protected const CONTAINER_BOXES = ['moov', 'trak', 'mdia', 'minf', 'stbl', 'edts', 'udta', 'meta'];

    /** Returns true if the file's moov atom is already at the start (before mdat). */
    public static function isFaststart(string $path): bool
    {
        $fp = @fopen($path, 'rb');
        if (! $fp) return true; // can't read → don't try to remux
        try {
            $fileSize = filesize($path);
            $pos = 0;
            while ($pos < $fileSize) {
                $hdr = fread($fp, 8);
                if (strlen($hdr) < 8) return true;
                $size = unpack('N', substr($hdr, 0, 4))[1];
                $type = substr($hdr, 4, 4);
                if ($size === 1) {
                    $ext = fread($fp, 8);
                    $size = self::uint64BE($ext);
                }
                if ($type === 'moov') return true;
                if ($type === 'mdat') return false;
                $pos += $size;
                fseek($fp, $pos);
            }
            return true;
        } finally {
            fclose($fp);
        }
    }

    /**
     * Rewrite the MP4 at $srcPath into $destPath with moov moved before mdat.
     * Returns true on success.
     */
    public static function fix(string $srcPath, string $destPath): bool
    {
        $fp = @fopen($srcPath, 'rb');
        if (! $fp) {
            throw new RuntimeException("Cannot open $srcPath");
        }

        try {
            $fileSize = filesize($srcPath);

            // 1. Scan top-level boxes.
            $boxes = [];
            $pos = 0;
            while ($pos < $fileSize) {
                fseek($fp, $pos);
                $hdr = fread($fp, 8);
                if (strlen($hdr) < 8) break;
                $size = unpack('N', substr($hdr, 0, 4))[1];
                $type = substr($hdr, 4, 4);
                $hdrLen = 8;
                if ($size === 1) {
                    $ext = fread($fp, 8);
                    $size = self::uint64BE($ext);
                    $hdrLen = 16;
                } elseif ($size === 0) {
                    // Box extends to end of file.
                    $size = $fileSize - $pos;
                }
                $boxes[] = ['type' => $type, 'pos' => $pos, 'size' => $size, 'hdrLen' => $hdrLen];
                $pos += $size;
            }

            $moov = null;
            $mdat = null;
            foreach ($boxes as $b) {
                if ($b['type'] === 'moov' && $moov === null) $moov = $b;
                if ($b['type'] === 'mdat' && $mdat === null) $mdat = $b;
            }
            if (! $moov || ! $mdat) {
                throw new RuntimeException('File does not contain both moov and mdat atoms');
            }
            if ($moov['pos'] < $mdat['pos']) {
                // Already faststart — just copy.
                if (! copy($srcPath, $destPath)) throw new RuntimeException('Copy failed');
                return true;
            }

            // 2. Read moov atom fully into memory.
            fseek($fp, $moov['pos']);
            $moovBytes = fread($fp, $moov['size']);
            if (strlen($moovBytes) !== $moov['size']) {
                throw new RuntimeException('Short read on moov atom');
            }

            // 3. Compute byte delta — how much each chunk offset shifts.
            //    moov moves before mdat, so all mdat-relative offsets gain $delta.
            $delta = $moov['size'];

            // 4. Patch all stco/co64 tables inside moov.
            $patched = self::patchMoov($moovBytes, $delta);

            // 5. Write the new file:
            //    All boxes before mdat (except moov) → moov → mdat → anything after mdat (except moov).
            $out = @fopen($destPath, 'wb');
            if (! $out) throw new RuntimeException("Cannot open $destPath for writing");

            // (a) boxes before mdat, in order, skipping moov.
            foreach ($boxes as $b) {
                if ($b['pos'] >= $mdat['pos']) break;
                if ($b['type'] === 'moov') continue;
                self::copyRange($fp, $out, $b['pos'], $b['size']);
            }
            // (b) moov (patched).
            fwrite($out, $patched);
            // (c) mdat — copy verbatim.
            self::copyRange($fp, $out, $mdat['pos'], $mdat['size']);
            // (d) any remaining boxes after mdat (rare).
            foreach ($boxes as $b) {
                if ($b['pos'] <= $mdat['pos']) continue;
                if ($b['type'] === 'moov') continue;
                self::copyRange($fp, $out, $b['pos'], $b['size']);
            }

            fclose($out);
            return true;
        } finally {
            fclose($fp);
        }
    }

    /** Walk moov box, patching every stco/co64 chunk offset by $delta bytes. */
    protected static function patchMoov(string $bytes, int $delta): string
    {
        // Skip the moov box header (8 bytes: size + 'moov')
        return self::walkBoxes($bytes, 8, strlen($bytes), $delta);
    }

    protected static function walkBoxes(string $bytes, int $start, int $end, int $delta): string
    {
        $i = $start;
        while ($i + 8 <= $end) {
            $size = unpack('N', substr($bytes, $i, 4))[1];
            $type = substr($bytes, $i + 4, 4);
            $hdrLen = 8;
            if ($size === 1) {
                $size = self::uint64BE(substr($bytes, $i + 8, 8));
                $hdrLen = 16;
            }
            if ($size <= 0 || $i + $size > $end) break;

            if ($type === 'stco') {
                $bytes = self::patchStco($bytes, $i + $hdrLen, $delta);
            } elseif ($type === 'co64') {
                $bytes = self::patchCo64($bytes, $i + $hdrLen, $delta);
            } elseif (in_array($type, self::CONTAINER_BOXES, true)) {
                $bytes = self::walkBoxes($bytes, $i + $hdrLen, $i + $size, $delta);
            }

            $i += $size;
        }
        return $bytes;
    }

    protected static function patchStco(string $bytes, int $bodyStart, int $delta): string
    {
        // Body layout: version(1) + flags(3) + count(4) + entries(count * 4)
        $count = unpack('N', substr($bytes, $bodyStart + 4, 4))[1];
        $entriesStart = $bodyStart + 8;
        for ($k = 0; $k < $count; $k++) {
            $off = $entriesStart + ($k * 4);
            $cur = unpack('N', substr($bytes, $off, 4))[1];
            $bytes = substr_replace($bytes, pack('N', $cur + $delta), $off, 4);
        }
        return $bytes;
    }

    protected static function patchCo64(string $bytes, int $bodyStart, int $delta): string
    {
        // Body layout: version(1) + flags(3) + count(4) + entries(count * 8)
        $count = unpack('N', substr($bytes, $bodyStart + 4, 4))[1];
        $entriesStart = $bodyStart + 8;
        for ($k = 0; $k < $count; $k++) {
            $off = $entriesStart + ($k * 8);
            $cur = self::uint64BE(substr($bytes, $off, 8));
            $bytes = substr_replace($bytes, pack('J', $cur + $delta), $off, 8);
        }
        return $bytes;
    }

    protected static function copyRange($srcFp, $destFp, int $offset, int $length): void
    {
        fseek($srcFp, $offset);
        $remaining = $length;
        while ($remaining > 0) {
            $chunk = fread($srcFp, min(65536, $remaining));
            if ($chunk === false || strlen($chunk) === 0) break;
            fwrite($destFp, $chunk);
            $remaining -= strlen($chunk);
        }
    }

    protected static function uint64BE(string $bytes): int
    {
        // PHP's 'J' pack format = unsigned 64-bit big-endian.
        // On 64-bit PHP this fits in an int.
        return unpack('J', $bytes)[1];
    }
}
