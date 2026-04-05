<?php

namespace App\Models;

use App\Traits\DateFormat;
use App\Traits\Uuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Payment extends Model
{
    use Uuid, DateFormat;

    protected $fillable = [
        'payment_schedule_id',
        'amount_paid',
        'payment_method',
        'payment_date',
        'reference_number',
        'notes',
        'proof_payment',
        'status',
    ];

    protected $keyType = 'string';

    public $timestamps = true;

    public $incrementing = false;

    protected $hidden = [
        'created_at',
        'updated_at',
        // 'loan_application_id',
        'payment_schedule_id',
    ];

    protected $casts = [
        'id' => 'string',
    ];

    protected $appends = [
        'formattedCreatedAt',
        'formattedUpdatedAt'
    ];

    public function paymentSchedule()
    {
        return $this->belongsTo(PaymentSchedule::class, 'payment_schedule_id', 'id');
    }

    public function scopeWhereSearch($query, $search)
    {
        $query->where(function ($query) use ($search) {
            $query->where('payment_method', 'LIKE', '%' . $search . '%')
                ->orWhere('status', 'LIKE', '%' . $search . '%')
                ->orWhere('reference_number', 'LIKE', '%' . $search . '%')
                ->orWhere('payment_date', 'LIKE', '%' . $search . '%');
        });
    }

    public function scopeApplyFilters($query, array $filters)
    {
        $filters = collect($filters);
        if ($filters->get('search')) {
            $query->whereSearch($filters->get('search'));
        }
    }

    public function scopePaginateData($query, $limit)
    {
        if ($limit == 'all') {
            return collect(['data' => $query->get()]);
        }

        return $query->paginate($limit);
    }


    public static function createWebapp(array $data)
    {
        try {
            DB::beginTransaction();
            $model = self::create($data);
            DB::commit();
            return $model ?? false;
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(api_format(false, ["message" => $e->getMessage()], [], []), 500);
        }
    }

    // public static function createWebapp($request)
    // {
    //     try {
    //         $data = $request->validated();
    //         DB::beginTransaction();
    //         if ($model = self::create($data)) {
    //             //
    //         }
    //         DB::commit();
    //         return $model ?? false;
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         dd($e->getMessage());
    //         $success = api_format(false, ["message" => $e->getMessage()], [], []);
    //         return response()->json($success, 500);
    //     }
    // }

    public function updateWebapp($request)
    {
        try {
            $data = $request->validated();
            if ($this->update($data)) {
            }
            DB::commit();
            return $this ?? false;
        } catch (\Exception $e) {
            DB::rollBack();
            $success = api_format(false, ["message" => $e->getMessage()], [], []);
            return response()->json($success, 500);
        }
    }
}
