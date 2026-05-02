<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Frontend\Products\ProductComment;
use Illuminate\Http\Request;

class ProductCommentController extends Controller
{
    public function index(Request $request)
    {
        $query = ProductComment::query()
            ->with(['user', 'productDetail.product'])
            ->latest();

        if ($request->filled('status')) {
            if ($request->status === 'approved') {
                $query->where('approved', true);
            } elseif ($request->status === 'pending') {
                $query->where('approved', false);
            }
        }

        $comments = $query->paginate(30)->withQueryString();

        return view('admin.product-comments.index', compact('comments'));
    }

    public function approve(ProductComment $comment)
    {
        $comment->update(['approved' => true]);

        return back()->with('success', 'Yorum onaylandı.');
    }

    public function reject(ProductComment $comment)
    {
        $comment->update(['approved' => false]);

        return back()->with('success', 'Yorum onayı kaldırıldı.');
    }
}

