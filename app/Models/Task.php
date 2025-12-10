<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\CarbonPeriod;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class Task extends Model
{
    protected $fillable = [
        'project_id', 'title', 'description', 'priority', 'deadline', 'status'
    ];

    // Biar bisa di format tanggalnya.
    protected $casts = [
        'deadline' => 'date',
    ];

    // Relasi dengan Project.
    public function project() {
        return $this->belongsTo(Project::class);
    }



    public static function completionPercentage() {
        $total = static::count();
        if ($total === 0) {
            return 0;
        }
        $done = static::where('status', 4)->count();
        return round(($done / $total) * 100, 2);
    }



    public static function completedTasksByMonth($year = null, $month = null){
        // Default tahun ini.
        $year = $year ?? now()->year;
        $query = static::where('status', 4) 
            ->whereYear('updated_at', $year);
        // Kalau perlu yang bulan.    
        if ($month !== null) {
            $query->whereMonth('updated_at', $month);
        }

        // Jika tidak filter bulan spesifik, kelompokkan per bulan
        if ($month === null) {
            $results = $query->select(
                    DB::raw('MONTH(updated_at) as month_number'),
                    DB::raw('MONTHNAME(updated_at) as month_name'),
                    DB::raw('COUNT(*) as total_done')
                )
                ->groupBy('month_number', 'month_name')
                ->orderBy('month_number')
                ->get()
                ->keyBy('month_number')
                ->map(fn($item) => (int) $item->total_done);
        } else {
            // Kalau ambil spesifik 1 bulan doank.
            return $query->count();
        }

        // Pastikan semua bulan (1-12) ada, default 0 jika tidak ada data
        $fullYear = [];
        for ($i = 1; $i <= 12; $i++) {
            $fullYear[$i] = $results[$i] ?? 0;
        }
        return $fullYear;
    }


    public function getIsOverdueAttribute() {
        if ($this->status == 4) {
            return false;
        }
        if (is_null($this->deadline)) {
            return false;
        }
        return $this->deadline < now()->toDateString();
    }


}
