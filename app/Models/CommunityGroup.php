<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CommunityGroup extends Model
{
    protected $table = 'community_groups';

    protected $primaryKey = 'groupID';

    protected $fillable = [
        'groupName',
        'groupDescription',
        'category',
    ];

    public function parents(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'community_group_parent',
            'groupID',
            'parentID'
        );
    }

    public function messages(): HasMany
    {
        return $this->hasMany(GroupMessage::class, 'groupID', 'groupID');
    }
}
