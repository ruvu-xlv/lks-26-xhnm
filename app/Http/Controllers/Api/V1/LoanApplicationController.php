<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\LoanApplicationRequest;
use App\Models\LoanApplication;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class LoanApplicationController extends Controller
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

            $models = LoanApplication::with(['umkm:id,name,description,address,user_id', 'umkm.user:id,name,email']);

            // Kalau role-nya bukan admin, filter
            if (!in_array($userRole, ['super-admin', 'admin', 'manager'])) {
                $models = $models->whereHas('umkm', function ($query) use ($user) {
                    $query->where('user_id', $user->id);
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
    public function store(LoanApplicationRequest $request)
    {
        try {
            if (LoanApplication::createWebapp($request)) {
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
    public function show(LoanApplication $loan_application)
    {
        try {
            // Load relasi user biar data pemilik ikut keambil
            $loan_application->load('umkm:id,name,description,address,user_id', 'umkm.user:id,name,email');

            $response = api_format(true, [], $loan_application->toArray(), []);
            return response()->json($response, 200);
        } catch (\Exception $ex) {
            $exception = api_format(false, [$ex->getMessage()], [], []);
            return response()->json($exception, 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(LoanApplicationRequest $request, LoanApplication $loan_application)
    {
        try {
            if ($loan_application->updateWebapp($request)) {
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
    public function destroy(LoanApplication $loan_application)
    {
        if ($loan_application->delete()) {
            $success = api_format(true, ["Berhasil menghapus data"], [], []);
            return response()->json($success, 200);
        }
    }

    // loan approval
    public function approve(LoanApplication $loan_application)
    {
        try {
            // validasi: hanya pending yang bisa di-approve
            if ($loan_application->status !== 'pending') {
                throw ValidationException::withMessages([
                    'status' => 'Hanya aplikasi dengan status pending yang bisa disetujui.'
                ]);
            }

            // update status
            $loan_application->status = 'approved';
            $loan_application->approved_at = Carbon::now();

            if ($loan_application->save()) {
                return response()->json(
                    api_format(true, ["Berhasil menyetujui aplikasi pinjaman"], [], []),
                    200
                );
            }

            return response()->json(
                api_format(false, ["Gagal menyetujui aplikasi pinjaman"], [], []),
                500
            );
        } catch (\Exception $ex) {
            return response()->json(
                api_format(false, [$ex->getMessage()], [], []),
                500
            );
        }
    }

    public function reject(LoanApplication $loan_application, Request $request)
    {
        try {
            // hanya pending yang bisa ditolak
            if ($loan_application->status !== 'pending') {
                throw ValidationException::withMessages([
                    'status' => 'Hanya aplikasi dengan status pending yang bisa ditolak.'
                ]);
            }

            // validasi alasan penolakan
            $request->validate([
                'rejection_reason' => 'required|string',
            ]);

            // update data
            $loan_application->status = 'rejected';
            $loan_application->rejection_reason = $request->input('rejection_reason');
            $loan_application->rejected_at = Carbon::now();

            if ($loan_application->save()) {
                return response()->json(
                    api_format(true, ["Berhasil menolak aplikasi pinjaman"], [], []),
                    200
                );
            }

            return response()->json(
                api_format(false, ["Gagal menolak aplikasi pinjaman"], [], []),
                500
            );
        } catch (\Exception $ex) {
            return response()->json(
                api_format(false, [$ex->getMessage()], [], []),
                500
            );
        }
    }

    public function disburse(LoanApplication $loan_application)
    {
        try {
            // hanya approved yang bisa dicairkan
            if ($loan_application->status !== 'approved') {
                throw ValidationException::withMessages([
                    'status' => 'Hanya aplikasi approved yang bisa dicairkan. Status saat ini: ' . $loan_application->status
                ]);
            }

            // update status
            $loan_application->status = 'disbursed';

            // set approved_at jika belum ada (biar aman)
            if (!$loan_application->approved_at) {
                $loan_application->approved_at = now();
            }

            if ($loan_application->save()) {
                // Generate payment schedule setelah disbursed
                $loan_application->generatePaymentSchedules();

                return response()->json(
                    api_format(true, ["Dana berhasil dicairkan"], [], []),
                    200
                );
            }

            return response()->json(
                api_format(false, ["Gagal mencairkan dana"], [], []),
                500
            );
        } catch (\Exception $ex) {
            return response()->json(
                api_format(false, [$ex->getMessage()], [], []),
                500
            );
        }
    }
}
