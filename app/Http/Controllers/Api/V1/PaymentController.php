<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\PaymentRequest;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PaymentController extends Controller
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

            $models = Payment::with(['paymentSchedule', 'paymentSchedule.loanApplication:id,umkm_id,amount,status', 'paymentSchedule.loanApplication.umkm:id,name,user_id', 'paymentSchedule.loanApplication.umkm.user:id,name']);

            // Kalau role-nya bukan admin, filter
            if (!in_array($userRole, ['super-admin', 'admin', 'manager'])) {
                $models = $models->whereHas('paymentSchedule.loanApplication.umkm', function ($query) use ($user) {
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
     * Display the specified resource.
     */
    public function show(Payment $payment)
    {
        try {
            // load relasi yang diperlukan untuk menampilkan detail pembayaran
            $payment->load('loanApplication:id,umkm_id,amount,status', 'loanApplication.umkm:id,name,user_id', 'loanApplication.umkm.user:id,name');

            $response = api_format(true, [], $payment->toArray(), []);
            return response()->json($response, 200);
        } catch (\Exception $ex) {
            $exception = api_format(false, [$ex->getMessage()], [], []);
            return response()->json($exception, 500);
        }
    }

    // public function pay(PaymentRequest $request)
    // {
    //     try {
    //         $proofPaymentPath = null;

    //         // Handle file upload jika ada
    //         if ($request->hasFile('proof_payment') && $request->file('proof_payment')->isValid()) {
    //             $file = $request->file('proof_payment');
    //             $filename = uniqid('payment_', true) . '.' . $file->getClientOriginalExtension();

    //             // Simpan file di storage/app/public/payments
    //             $proofPaymentPath = $file->storeAs('payments', $filename, 'public');
    //         }

    //         // Ambil data validasi dari request
    //         $paymentData = $request->validated();

    //         // Masukkan path file final jika ada
    //         if ($proofPaymentPath) {
    //             $paymentData['proof_payment'] = $proofPaymentPath;
    //         }

    //         // Simpan payment
    //         $payment = Payment::createWebapp($paymentData);

    //         if ($payment) {
    //             // Set tanggal pembayaran
    //             $payment->payment_date = now();
    //             $payment->save();

    //             // Response sukses, tanpa menampilkan data
    //             return response()->json(api_format(true, ["Berhasil menambahkan data"], [], []), 200);
    //         }

    //         return response()->json(api_format(false, ["Gagal menambahkan data"], [], []), 400);
    //     } catch (\Exception $ex) {
    //         return response()->json(api_format(false, [$ex->getMessage()], [], []), 500);
    //     }
    // }

    public function pay(PaymentRequest $request)
    {
        try {

            $proofPaymentPath = null;

            // Handle file upload jika ada
            if ($request->hasFile('proof_payment') && $request->file('proof_payment')->isValid()) {
                $file = $request->file('proof_payment');
                $filename = uniqid('payment_', true) . '.' . $file->getClientOriginalExtension();

                // Simpan file di storage/app/public/payments
                $proofPaymentPath = $file->storeAs('payments', $filename, 'public');
            }

            // Ambil data validasi dari request
            $paymentData = $request->validated();

            // Masukkan path file jika ada
            if ($proofPaymentPath) {
                $paymentData['proof_payment'] = $proofPaymentPath;
            }

            // Simpan payment
            $payment = Payment::createWebapp($paymentData);

            if ($payment) {
                $payment->payment_date = now();
                $payment->save();

                $response = api_format(true, ["Berhasil menambahkan data"], [], []);
                return response()->json($response, 200);
            }

            $response = api_format(false, ["Gagal menambahkan data"], [], []);
            return response()->json($response, 400);
        } catch (\Exception $ex) {
            $exception = api_format(false, ["message" => $ex->getMessage()], [], []);
            return response()->json($exception, 500);
        }
    }

    public function paid(Payment $payment)
    {
        try {

            // Update status payment
            $payment->status = 'paid';
            $payment->save();

            // Update payment_schedule terkait
            $schedule = $payment->paymentSchedule;

            if ($schedule) {
                $schedule->is_paid = 1;
                $schedule->paid_at = now();
                $schedule->save();
            }

            $response = api_format(true, ["Pembayaran disetujui"], [], []);
            return response()->json($response, 200);
        } catch (\Exception $ex) {
            $exception = api_format(false, ["message" => $ex->getMessage()], [], []);
            return response()->json($exception, 500);
        }
    }

    public function failed(Request $request, Payment $payment)
    {
        try {

            // Validasi notes wajib diisi
            $request->validate([
                'notes' => 'required|string|max:255'
            ]);

            // Update payment
            $payment->status = 'failed';
            $payment->notes = $request->notes;
            $payment->save();

            $response = api_format(true, ["Pembayaran ditolak"], [], []);
            return response()->json($response, 200);
        } catch (\Exception $ex) {
            $exception = api_format(false, ["message" => $ex->getMessage()], [], []);
            return response()->json($exception, 500);
        }
    }
}
