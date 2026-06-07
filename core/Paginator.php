<?php
class Paginator {
    private $totalItems;
    private $perPage;
    private $currentPage;
    private $totalPages;
    
    public function __construct($totalItems, $perPage = 10, $currentPage = 1) {
        $this->totalItems = (int)$totalItems;
        $this->perPage = (int)$perPage;
        $this->currentPage = max(1, (int)$currentPage);
        $this->totalPages = ceil($this->totalItems / $this->perPage);
        $this->currentPage = min($this->currentPage, $this->totalPages);
    }
    
    public function offset() {
        return ($this->currentPage - 1) * $this->perPage;
    }
    
    public function totalPages() {
        return $this->totalPages;
    }
    
    public function hasPrev() {
        return $this->currentPage > 1;
    }
    
    public function hasNext() {
        return $this->currentPage < $this->totalPages;
    }
    
    public function prevPage() {
        return $this->currentPage - 1;
    }
    
    public function nextPage() {
        return $this->currentPage + 1;
    }
    
    public function currentPage() {
        return $this->currentPage;
    }
}