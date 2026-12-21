<?php

namespace App\\Controllers;

use App\\Libraries\\EmbedHtmlPackage;

class EmbedHtmlAssetController extends BaseController
{
    public function show(int $id, string ...$segments)
    {
        $relative = implode('/', $segments);
        $db = db_connect();
        $row = $db->table('objek o')->select('o.data,jo.kode')
            ->join('jenis_objek jo', 'jo.id=o.jenis_objek_id')
            ->where('o.id', $id)->where('o.aktif', 1)->where('o.deleted_at', null)
            ->where('jo.kode', 'embed_html')->where('jo.aktif', 1)->get()->getRowArray();
        if (! $row) return $this->response->setStatusCode(404);
        $data = json_decode((string) $row['data'], true) ?: [];
        $metadata = is_array($data['paket_html'] ?? null) ? $data['paket_html'] : [];
        $file = (new EmbedHtmlPackage())->filePath($id, $metadata, $relative);
        if ($file === null) return $this->response->setStatusCode(404);
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        if (! in_array($ext, ['html','htm','css','js','mjs','json','txt','svg','png','jpg','jpeg','gif','webp','ico','woff','woff2','ttf','otf','map'], true)) return $this->response->setStatusCode(404);
        $body = file_get_contents($file);
        if (! is_string($body)) return $this->response->setStatusCode(404);
        $site = parse_url(site_url());
        $origin = ($site['scheme'] ?? 'https') . '://' . ($site['host'] ?? 'localhost');
        if (isset($site['port'])) $origin .= ':' . (int) $site['port'];
        $csp = "default-src 'none'; script-src 'unsafe-inline' " . $origin
            . "; style-src 'unsafe-inline' " . $origin
            . "; img-src data: " . $origin
            . "; font-src data: " . $origin
            . "; media-src " . $origin
            . "; connect-src 'none'; object-src 'none'; base-uri 'none'; form-action 'none'; frame-ancestors " . $origin
            . "; sandbox allow-scripts allow-forms";
        $response = $this->response->setHeader('X-Content-Type-Options', 'nosniff')
            ->setHeader('Referrer-Policy', 'no-referrer')
            ->setHeader('Cache-Control', 'private, max-age=300')
            ->setHeader('Content-Security-Policy', $csp)
            ->setContentType(EmbedHtmlPackage::mime($file));
        return $response->setBody($body);
    }
}
