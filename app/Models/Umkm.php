<?php

namespace App\Models;

use App\Traits\DateFormat;
use App\Traits\Uuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Umkm extends Model
{
    use Uuid, DateFormat;

    protected $fillable = [
        'user_id',
        'name',
        'description',
        'address',
        'phone',
        'photo_store'
    ];

    protected $keyType = 'string';

    public $timestamps = true;

    public $incrementing = false;

    protected $hidden = [
        'created_at',
        'updated_at',
        'user_id',
        
    ];

    protected $casts = [
        'id' => 'string'
    ];

    protected $appends = [
        'formattedCreatedAt',
        'formattedUpdatedAt'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    
    public function scopeWhereSearch($query, $search)
    {
        $query->where(function ($query) use ($search) {
            $query->where('name', 'LIKE', '%' . $search . '%')
                ->orWhere('address', 'LIKE', '%' . $search . '%')
                ->orWhere('description', 'LIKE', '%' . $search . '%')
                ->orWhere('phone', 'LIKE', '%' . $search . '%');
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
