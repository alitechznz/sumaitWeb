<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use App\Models\Page;
use App\Models\Post;
use App\Models\Event;
use App\Models\Program;
use App\Models\Faculty;
use App\Models\Staff;
use App\Models\Publication;
use App\Models\Download;

class SitemapController extends Controller
{
    /**
     * Generate sitemap.xml
     */
    public function index(): Response
    {
        $urls = [];

        // Static routes
        $urls[] = url('/');
        $urls[] = url('/about');
        $urls[] = url('/admissions');

        // Dynamic models
        foreach (Page::where('is_published', true)->get() as $page) {
            $urls[] = url('/pages/' . $page->slug);
        }
        foreach (Post::published()->get() as $post) {
            $urls[] = url('/news/' . $post->slug);
        }
        foreach (Event::where('is_published', true)->get() as $event) {
            $urls[] = url('/events/' . $event->slug);
        }
        foreach (Program::where('is_active', true)->get() as $program) {
            $urls[] = url('/programs/' . $program->slug);
        }
        foreach (Faculty::all() as $faculty) {
            $urls[] = url('/faculties/' . $faculty->slug);
        }
        foreach (Staff::all() as $staff) {
            $urls[] = url('/staff/' . $staff->slug);
        }
        foreach (Publication::all() as $pub) {
            $urls[] = url('/publications/' . $pub->id);
        }
        foreach (Download::all() as $dl) {
            $urls[] = url('/downloads/' . $dl->slug);
        }

        $xml = view('sitemap.xml', compact('urls'))->render();

        return response($xml, 200)
            ->header('Content-Type', 'application/xml');
    }

    /**
     * robots.txt
     */
    public function robots(): Response
    {
        $content = <<<TXT
User-agent: *
Disallow:

Sitemap: {url('/sitemap.xml')}
TXT;

        return response($content, 200)
            ->header('Content-Type', 'text/plain');
    }
}
