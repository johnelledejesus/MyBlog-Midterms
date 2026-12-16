
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Create categories table
        Schema::create('categories', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name')->unique();
            $table->timestamps();
        });

        // Create tags table
        Schema::create('tags', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name')->unique();
            $table->timestamps();
        });

        // Add category_id to the existing blogs table
        Schema::table('blogs', function (Blueprint $table) {
            $table->unsignedInteger('category_id')->nullable()->after('user_id');

            $table->foreign('category_id')
                ->references('id')
                ->on('categories')
                ->nullOnDelete();
        });

        // Allow longer blog titles and optional descriptions
        DB::statement(
            'ALTER TABLE blogs MODIFY title VARCHAR(255) NOT NULL'
        );

        DB::statement(
            'ALTER TABLE blogs MODIFY description TEXT NULL'
        );

        // Create the blog-tag relationship table
        Schema::create('blog_tag', function (Blueprint $table) {
            $table->integer('blog_id');
            $table->unsignedInteger('tag_id');

            $table->primary(['blog_id', 'tag_id']);

            $table->foreign('blog_id')
                ->references('id')
                ->on('blogs')
                ->cascadeOnDelete();

            $table->foreign('tag_id')
                ->references('id')
                ->on('tags')
                ->cascadeOnDelete();
        });

        // Insert starter categories
        $now = now();

        DB::table('categories')->insert([
            ['name' => 'Lifestyle', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Technology', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Entertainment', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Campus Life', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // Insert starter tags
        DB::table('tags')->insert([
            ['name' => 'Trending', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'News', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Opinion', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Tips', 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down(): void
    {
        // Remove only the structures added by this migration.
        Schema::dropIfExists('blog_tag');

        Schema::table('blogs', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn('category_id');
        });

        Schema::dropIfExists('tags');
        Schema::dropIfExists('categories');

        // Intentionally keep the widened title and nullable description.
        // This avoids losing existing blog data during rollback.
    }
};
