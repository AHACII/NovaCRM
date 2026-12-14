<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Role extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'description',
    ];

    public function permissions()
    {
        return $this->belongsToMany(
            Permission::class,
            'permission_role'
        );
    }

    public function hasPermission(string $permission): bool
    {
        return $this->permissions()
            ->where('code', $permission)
            ->exists();
    }
}