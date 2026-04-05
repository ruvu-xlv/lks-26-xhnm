<?php

namespace App\Models;

use App\Traits\DateFormat;
use App\Traits\Uuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;


class LoanApplication extends Model
{
    use Uuid, DateFormat;

    protected $fillable = [
        'umkm_id',
        'amount',
        'interest_rate',
        'tenor_month',
        'purpose',
        'status',
        'rejection_reason',
        'approved_at',
        'rejected_at',
    ];

    protected $keyType = 'string';

    public $timestamps = true;

    public $incrementing = false;

    protected $hidden = [
        'created_at',
        'updated_at',
        'umkm_id',
    ];

    protected $casts = [
        'id' => 'string',
    ];

    protected $appends = [
        'formattedCreatedAt',
        'formattedUpdatedAt'
    ];

    public function umkm()
    {
        return $this->belongsTo(Umkm::class, 'umkm_id', 'id');
    }

    public function paymentSchedule()
    {
        return $this->hasMany(PaymentSchedule::class, 'loan_application_id', 'id');
    }

    public function generatePaymentSchedules()
    {
        $amount = $this->amount;
        $interestRate = $this->interest_rate;
        $tenor = $this->tenor_month;

        $totalInterest = $amount * ($interestRate / 100);
        $totalPayment = $amount + $totalInterest;

        $monthlyPrincipal = $amount / $tenor;
        $monthlyInterest = $totalInterest / $tenor;
        $monthlyAmount = $totalPayment / $tenor;

        $startDate = $this->approved_at ?? now();

        foreach (range(1, $tenor) as $month) {
            $this->paymentSchedule()->create([
                'due_date' => Carbon::parse($startDate)->addMonths($month),
                'amount' => round($monthlyAmount, 2),
                'principal' => round($monthlyPrincipal, 2),
                'interest' => round($monthlyInterest, 2),
                'is_paid' => false,
            ]);
        }
    }

    public function scopeWhereSearch($query, $search)
    {
        $query->where(function ($query) use ($search) {
            $query->where('amount', 'LIKE', '%' . $search . '%')
                ->orWhere('interest_rate', 'LIKE', '%' . $search . '%')
                ->orWhere('tenor_month', 'LIKE', '%' . $search . '%')
                ->orWhere('status', 'LIKE', '%' . $search . '%');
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
