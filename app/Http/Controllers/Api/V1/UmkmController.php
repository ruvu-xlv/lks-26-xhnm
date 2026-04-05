<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\UmkmRequest;
use App\Models\Umkm;
use Illuminate\Http\Request;

class UmkmController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {

            $user = auth()->user();
            $limit = (int) $request->query('per_page', 15);
            $page = (int) $request->query('page', 1);
            $queries = ['search', 'page'];

            $userRole = $user->role->slug ?? $user->role;

            $models = Umkm::with(['user:id,name,email']);

            // Kalau role-nya bukan admin, filter
            if (!in_array($userRole, ['super-admin', 'admin', 'manager'])) {
                $models = $models->whereHas('user', function ($query) use ($user) {
                    $query->where('id', $user->id);
                });
            }

            $models = $models->applyFilters($request->only($queries))
                ->latest()
                ->paginateData($limit)
                ->appends(request()->query());

            $datas = api_pagination($models->toArray());
            $response = api_format(true, [], $datas['data'], $datas['links']);
            return response()->json($response, 200);
        } catch (\Exception $ex) {
            $exception = api_format(false, ["message" => $ex->getMessage()], [], []);
            return response()->json($exception, 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UmkmRequest $request)
    {
        try {
            if (Umkm::createWebapp($request)) {
                $success = api_format(true, ["Berhasil menambahkan data"], [], []);
                return response()->json($success, 200);
            }

            $error = api_format(false, ["Gagal menambahkan data"], [], []);
            return response()->json($error, 500);
        } catch (\Exception $ex) {
            $exception = api_format(false, [$ex->getMessage()], [], []);
            return response()->json($exception, 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Umkm $umkm)
    {
        try {
            // Load relasi user biar data pemilik ikut keambil
            $umkm->load('user:id,name,email,role_id', 'user.role:id,name,slug');

            $response = api_format(true, [], $umkm->toArray(), []);
            return response()->json($response, 200);
        } catch (\Exception $ex) {
            $exception = api_format(false, [$ex->getMessage()], [], []);
            return response()->json($exception, 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UmkmRequest $request, Umkm $umkm)
    {
        try {
            if ($umkm->updateWebapp($request)) {
                $success = api_format(true, ["Berhasil memperbarui data"], [], []);
                return response()->json($success, 200);
            }

            $error = api_format(false, ["Gagal merupdate data"], [], []);
            return response()->json($error, 500);
        } catch (\Exception $ex) {
            $exception = api_format(false, [$ex->getMessage()], [], []);
            return response()->json($exception, 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Umkm $umkm)
    {
        if ($umkm->delete()) {
            $success = api_format(true, ["Berhasil menghapus data"], [], []);
            return response()->json($success, 200);
        }
    }
}
