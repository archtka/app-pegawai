<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PositionRequest;
use App\Http\Resources\PositionResource;
use App\Models\Position;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PositionApiController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = min(max((int) $request->integer('per_page', 10), 1), 100);

        $positions = Position::withCount('employees')
            ->orderBy('id', 'asc')
            ->paginate($perPage);

        return PositionResource::collection($positions);
    }

    public function store(PositionRequest $request): JsonResponse
    {
        $position = Position::create($request->validated());

        return (new PositionResource($position))
            ->additional(['message' => 'Jabatan berhasil ditambahkan.'])
            ->response()
            ->setStatusCode(201);
    }

    public function show(Position $position): PositionResource
    {
        $position->loadCount('employees');

        return new PositionResource($position);
    }

    public function update(PositionRequest $request, Position $position): PositionResource
    {
        $position->update($request->validated());

        return (new PositionResource($position))
            ->additional(['message' => 'Jabatan berhasil diperbarui.']);
    }

    public function destroy(Position $position): JsonResponse
    {
        if ($position->employees()->exists()) {
            return response()->json([
                'message' => 'Jabatan tidak dapat dihapus karena masih digunakan oleh pegawai.',
            ], 409);
        }

        $position->delete();

        return response()->json([
            'message' => 'Jabatan berhasil dihapus.',
        ]);
    }
}
