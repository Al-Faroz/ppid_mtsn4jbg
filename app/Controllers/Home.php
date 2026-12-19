<?php

namespace App\Controllers;

use App\Services\PageRendererService;

class Home extends BaseController
{
    public function index()
    {
        $renderer = new PageRendererService();
        $landing = $renderer->findLandingPage();
        if (!$landing) {
            return $this->response->setBody(view('public/landing_empty'));
        }

        return $this->response->setBody(view('public/landing', ['page' => $landing]));
    }
}
