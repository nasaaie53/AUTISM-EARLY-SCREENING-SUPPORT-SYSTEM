<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GroupMessage extends Model
{
    protected $table = 'group_messages';

    protected $primaryKey = 'messageID';

    protected $fillable = [
        'parentID',
        'groupID',
        'messageContent',
        'messageDateTime',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'parentID', 'id');
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(CommunityGroup::class, 'groupID', 'groupID');
    }
}
