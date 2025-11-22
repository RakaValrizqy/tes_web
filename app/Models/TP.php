<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TP extends Model
{
    protected $fillable = ['judul','sub_judul','kategori','deadline_tp','deskripsi'];
}
