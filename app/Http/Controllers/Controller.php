<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    /**
     * Default pagination per page value
     */
    protected int $perPage = 15;

    /**
     * Send a success response
     *
     * @param string $message
     * @param mixed $data
     * @param int $statusCode
     * @return \Illuminate\Http\JsonResponse
     */
    protected function sendSuccess($message, $data = null, $statusCode = 200)
    {
        $response = [
            'success' => true,
            'message' => $message,
        ];

        if (!is_null($data)) {
            $response['data'] = $data;
        }

        return response()->json($response, $statusCode);
    }

    /**
     * Send an error response
     *
     * @param string $message
     * @param array $errors
     * @param int $statusCode
     * @return \Illuminate\Http\JsonResponse
     */
    protected function sendError($message, $errors = [], $statusCode = 400)
    {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if (!empty($errors)) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $statusCode);
    }

    /**
     * Get validated pagination per page value
     *
     * @param \Illuminate\Http\Request $request
     * @return int
     */
    protected function getPerPage($request)
    {
        $perPage = $request->input('per_page', $this->perPage);
        return min(max($perPage, 1), 100); // Ensure between 1 and 100
    }

    /**
     * Get sort parameters from request
     *
     * @param \Illuminate\Http\Request $request
     * @param string $defaultField
     * @param string $defaultDirection
     * @return array
     */
    protected function getSortParams($request, $defaultField = 'created_at', $defaultDirection = 'desc')
    {
        $sortField = $request->input('sort_by', $defaultField);
        $sortDirection = strtolower($request->input('sort_dir', $defaultDirection));

        if (!in_array($sortDirection, ['asc', 'desc'])) {
            $sortDirection = $defaultDirection;
        }

        return [$sortField, $sortDirection];
    }

    /**
     * Get search term from request
     *
     * @param \Illuminate\Http\Request $request
     * @return string|null
     */
    protected function getSearchTerm($request)
    {
        $search = $request->input('search');
        return $search ? trim($search) : null;
    }

    /**
     * Handle successful resource operations
     *
     * @param string $message
     * @param mixed $resource
     * @param string $routeName
     * @param mixed $routeParameter
     * @return \Illuminate\Http\RedirectResponse
     */
    protected function handleSuccess($message, $resource = null, $routeName = null, $routeParameter = null)
    {
        if (request()->expectsJson()) {
            return $this->sendSuccess($message, $resource);
        }

        $redirect = $routeName 
            ? redirect()->route($routeName, $routeParameter)
            : redirect()->back();

        return $redirect->with('success', $message);
    }

    /**
     * Handle failed resource operations
     *
     * @param string $message
     * @param array $errors
     * @param int $statusCode
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    protected function handleError($message, $errors = [], $statusCode = 400)
    {
        if (request()->expectsJson()) {
            return $this->sendError($message, $errors, $statusCode);
        }

        return redirect()->back()
            ->withInput()
            ->withErrors($errors)
            ->with('error', $message);
    }
}