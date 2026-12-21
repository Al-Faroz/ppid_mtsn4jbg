<?php

namespace App\Controllers;

use App\Libraries\EmbedHtmlFile;

class EmbedHtmlAssetController extends BaseController
{
    public function show(int $id)
    {
        $db = db_connect();
        $row = $db->table('objek o')->select('o.data,jo.kode')
            ->join('jenis_objek jo', 'jo.id=o.jenis_objek_id')
            ->where('o.id', $id)->where('o.aktif', 1)->where('o.deleted_at', null)
            ->where('jo.kode', 'embed_html')->where('jo.aktif', 1)->get()->getRowArray();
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
        $csp = "default-src 'none'; script-src 'unsafe-inline'; style-src 'unsafe-inline'; "
            . "img-src data:; font-src data:; media-src data:; "
            . "connect-src 'none'; object-src 'none'; base-uri 'none'; "
            . "form-action 'none'; frame-ancestors " . $origin . "; sandbox allow-scripts";

        return $this->response
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setHeader('Referrer-Policy', 'no-referrer')
            ->setHeader('Cache-Control', 'private, max-age=300')
            ->setHeader('Content-Security-Policy', $csp)
            ->setContentType('text/html', 'UTF-8')
            ->setBody((string) file_get_contents($file));
    }
}
