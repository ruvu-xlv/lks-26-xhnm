<?php

namespace App\Traits;

use Illuminate\Support\Str;
use Carbon\Carbon;

trait DateFormat
{

    public function getFormattedCreatedAtAttribute($value)
    {
        return Carbon::parse($this->created_at)->setTimezone('Asia/Jakarta')->format('d F Y H:i');
    }
    
    public function getFormattedUpdatedAtAttribute($value)
    {
        return Carbon::parse($this->updated_at)->setTimezone('Asia/Jakarta')->format('d F Y  H:i');
    }
}
