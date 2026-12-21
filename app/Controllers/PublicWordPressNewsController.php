<?php
namespace App\Controllers;
use App\Services\IntegrationDatasetService;
use CodeIgniter\HTTP\ResponseInterface;
use Throwable;
class PublicWordPressNewsController extends BaseController
{
    public function index(): ResponseInterface
    {
        $page = max(1, min(100, (int) ($this->request->getGet('page') ?? 1)));
        $perPage = max(1, min(24, (int) ($this->request->getGet('per_page') ?? 9)));
        $search = mb_substr(trim((string) ($this->request->getGet('search') ?? '')), 0, 100);
        try {
            $dataset = (new IntegrationDatasetService())->wordpressNews(100);
            $rows = $dataset['rows'] ?? [];
            if ($search !== '') {
                $needle = mb_strtolower($search);
                $rows = array_values(array_filter($rows, static fn (array $row): bool =>
                    str_contains(mb_strtolower((string) ($row['judul'] ?? '')), $needle)
                    || str_contains(mb_strtolower((string) ($row['ringkasan'] ?? '')), $needle)
                ));
            }
            $total = count($rows);
            $pages = max(1, (int) ceil($total / $perPage));
            $page = min($page, $pages);
            return $this->response
                ->setHeader('Cache-Control', 'public, max-age=60, stale-while-revalidate=120')
                ->setJSON([
                    'success' => true,
                    'data' => array_slice($rows, ($page - 1) * $perPage, $perPage),
                    'pagination' => ['page' => $page, 'per_page' => $perPage, 'total' => $total, 'total_pages' => $pages, 'has_more' => $page < $pages],
                    'meta' => $dataset['meta'] ?? [],
                ]);
        } catch (Throwable $exception) {
            log_message('error', 'Public WordPress news endpoint failed: {message}', ['message' => $exception->getMessage()]);
            return $this->response->setStatusCode(503)->setJSON(['success' => false, 'message' => 'Data berita sementara tidak tersedia.', 'data' => []]);
        }
    }
}
