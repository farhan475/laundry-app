<?php

namespace App;

use App\Models\ActivityLog;
use App\Models\Log;
use Illuminate\Support\Facades\Auth;
use \Illuminate\Support\Str;

trait LogActivity
{
    protected static array $titleCandidates = ['nama','name','title','judul','kode','code','no_nota','invoice','email'];

    protected static function bootLogActivity(): void
    {
        static::created(fn($m) => self::write('create', self::compose($m, 'create')));
        static::updated(fn($m) => self::write('update', self::compose($m, 'update')));
        static::deleted(fn($m) => self::write('delete', self::compose($m, 'delete')));
    }

    protected static function write(string $action, string $message): void
    {
        try {
            ActivityLog::create([
                'id_user'    => Auth::id(),
                'action'     => $action,
                'ip'         => request()->ip(),
                'user_agent' => request()->userAgent(),
                'message'    => trim(preg_replace('/\s+/', ' ', $message)),
            ]);
        } catch (\Throwable $e) {
            // diamkan agar tidak mengganggu alur utama
        }
    }

    // susun kalimat
    protected static function compose($m, string $action): string
    {
        $actor   = self::actor();
        $verb    = ['create'=>'membuat','update'=>'mengubah','delete'=>'menghapus'][$action] ?? $action;
        $subject = property_exists($m, 'logSubject') && $m->logSubject ? $m->logSubject : self::humanizeTable($m->getTable());
        $title   = method_exists($m, 'logTitle') ? $m->logTitle() : self::guessTitle($m);

        // model boleh override detail lewat logPairs($action). Jika tidak ada, pakai auto.
        $pairsArr = method_exists($m, 'logPairs')
            ? (array) $m->logPairs($action)
            : self::pairsAuto($m, $action);

        $pairs = self::pairsToText($pairsArr);
        $base  = "{$actor} {$verb} {$subject} \"{$title}\" (ID {$m->getKey()})";
        return $pairs ? "{$base} • {$pairs}" : $base;
    }

    protected static function actor(): string
    {
      $u = Auth::user();
      if (!$u) return 'system';
      return strtolower($u->role ?? ($u->nama ?? $u->name ?? 'user'));
    }

    protected static function humanizeTable(string $table): string
    {
        $t = preg_replace('/^(tb|tbl)_/i', '', $table);
        return Str::headline(Str::singular($t)); // tb_pelanggan -> Pelanggan
    }

    protected static function guessTitle($m): string
    {
        foreach (static::$titleCandidates as $f) {
            if (isset($m->{$f}) && $m->{$f} !== null) return (string) $m->{$f};
        }
        return '#'.$m->getKey();
    }

    protected static function pairsToText(array $pairs): string
    {
        if (!$pairs) return '';
        return implode(', ', array_map(fn($k,$v) => "{$k}: {$v}", array_keys($pairs), $pairs));
    }

    protected static function pairsAuto($m, string $action): array
    {
        // model bisa menentukan field penting via: public array $logFields = ['harga','satuan',...]
        $fields = property_exists($m, 'logFields') ? (array) $m->logFields : [];
        $labels = property_exists($m, 'logLabel')  ? (array) $m->logLabel  : [];

        $label = fn($f) => $labels[$f] ?? Str::headline($f);
        $fmt   = function ($f, $v) {
            if ($v === null || $v === '') return '-';
            // deteksi angka uang umum
            if (is_numeric($v) && preg_match('/(harga|total|biaya|amount|saldo|subtotal|bayar|kembalian|tagihan|diskon)/i', $f)) {
                return 'Rp'.number_format((float)$v, 0, ',', '.');
            }
            if (is_bool($v)) return $v ? 'ya' : 'tidak';
            return (string) $v;
        };

        $out = [];
        if ($action === 'create') {
            foreach (array_slice($fields, 0, 3) as $f) {
                if (array_key_exists($f, $m->getAttributes())) {
                    $out[$label($f)] = $fmt($f, $m->{$f});
                }
            }
        } elseif ($action === 'update') {
            $dirty = $m->getDirty();
            $keys  = $fields ? array_values(array_intersect($fields, array_keys($dirty))) : array_keys($dirty);
            foreach (array_slice($keys, 0, 3) as $f) {
                $out[$label($f)] = $fmt($f, $m->getOriginal($f)).' → '.$fmt($f, $m->{$f});
            }
        }
        return $out;
    }
}

