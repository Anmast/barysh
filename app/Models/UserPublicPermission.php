<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserPublicPermission extends Model
{
    protected $fillable = [
        'user_id',
        'can_comment',
        'can_post_ads',
        'can_post_services',
        'can_submit_news',
        'can_edit_own_ads',
        'can_edit_own_services',
        'can_skip_moderation',
    ];

    protected $casts = [
        'can_comment'            => 'boolean',
        'can_post_ads'           => 'boolean',
        'can_post_services'      => 'boolean',
        'can_submit_news'        => 'boolean',
        'can_edit_own_ads'       => 'boolean',
        'can_edit_own_services'  => 'boolean',
        'can_skip_moderation'    => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
