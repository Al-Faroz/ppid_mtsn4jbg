<?php

namespace App\Controllers\Manager;

use App\Controllers\BaseController;
use App\Services\PageRendererService;

class PagePreviewController extends BaseController
{
    public function show(int $id)
    {
        $renderer = new PageRendererService();
        $page = $renderer->findPreviewPage($id);
        if (!$page) return $this->response->setStatusCode(404)->setBody('404 Not Found');

        return $this->response
            ->setHeader('Cache-Control', 'private, no-store, no-cache, must-revalidate')
            ->setHeader('Pragma', 'no-cache')
            ->setHeader('Expires', '0')
            ->setHeader('X-Robots-Tag', 'noindex, nofollow')
            ->setBody($renderer->renderPage($page, true));
    }
}
