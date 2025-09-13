<?php

use Illuminate\Support\Facades\Route;

use App\Livewire\HomePage;
use App\Livewire\NewsIndex;
use App\Livewire\NewsShow;
use App\Livewire\EventIndex;
use App\Livewire\EventShow;
use App\Livewire\ProgramFinder;
use App\Livewire\StaffIndex;
use App\Livewire\StaffShow;
use App\Livewire\PublicationIndex;
use App\Livewire\StaticPage;
use App\Livewire\Admin\DownloadsTable;
use App\Livewire\Admin\EventsTable;
use App\Livewire\Admin\FacultiesTable;
use App\Livewire\Admin\NewsTable;
use App\Livewire\Admin\PagesTable;
use App\Livewire\Admin\PostsTable;
use App\Livewire\Admin\ProgramsTable;
use App\Livewire\Admin\PublicationsTable;
use App\Livewire\Admin\StaffTable;
use App\Http\Controllers\SitemapController;


Route::get('/', HomePage::class)->name('home');
Route::get('/news', NewsIndex::class)->name('news.index');
Route::get('/news/{slug}', NewsShow::class)->name('news.show');
Route::get('/events', EventIndex::class)->name('events.index');
Route::get('/events/{slug}', EventShow::class)->name('events.show');
Route::get('/programs', ProgramFinder::class)->name('programs');
Route::get('/staff', StaffIndex::class)->name('staff.index');
Route::get('/staff/{slug}', StaffShow::class)->name('staff.show');
Route::get('/research/publications', PublicationIndex::class)->name('pubs.index');
Route::get('/page/{slug}', StaticPage::class)->name('page');

// // Sitemaps & robots
// Route::view('/robots.txt','seo.robots');
// Route::get('/sitemap.xml', [\App\Http\Controllers\SitemapController::class,'index']);
Route::get('/sitemap.xml', [SitemapController::class, 'index']);
Route::get('/robots.txt', [SitemapController::class, 'robots']);


Route::middleware(['auth','role:admin|editor'])->prefix('admin')->group(function(){
    Route::get('/news', NewsTable::class)->name('admin.news');
});

// Route::view('/', 'welcome');

// Route::view('dashboard', 'dashboard')
//     ->middleware(['auth', 'verified'])
//     ->name('dashboard');

// Route::view('profile', 'profile')
//     ->middleware(['auth'])
//     ->name('profile');

require __DIR__.'/auth.php';
