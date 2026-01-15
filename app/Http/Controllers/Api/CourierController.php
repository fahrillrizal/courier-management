<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCourierRequest;
use App\Http\Requests\UpdateCourierRequest;
use App\Services\CourierService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;


class CourierController extends Controller
{
    public function __construct(
        protected CourierService $courierService
    ) {}

    /**
     * Display a listing of the resource.
     */
    /**
     * GET /api/v1/couriers
     * Query: ?search=&level=2,3&sort_by=registered_at&per_page=15
     */
    public function index(Request $request): JsonResponse
    {
        $couriers = $this->courierService->getAll($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Data kurir berhasil diambil.',
            'data' => $couriers->items(),
            'meta' => [
                'current_page' => $couriers->currentPage(),
                'last_page' => $couriers->lastPage(),
                'per_page' => $couriers->perPage(),
                'total' => $couriers->total(),
            ],
            'links' => [
                'first' => $couriers->url(1),
                'last' => $couriers->url($couriers->lastPage()),
                'prev' => $couriers->previousPageUrl(),
                'next' => $couriers->nextPageUrl(),
            ],
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    /**
     * POST /api/v1/couriers
     */
    public function store(StoreCourierRequest $request): JsonResponse
    {
        $courier = $this->courierService->create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Kurir berhasil ditambahkan.',
            'data' => $courier,
        ], Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    /**
     * GET /api/v1/couriers/{id}
     */
    public function show(int $id): JsonResponse
    {
        $courier = $this->courierService->getById($id);

        if (!$courier) {
            return response()->json([
                'success' => false,
                'message' => 'Kurir tidak ditemukan.',
            ], Response::HTTP_NOT_FOUND);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data kurir berhasil diambil.',
            'data' => $courier,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    /**
     * PUT /api/v1/couriers/{id}
     */
    public function update(UpdateCourierRequest $request, int $id): JsonResponse
    {
        if (!$this->courierService->exists($id)) {
            return response()->json([
                'success' => false,
                'message' => 'Kurir tidak ditemukan.',
            ], Response::HTTP_NOT_FOUND);
        }

        $courier = $this->courierService->update($id, $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Kurir berhasil diperbarui.',
            'data' => $courier,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    /**
     * DELETE /api/v1/couriers/{id}
     */
    public function destroy(int $id): JsonResponse
    {
        if (!$this->courierService->exists($id)) {
            return response()->json([
                'success' => false,
                'message' => 'Kurir tidak ditemukan.',
            ], Response::HTTP_NOT_FOUND);
        }

        $this->courierService->delete($id);

        return response()->json([
            'success' => true,
            'message' => 'Kurir berhasil dihapus.',
        ]);
    }
}
