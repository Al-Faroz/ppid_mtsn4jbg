<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;

class PublicSocialImageController extends BaseController
{
    public function show(): ResponseInterface
    {
        if (! function_exists('imagecreatetruecolor')) {
            return $this->response->setStatusCode(503)->setBody('Image service unavailable.');
        }
        $image = imagecreatetruecolor(1200, 630);
        $background = imagecolorallocate($image, 235, 247, 241);
        $panel = imagecolorallocate($image, 248, 252, 249);
        $green = imagecolorallocate($image, 13, 76, 57);
        $accent = imagecolorallocate($image, 35, 139, 93);
        $muted = imagecolorallocate($image, 89, 115, 102);
        $white = imagecolorallocate($image, 255, 255, 255);
        imagefill($image, 0, 0, $background);
        imagefilledrectangle($image, 34, 34, 1166, 596, $panel);
        imagefilledellipse($image, 1110, 110, 520, 520, imagecolorallocate($image, 218, 241, 229));
        imagefilledellipse($image, 1080, 590, 360, 360, imagecolorallocate($image, 225, 244, 234));
        imagefilledrectangle($image, 82, 82, 270, 270, $green);
        imageellipse($image, 176, 158, 92, 92, $white);
        imageline($image, 176, 126, 176, 190, $white);
        imageline($image, 146, 158, 206, 158, $white);
        imagestring($image, 5, 82, 320, 'PPID MTsN 4 JOMBANG', $green);
        imagefilledrectangle($image, 84, 405, 390, 414, $accent);
        imagestring($image, 5, 84, 445, 'Portal Informasi Publik', $green);
        imagestring($image, 4, 84, 500, 'Transparan - Informatif - Melayani', $muted);
        imagestring($image, 5, 845, 510, 'MTsN 4', $green);
        ob_start();
        imagepng($image);
        $png = (string) ob_get_clean();
        imagedestroy($image);
        return $this->response->setHeader('Content-Type', 'image/png')->setHeader('Cache-Control', 'public, max-age=86400')->setHeader('X-Content-Type-Options', 'nosniff')->setBody($png);
    }
}
