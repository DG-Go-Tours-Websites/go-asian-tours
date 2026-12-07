<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// The About page on goasiantours.com ends "What Sets Us Apart" with an "Our Commitment to You" list; the copied text
// left it out. Appended once, only when the page exists and does not have it yet (admin edits are kept).
return new class extends Migration
{
    public function up(): void
    {
        $page = DB::table('pages')->where('key', 'about')->first();
        if ($page && ! str_contains((string) $page->content, 'Our Commitment to You')) {
            DB::table('pages')->where('id', $page->id)->update(['content' => $page->content
                .'<h3>Our Commitment to You</h3><ul><li>Tailored service with personal attention</li><li>Access to rare and remarkable destinations</li>'
                .'<li>Ethical, transparent, and sustainable practices</li><li>Discreet luxury with safety and privacy at the core</li></ul>']);
        }
    }

    public function down(): void {}
};
