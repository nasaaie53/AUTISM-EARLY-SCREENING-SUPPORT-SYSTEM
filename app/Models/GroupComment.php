<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GroupComment extends Model
{
    protected $table = 'group_comments';

    protected $primaryKey = 'commentID';

    protected $fillable = [
        'messageID',
        'parentID',
        'commentContent',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'parentID', 'id');
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(GroupMessage::class, 'messageID', 'messageID');
    }
}
