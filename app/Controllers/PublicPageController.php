<?php

namespace App\Controllers;

use App\Services\PageRendererService;

class PublicPageController extends BaseController
{
    public function show(string $slug)
    {
        $renderer = new PageRendererService();
        $page = $renderer->findPublishedBySlug($slug);
        if (!$page) return $this->response->setStatusCode(404)->setBody(view('public/not_found'));

        return $this->response->setBody($renderer->renderPage($page));
    }
}
