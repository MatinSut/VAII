<?php

namespace App\Models;

use Framework\Core\Model;

class Experience extends Model
{
    protected static ?string $tableName = 'experiences';
    protected static array $columnsMap = [
        'cat_id' => 'catId',
    ];
    protected static ?array $fillable = ['catId', 'comment'];

    public int|string|null $id = null;
    public int|string|null $catId = null;
    public ?string $comment = null;
}
