<?php

namespace App\Models;

use Database\Factories\BunnyFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['name', 'breed', 'age', 'gender', 'description', 'image_path', 'credit'])]
class Bunny extends Model
{
    /** @use HasFactory<BunnyFactory> */
    use HasFactory;

    public const GENDERS = ['Jantan', 'Betina'];

    /**
     * Get the user who registered this bunny.
     *
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the public URL for the bunny's picture (served through the storage:link symlink).
     */
    public function imageUrl(): string
    {
        return asset('storage/'.ltrim($this->image_path, '/'));
    }
}
