<?php

namespace App\Models;

use App\Models\Traits\Sluggable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Permission\Models\Role as BaseRole;


#[Fillable(['name', 'slug', 'guard_name', 'note', 'status'])]
class Role extends BaseRole
{
    /** @use HasFactory<\Database\Factories\RoleFactory> */
    use HasFactory, Sluggable, SoftDeletes;

    protected string $slugSourceColumn = 'name';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }
}