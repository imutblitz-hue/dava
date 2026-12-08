<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aspirasi extends Model
{
    public const STATUS = ['menunggu', 'proses', 'selesai'];

    protected $guarded = [];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** Hitung jumlah per status. Bisa dibatasi dengan query tertentu. */
    public static function ringkas($query = null): array
    {
        $hasil = ($query ?? static::query())
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return collect(self::STATUS)
            ->mapWithKeys(fn ($s) => [$s => (int) ($hasil[$s] ?? 0)])
            ->all();
    }
}