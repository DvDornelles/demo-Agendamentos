<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    protected $fillable = [
        'status',
        'service',
        'price',
        'starts_at',
        'ends_at',
        'client_id',
        'barber_id',
        'cut_id',
    ];

    protected function casts(): array{ //converte os horários em datas manipuláveis pelo laravel, Carbon --> pesquisar
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    public function client(): BelongsTo{ //faz com que pertença a um client, barber e cut
        return $this->belongsTo(User::class, 'client_id'); //precisa apontar especificamente para a tabela users. Ele procuraria em clients, que não existe.
    }
    public function barber(): BelongsTo{
        return $this->belongsTo(User::class, 'barber_id');
    }
    public function cut(): BelongsTo{
        return $this->belongsTo(Cut::class); //como tem o mesmo nome da tabela, ele encontra.
    }

}
