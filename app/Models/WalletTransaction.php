<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Casts\Attribute;

use App\Models\User;
use App\Models\Wallet;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WalletTransaction extends Model
{
    use HasFactory;

    protected $fillable = ['trx_id', 'wallet_id', 'user_id', 'sourceable_id', 'sourceable_type', 'method', 'type', 'amount', 'description'];

    public function wallet()
    {
        return $this->belongsTo(Wallet::class, 'wallet_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function sourceable()
    {
        return $this->morphTo();
    }

    protected function acsrmethod(): Attribute
    {
        return Attribute::make(
            get: function (mixed $value, array $attributes) {
                switch ($attributes['method']) {
                    case 'add':
                        $text = 'Add';
                        $color = '16a34a';
                        break;
                    case 'reduce':
                        $text = 'Reduce';
                        $color = 'dc2626';
                        break;

                    default:
                        $text = '';
                        $color = '4b5563';
                        break;
                }
                return [
                    'text' => $text,
                    'color' => $color
                ];
            },
        );
    }

    protected function acsrtype(): Attribute
    {
        return Attribute::make(
            get: function (mixed $value, array $attributes) {
                switch ($attributes['type']) {
                    case 'manual':
                        $text = 'Manual';
                        $color = 'ea580c';
                        $icon = asset('api_icons/top_up.png');
                        break;
                    case 'top_up':
                        $text = 'Top Up';
                        $color = '2563eb';
                        $icon = asset('api_icons/top_up.png');
                        break;
                    case 'buy_ticket':
                        $text = 'Buy Ticket';
                        $color = 'dc2626';
                        $icon = asset('api_icons/top_up.png');
                        break;

                    default:
                        $text = '';
                        $color = '4b5563';
                        $icon='';
                        break;
                }
                return [
                    'text' => $text,
                    'color' => $color,
                    'icon' => $icon,
                ];
            },
        );
    }

    protected function acsrfrom(): Attribute
    {
        return Attribute::make(
            get: function (mixed $value, array $attributes) {
                switch ($attributes['method']) {
                    case 'add':
                        $from = $this->acsrtype['text'] . ($this->sourceable ?  '(#'.$this->sourceable->id.')' : '');
                        break;
                    case 'reduce':
                        $from = $this->user->name;
                        break;

                    default:
                        $from = '';
                        break;
                }
                return $from;
            },
        );
    }

    protected function acsrto(): Attribute
    {
        return Attribute::make(
            get: function (mixed $value, array $attributes) {
                switch ($attributes['method']) {
                    case 'reduce':
                        $to = $this->acsrtype['text'] . ($this->sourceable ?  '(#'.$this->sourceable->id.')' : '');
                        break;
                    case 'add':
                        $to = $this->user->name;
                        break;

                    default:
                        $to = '';
                        break;
                }
                return $to;
            },
        );
    }


}
