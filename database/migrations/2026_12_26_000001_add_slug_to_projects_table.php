<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('projects', 'slug')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->string('slug')->nullable()->unique()->after('title');
            });
        }

        // Backfill slugs for existing rows (unique-ified).
        DB::table('projects')->orderBy('id')->each(function ($project) {
            if (!empty($project->slug)) {
                return;
            }
            $base = Str::slug($project->title) ?: 'project';
            $slug = $base;
            $i = 2;
            while (DB::table('projects')->where('slug', $slug)->where('id', '!=', $project->id)->exists()) {
                $slug = $base . '-' . $i++;
            }
            DB::table('projects')->where('id', $project->id)->update(['slug' => $slug]);
        });
    }

    public function down()
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }
};
