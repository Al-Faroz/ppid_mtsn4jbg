<?php

namespace App\\Controllers;

use App\\Services\\PageRendererService;

class Home extends BaseController
{
    public function index()
    {
        $renderer = new PageRendererService();
        $landing = $renderer->findLandingPage();

        if (! $landing) {
            return $this->response->setBody(view('public/landing_empty'));
        }

        // Landing Page now follows the same block renderer and public layout
        // as every other CMS page. Integrations are consumed by page objects,
        // never called directly from this controller.
        return $this->response->setBody($renderer->renderPage($landing));
    }
}
