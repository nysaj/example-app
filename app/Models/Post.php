<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    // 安全に一括保存を許可するカラム一覧（マスアサインメント対策）
    protected $fillable = ['user_id', 'title', 'body'];

    // 記事（子）から見た親ユーザーへのリレーション
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
