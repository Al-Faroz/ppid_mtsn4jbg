<?php

namespace App\Controllers;

use App\Libraries\EmbedHtmlFile;

class EmbedHtmlAssetController extends BaseController
{
    public function show(int $id)
    {
        $row = db_connect()->table('objek o')->select('o.data')
            ->join('jenis_objek jo', 'jo.id=o.jenis_objek_id')
            ->where('o.id', $id)->where('o.aktif', 1)->where('o.deleted_at', null)
            ->where('jo.kode', 'embed_html')->where('jo.aktif', 1)->get()->getRowArray();

        return $this->serveFile($id, $row);
    }

    /**
     * Authenticated manager preview. Unlike the public endpoint, this permits
     * inactive instances so operators can inspect content before activation.
     * The route itself is protected by session, PPID session and role filters.
     */
    public function preview(int $id)
    {
        $row = db_connect()->table('objek o')->select('o.data')
            ->join('jenis_objek jo', 'jo.id=o.jenis_objek_id')
            ->where('o.id', $id)->where('o.deleted_at', null)
            ->where('jo.kode', 'embed_html')->get()->getRowArray();

        $response = $this->serveFile($id, $row);
        return $response
            ->setHeader('Cache-Control', 'private, no-store, no-cache, must-revalidate, max-age=0')
            ->setHeader('X-Robots-Tag', 'noindex, nofollow');
    }

    private function serveFile(int $id, ?array $row)
    {
        if (! $row) {
            return $this->response->setStatusCode(404);
        }

        $data = json_decode((string) $row['data'], true) ?: [];
        $metadata = is_array($data['file_html'] ?? null) ? $data['file_html'] : [];
        $file = (new EmbedHtmlFile())->filePath($id, $metadata);
        if ($file === null) {
            return $this->response->setStatusCode(404);
        }

        $site = parse_url(site_url());
        $origin = ($site['scheme'] ?? 'https') . '://' . ($site['host'] ?? 'localhost');
        if (isset($site['port'])) {
            $origin .= ':' . (int) $site['port'];
        }
        // HTML is isolated in a sandboxed iframe. Permit common HTTPS CDNs for
        // presentation libraries while keeping network APIs, forms, plugins and
        // navigation unavailable to the embedded document.
        $trustedStyles = 'https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://unpkg.com https://stackpath.bootstrapcdn.com https://fonts.googleapis.com';
        $trustedScripts = 'https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://unpkg.com https://cdn.tailwindcss.com https://stackpath.bootstrapcdn.com';
        $csp = "default-src 'none'; "
            . "script-src 'unsafe-inline' " . $trustedScripts . "; "
            . "style-src 'unsafe-inline' " . $trustedStyles . "; "
            . "img-src data: https:; font-src data: https://fonts.gstatic.com; "
            . "media-src data: https:; connect-src 'none'; "
            . "object-src 'none'; base-uri 'none'; form-action 'none'; "
            . "frame-ancestors " . $origin . "; sandbox allow-scripts";

        return $this->response
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setHeader('Referrer-Policy', 'no-referrer')
            ->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->setHeader('Content-Security-Policy', $csp)
            ->setContentType('text/html', 'UTF-8')
            ->setBody((string) file_get_contents($file));
    }
}
