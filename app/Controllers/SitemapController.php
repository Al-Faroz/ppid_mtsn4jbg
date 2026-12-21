<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;

class SitemapController extends BaseController
{
    public function index(): ResponseInterface
    {
        $db = db_connect();
        $urls = [];
        $now = date(DATE_ATOM);

        // Beranda is the canonical public landing page even while its editorial
        // status is draft; its public shell is intentionally served by Home.
        $home = $db->table('halaman')
            ->select('updated_at')
            ->where('slug', 'beranda')
            ->where('rezim', 'landing')
            ->where('deleted_at', null)
            ->get()->getRowArray();

        $urls[] = [
            'loc' => site_url('/'),
            'lastmod' => !empty($home['updated_at']) ? date(DATE_ATOM, strtotime($home['updated_at'])) : $now,
        ];

        $pages = $db->table('halaman')
            ->select('slug, updated_at')
            ->where('rezim', 'dinamis')
            ->where('status', 'publish')
            ->where('is_mockup', 0)
            ->where('deleted_at', null)
            ->orderBy('slug', 'ASC')
            ->get()->getResultArray();

        foreach ($pages as $page) {
            $slug = trim((string) ($page['slug'] ?? ''), '/');
            if ($slug === '') continue;
            $urls[] = [
                'loc' => site_url($slug),
                'lastmod' => !empty($page['updated_at']) ? date(DATE_ATOM, strtotime($page['updated_at'])) : $now,
            ];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $url) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . htmlspecialchars($url['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</loc>\n";
            $xml .= '    <lastmod>' . htmlspecialchars($url['lastmod'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</lastmod>\n";
            $xml .= "  </url>\n";
        }
        $xml .= '</urlset>';

        return $this->response
            ->setStatusCode(200)
            ->setHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->setHeader('Cache-Control', 'public, max-age=900')
            ->setBody($xml);
    }
}
