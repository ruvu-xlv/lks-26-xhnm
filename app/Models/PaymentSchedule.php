<?php

namespace App\Models;

use App\Traits\DateFormat;
use App\Traits\Uuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class PaymentSchedule extends Model
{
    use Uuid, DateFormat;

    protected $fillable = [
        'loan_application_id',
        'due_date',
        'amount',
        'principal',
        'interest',
        'is_paid',
        'paid_at',
    ];

    protected $keyType = 'string';

    public $timestamps = true;

    public $incrementing = false;

    protected $hidden = [
        'created_at',
        'updated_at',
        'loan_application_id',
    ];

    protected $casts = [
        'id' => 'string',
    ];

    protected $appends = [
        'formattedCreatedAt',
        'formattedUpdatedAt'
    ];

    public function loanApplication()
    {
        return $this->belongsTo(LoanApplication::class, 'loan_application_id', 'id');
    }

    public function scopeWhereSearch($query, $search)
    {
        $query->where(function ($query) use ($search) {
            $query->where('due_date', 'LIKE', '%' . $search . '%')
                ->orWhere('is_paid', 'LIKE', '%' . $search . '%')
                ->orWhere('paid_at', 'LIKE', '%' . $search . '%');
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

    public static function createWebapp($request)
    {
        try {
            $data = $request->validated();
            DB::beginTransaction();
            if ($model = self::create($data)) {
                //
            }
            DB::commit();
            return $model ?? false;
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e->getMessage());
            $success = api_format(false, ["message" => $e->getMessage()], [], []);
            return response()->json($success, 500);
        }
    }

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
