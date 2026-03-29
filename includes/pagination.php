<?php

declare(strict_types=1);

/**
 * Pagination helper class to handle pagination logic
 */
class Paginator
{
    public int $perPage;
    public int $page;
    public int $totalItems;
    public int $totalPages;
    public int $offset;

    /**
     * @param int $totalItems Total number of items
     * @param int $page Current page (1-based)
     * @param int $perPage Items per page (default: 10)
     */
    public function __construct(int $totalItems, int $page = 1, int $perPage = 10)
    {
        $this->perPage = max(1, $perPage);
        $this->totalItems = max(0, $totalItems);
        $this->totalPages = max(1, (int) ceil($this->totalItems / $this->perPage));
        $this->page = min(max(1, $page), $this->totalPages);
        $this->offset = ($this->page - 1) * $this->perPage;
    }

    /**
     * Check if pagination is needed (more than 1 page)
     */
    public function isPaginationNeeded(): bool
    {
        return $this->totalPages > 1;
    }

    /**
     * Check if we're on the first page
     */
    public function isFirstPage(): bool
    {
        return $this->page <= 1;
    }

    /**
     * Check if we're on the last page
     */
    public function isLastPage(): bool
    {
        return $this->page >= $this->totalPages;
    }

    /**
     * Build a page URL with optional search query
     *
     * @param int $targetPage Target page number
     * @param string $q Search query (optional)
     * @param array $extraParams Additional query parameters
     * @return string URL query string
     */
    public function buildPageUrl(int $targetPage, string $q = '', array $extraParams = []): string
    {
        $query = ['page' => $targetPage];
        
        if ($q !== '') {
            $query['q'] = $q;
        }
        
        $query = array_merge($query, $extraParams);
        
        return 'index.php?' . http_build_query($query);
    }
}

/**
 * Render pagination controls HTML
 *
 * @param Paginator $paginator Paginator instance
 * @param string $q Search query
 * @param array $extraParams Extra URL parameters
 * @param string $ariaLabel ARIA label for pagination nav
 * @return string HTML markup
 */
function renderPaginationControls(
    Paginator $paginator,
    string $q = '',
    array $extraParams = [],
    string $ariaLabel = 'Phân trang'
): string {
    if (!$paginator->isPaginationNeeded()) {
        return '';
    }

    $e = static function (mixed $value): string {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    };

    $html = '<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mt-3">';
    
    $html .= '<div class="text-muted small">';
    $html .= 'Trang ' . $e($paginator->page) . '/' . $e($paginator->totalPages);
    $html .= ' - Tổng ' . $e($paginator->totalItems) . ' bản ghi';
    $html .= '</div>';
    
    $html .= '<nav aria-label="' . $e($ariaLabel) . '">';
    $html .= '<ul class="pagination mb-0">';
    
    // First page button
    $html .= '<li class="page-item ' . ($paginator->isFirstPage() ? 'disabled' : '') . '">';
    $url = $paginator->isFirstPage() ? '#' : $e($paginator->buildPageUrl(1, $q, $extraParams));
    $html .= '<a class="page-link" href="' . $url . '" aria-label="Trang đầu">Đầu</a>';
    $html .= '</li>';
    
    // Previous page button
    $html .= '<li class="page-item ' . ($paginator->isFirstPage() ? 'disabled' : '') . '">';
    $url = $paginator->isFirstPage() ? '#' : $e($paginator->buildPageUrl($paginator->page - 1, $q, $extraParams));
    $html .= '<a class="page-link" href="' . $url . '" aria-label="Trang trước">Trước</a>';
    $html .= '</li>';
    
    // Page numbers
    for ($i = 1; $i <= $paginator->totalPages; $i++) {
        $isActive = $i === $paginator->page;
        $html .= '<li class="page-item ' . ($isActive ? 'active' : '') . '"' . ($isActive ? ' aria-current="page"' : '') . '>';
        $url = $e($paginator->buildPageUrl($i, $q, $extraParams));
        $html .= '<a class="page-link" href="' . $url . '">' . $e($i) . '</a>';
        $html .= '</li>';
    }
    
    // Next page button
    $html .= '<li class="page-item ' . ($paginator->isLastPage() ? 'disabled' : '') . '">';
    $url = $paginator->isLastPage() ? '#' : $e($paginator->buildPageUrl($paginator->page + 1, $q, $extraParams));
    $html .= '<a class="page-link" href="' . $url . '" aria-label="Trang sau">Sau</a>';
    $html .= '</li>';
    
    // Last page button
    $html .= '<li class="page-item ' . ($paginator->isLastPage() ? 'disabled' : '') . '">';
    $url = $paginator->isLastPage() ? '#' : $e($paginator->buildPageUrl($paginator->totalPages, $q, $extraParams));
    $html .= '<a class="page-link" href="' . $url . '" aria-label="Trang cuối">Cuối</a>';
    $html .= '</li>';
    
    $html .= '</ul>';
    $html .= '</nav>';
    $html .= '</div>';
    
    return $html;
}
