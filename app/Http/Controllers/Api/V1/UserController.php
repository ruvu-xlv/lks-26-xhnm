<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        try {
            $user = auth()->user();
            $limit = (int) $request->query('per_page', 15);
            $page = (int) $request->query('page', 1);
            $queries = ['search', 'page'];

            $userRole = $user->role->slug ?? $user->role;

            // Start with query builder, not collection
            $models = User::query();

            // If not admin/manager, only get the authenticated user
            if (!in_array($userRole, ['super-admin', 'admin', 'manager'])) {
                $models = $models->where('id', $user->id);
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

    public function show(User $user)
    {
        try {
            // Load relasi user biar data pemilik ikut keambil
            $user->load('role:id,name,slug');

            $response = api_format(true, [], $user->toArray(), []);
            return response()->json($response, 200);
        } catch (\Exception $ex) {
            $exception = api_format(false, [$ex->getMessage()], [], []);
            return response()->json($exception, 500);
        }
    }
}
