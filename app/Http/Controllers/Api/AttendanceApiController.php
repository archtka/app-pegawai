<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AttendanceRequest;
use App\Http\Resources\AttendanceResource;
use App\Models\Attendance;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AttendanceApiController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = min(max((int) $request->integer('per_page', 10), 1), 100);

        $query = Attendance::with('employee')
            ->latest('tanggal')
            ->latest('id');

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->string('tanggal')->value());
        }

        if ($request->filled('status_absensi')) {
            $query->where('status_absensi', $request->string('status_absensi')->value());
        }

        if ($request->filled('karyawan_id')) {
            $query->where('karyawan_id', $request->integer('karyawan_id'));
        }

        return AttendanceResource::collection($query->paginate($perPage));
    }

    public function store(AttendanceRequest $request): JsonResponse
    {
        $attendance = Attendance::create($request->validated());
        $attendance->load('employee');

        return (new AttendanceResource($attendance))
            ->additional(['message' => 'Data absensi berhasil ditambahkan.'])
            ->response()
            ->setStatusCode(201);
    }

    public function show(Attendance $attendance): AttendanceResource
    {
        $attendance->load('employee');

        return new AttendanceResource($attendance);
    }

    public function update(AttendanceRequest $request, Attendance $attendance): AttendanceResource
    {
        $attendance->update($request->validated());
        $attendance->load('employee');

        return (new AttendanceResource($attendance))
            ->additional(['message' => 'Data absensi berhasil diperbarui.']);
    }

    public function destroy(Attendance $attendance): JsonResponse
    {
        $attendance->delete();

        return response()->json([
            'message' => 'Data absensi berhasil dihapus.',
        ]);
    }
}
