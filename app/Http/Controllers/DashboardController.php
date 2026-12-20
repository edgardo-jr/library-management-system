<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        $totalBooks = Book::count();
        $borrowed   = Borrowing::whereNull('returned_at')->count();
        $overdue    = Borrowing::whereNull('returned_at')->where('due_at', '<', now())->count();

        $stats = [
            'books'      => $totalBooks,
            'categories' => Category::count(),
            'available'  => $totalBooks - $borrowed,
            'borrowed'   => $borrowed,
            'overdue'    => $overdue,
            'members'    => User::count(),
        ];

        // books per category (for the bar chart)
        $byCategory    = Category::withCount('books')->orderByDesc('books_count')->get();
        $uncategorized = Book::whereNull('category_id')->count();
        $maxCount      = max($byCategory->max('books_count') ?? 0, $uncategorized, 1);

        $recentBooks = Book::with('category')->orderByDesc('id')->take(5)->get();

        $popularBooks = Book::withCount('borrowings')
            ->has('borrowings')
            ->orderByDesc('borrowings_count')
            ->take(5)
            ->get();

        $myLoans = Borrowing::with('book')
            ->where('user_id', $user->id)
            ->whereNull('returned_at')
            ->orderBy('due_at')
            ->get();

        $overdueLoans = $user->isAdmin()
            ? Borrowing::with(['book', 'user'])
                ->whereNull('returned_at')
                ->where('due_at', '<', now())
                ->orderBy('due_at')
                ->take(5)
                ->get()
            : collect();

        return view('dashboard', compact(
            'stats', 'byCategory', 'uncategorized', 'maxCount',
            'recentBooks', 'popularBooks', 'myLoans', 'overdueLoans'
        ));
    }
}
