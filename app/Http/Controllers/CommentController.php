<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CommentController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $this->middleware('auth');

        $data = $request->validate([
            'content' => ['required', 'string', 'max:1000'],
            'rating'  => ['nullable', 'integer', 'min:1', 'max:5'],
            'image'   => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:4096'],
        ]);

        $path = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $name = 'comment-' . Str::random(12) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('comments', $name, 'public');
        }

        Comment::create([
            'product_id' => $product->id,
            'user_id'    => Auth::id(),
            'content'    => $data['content'],
            'rating'     => $data['rating'] ?? null,
            'image'      => $path,
        ]);

        return back()->with('comment_success', 'Gracias por tu opinión.');
    }
}

