<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\DepartmentRequest;
use App\Http\Resources\DepartmentResource;
use App\Models\Department;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class DepartmentApiController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = min(max((int) $request->integer('per_page', 10), 1), 100);

        $departments = Department::withCount('employees')
            ->orderBy('id', 'asc')
            ->paginate($perPage);

        return DepartmentResource::collection($departments);
    }

    public function store(DepartmentRequest $request): JsonResponse
    {
        $department = Department::create($request->validated());

        return (new DepartmentResource($department))
            ->additional(['message' => 'Departemen berhasil ditambahkan.'])
            ->response()
            ->setStatusCode(201);
    }

    public function show(Department $department): DepartmentResource
    {
        $department->loadCount('employees');

        return new DepartmentResource($department);
    }

    public function update(DepartmentRequest $request, Department $department): DepartmentResource
    {
        $department->update($request->validated());

        return (new DepartmentResource($department))
            ->additional(['message' => 'Departemen berhasil diperbarui.']);
    }

    public function destroy(Department $department): JsonResponse
    {
        if ($department->employees()->exists()) {
            return response()->json([
                'message' => 'Departemen tidak dapat dihapus karena masih memiliki pegawai.',
            ], 409);
        }

        $department->delete();

        return response()->json([
            'message' => 'Departemen berhasil dihapus.',
        ]);
    }
}
