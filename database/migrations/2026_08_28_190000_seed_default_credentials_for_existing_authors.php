<?php

use App\Models\Author;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $defaultPassword = Hash::make('password');

        Author::withTrashed()->each(function (Author $author) use ($defaultPassword): void {
            $dirty = false;

            if (blank($author->email)) {
                $slug = $author->slug ?: Str::slug($author->name ?: 'author');
                if (empty($slug)) {
                    $slug = 'author';
                }
                $author->email = $slug . '-' . $author->id . '@author.granthobazar.com';
                $dirty = true;
            }

            if (blank($author->password)) {
                $author->password = $defaultPassword;
                $dirty = true;
            }

            if (blank($author->email_verified_at)) {
                $author->email_verified_at = now();
                $dirty = true;
            }

            if ($dirty) {
                $author->save();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No reverse necessary for seeded default credentials
    }
};
