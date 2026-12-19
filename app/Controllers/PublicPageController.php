<?php

namespace App\Controllers;

use App\Services\PageRendererService;

class PublicPageController extends BaseController
{
    public function show(string $slug, string ...$remaining)
    {
        $slug = trim(implode('/', array_merge([$slug], $remaining)), '/');
        $renderer = new PageRendererService();
        $page = $renderer->findPublishedBySlug($slug);

        if ($page) {
            return $this->response->setBody($renderer->renderPage($page));
        }

        // Resolve exactly one hop; only published dynamic pages may be redirect destinations.
        $redirectRow = db_connect()->table('redirect')
            ->where('dari_path', '/' . $slug)
            ->get()->getRowArray();

        if (! $redirectRow) {
            return $this->notFound();
        }

        $targetPath = (string) ($redirectRow['ke_path'] ?? '');
        if (! preg_match('~^/(?!/)[a-z0-9_-]+(?:/[a-z0-9_-]+)*$~D', $targetPath)
            || trim($targetPath, '/') === trim($slug, '/')) {
            return $this->notFound();
        }

        $status = (int) ($redirectRow['kode_http'] ?? 301);
        if (! in_array($status, [301, 302, 307, 308], true)) {
            return $this->notFound();
        }

        $destinationSlug = trim($targetPath, '/');
        $destination = $renderer->findPublishedBySlug($destinationSlug);
        if (! $destination) {
            return $this->notFound();
        }

        return redirect()->to(site_url($destinationSlug), $status);
    }

    private function notFound()
    {
        return $this->response->setStatusCode(404)->setBody(view('public/not_found'));
    }
}
