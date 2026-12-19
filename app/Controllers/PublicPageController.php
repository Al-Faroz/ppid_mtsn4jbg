<?php

namespace App\\Controllers;

use App\\Services\\PageRendererService;

class PublicPageController extends BaseController
{
    public function show(string $slug)
    {
        $renderer = new PageRendererService();
        $page = $renderer->findPublishedBySlug($slug);

        if ($page) {
            return $this->response->setBody($renderer->renderPage($page));
        }

        // A redirect is followed only when its destination is a currently published
        // dynamic page. Resolve exactly one hop to prevent chains and redirect loops.
        $redirectRow = db_connect()->table('redirect')
            ->where('dari_path', '/' . $slug)
            ->get()->getRowArray();

        if (! $redirectRow) {
            return $this->notFound();
        }

        $targetPath = (string) ($redirectRow['ke_path'] ?? '');
        if (! preg_match('~^/([a-z0-9_-]+)$~D', $targetPath, $matches) || $matches[1] === $slug) {
            return $this->notFound();
        }

        $status = (int) ($redirectRow['kode_http'] ?? 301);
        if (! in_array($status, [301, 302, 307, 308], true)) {
            return $this->notFound();
        }

        $destination = $renderer->findPublishedBySlug($matches[1]);
        if (! $destination) {
            return $this->notFound();
        }

        return redirect()->to(site_url($matches[1]), $status);
    }

    private function notFound()
    {
        return $this->response->setStatusCode(404)->setBody(view('public/not_found'));
    }
}
