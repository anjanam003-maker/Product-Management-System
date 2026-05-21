<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $fillable=['cat_create', 'cat_view', 'cat_edit', 'cat_delete', 'prdct_create', 'prdct_view', 'prdct_edit', 'prdct_delete', 'user_add', 'user_view', 'user_edit', 'user_delete'];
}
