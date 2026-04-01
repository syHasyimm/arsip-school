<?php

namespace App\Livewire;

use App\Models\Archive;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Dashboard extends Component
{
    public function render()
    {
        /** @var User $user */
        $user = Auth::user();
        $isAdmin = $user->isAdmin();

        if ($isAdmin) {
            $stats = [
                'total_archives' => Archive::count(),
                'total_users' => User::where('role', 'guru')->count(),
                'total_categories' => Category::count(),
                'verified_archives' => Archive::where('is_verified', true)->count(),
            ];
            $recentArchives = Archive::with(['user', 'category'])
                ->latest()
                ->take(5)
                ->get();
        } else {
            $stats = [
                'total_archives' => Archive::where('user_id', $user->id)->count(),
                'total_categories' => Archive::where('user_id', $user->id)->distinct('category_id')->count('category_id'),
                'verified_archives' => Archive::where('user_id', $user->id)->where('is_verified', true)->count(),
                'pending_archives' => Archive::where('user_id', $user->id)->where('is_verified', false)->count(),
            ];
            $recentArchives = Archive::with(['category'])
                ->where('user_id', $user->id)
                ->latest()
                ->take(5)
                ->get();
        }

        $archivesByCategory = Category::withCount(['archives' => function ($query) use ($user, $isAdmin) {
            if (!$isAdmin) {
                $query->where('user_id', $user->id);
            }
        }])->orderBy('sort_order')->get();

        return view('livewire.dashboard', compact('stats', 'recentArchives', 'archivesByCategory', 'isAdmin'));
    }
}
