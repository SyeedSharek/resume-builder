<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class BaseApiController extends Controller
{
    use ApiResponse;

    /**
     * Get pagination parameters from request
     */
    protected function getPaginationParams(Request $request): array
    {
        return [
            'per_page' => min($request->get('per_page', 15), 100),
            'page' => $request->get('page', 1),
        ];
    }

    /**
     * Get search parameters from request
     */
    protected function getSearchParams(Request $request): array
    {
        return [
            'search' => $request->get('search'),
            'sort_by' => $request->get('sort_by', 'created_at'),
            'sort_order' => $request->get('sort_order', 'desc'),
        ];
    }

    /**
     * Get filter parameters from request
     */
    protected function getFilterParams(Request $request, array $allowedFilters = []): array
    {
        $filters = [];
        
        foreach ($allowedFilters as $filter) {
            if ($request->has($filter)) {
                $filters[$filter] = $request->get($filter);
            }
        }
        
        return $filters;
    }

    /**
     * Apply search to query
     */
    protected function applySearch($query, string $search = null, array $searchFields = [])
    {
        if ($search && !empty($searchFields)) {
            $query->where(function ($q) use ($search, $searchFields) {
                foreach ($searchFields as $field) {
                    $q->orWhere($field, 'LIKE', "%{$search}%");
                }
            });
        }
        
        return $query;
    }

    /**
     * Apply sorting to query
     */
    protected function applySorting($query, string $sortBy = 'created_at', string $sortOrder = 'desc')
    {
        return $query->orderBy($sortBy, $sortOrder);
    }

    /**
     * Apply filters to query
     */
    protected function applyFilters($query, array $filters = [])
    {
        foreach ($filters as $field => $value) {
            if ($value !== null && $value !== '') {
                if (is_array($value)) {
                    $query->whereIn($field, $value);
                } else {
                    $query->where($field, $value);
                }
            }
        }
        
        return $query;
    }
}