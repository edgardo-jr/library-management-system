<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;

class BorrowingController extends Controller
{
    public const LOAN_DAYS = 7;   // how long a book can be kept
    public const MAX_LOANS = 3;   // how many books one person can hold at once

    /** Loans list. Admin sees everybody's loans, staff only their own. */
    public function index(Request $request)
    {
        $user   = $request->user();
        $status = $request->input('status', 'active');

        $loans = Borrowing::with(['book.category', 'user'])
            ->when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
            ->when($status === 'active', fn ($q) => $q->whereNull('returned_at'))
            ->when($status === 'overdue', fn ($q) => $q->whereNull('returned_at')->where('due_at', '<', now()))
            ->when($status === 'returned', fn ($q) => $q->whereNotNull('returned_at'))
            ->orderByDesc('borrowed_at')
            ->paginate(10)
            ->withQueryString();

        return view('borrowings.index', compact('loans', 'status'));
    }

    /** Borrow a book. */
    public function store(Request $request, Book $book)
    {
        $user = $request->user();

        if ($book->activeBorrowing()->exists()) {
            return back()->with('error', 'Sorry, that book is already borrowed.');
        }

        $activeLoans = Borrowing::where('user_id', $user->id)->whereNull('returned_at')->count();
        if ($activeLoans >= self::MAX_LOANS) {
            return back()->with('error', 'You can only borrow ' . self::MAX_LOANS . ' books at a time. Return one first.');
        }

        Borrowing::create([
            'book_id'     => $book->id,
            'user_id'     => $user->id,
            'borrowed_at' => now(),
            'due_at'      => now()->addDays(self::LOAN_DAYS),
        ]);

        return back()->with('success', "You borrowed \"{$book->title}\". Please return it within " . self::LOAN_DAYS . ' days.');
    }

    /** Return a book. Only the borrower or an admin can do it. */
    public function returnBook(Request $request, Borrowing $borrowing)
    {
        $user = $request->user();

        if ($borrowing->user_id !== $user->id && ! $user->isAdmin()) {
            abort(403);
        }

        if ($borrowing->isReturned()) {
            return back()->with('error', 'That book was already returned.');
        }

        $borrowing->update(['returned_at' => now()]);

        return back()->with('success', "\"{$borrowing->book->title}\" was returned. Thank you!");
    }
}
