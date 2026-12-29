<?php

namespace App\Http\Controllers;

use App\Models\ActionLog;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class CommentController extends Controller
{
    public function comment(Request $request)
    {
        $validated = $request->validate([
            'productID' => 'required|exists:products,id',
            'message' => 'required|string|max:1000',
        ]);

        $this->actionLog($validated['productID'], 'comment');

        Comment::create([
            'user_id' => Auth::id(),
            'product_id' => $validated['productID'],
            'message' => $validated['message'],
        ]);

        Alert::success('Review Posted', 'Thank you for sharing your review.');

        return back();
    }

    public function actionLog($product_id, $action)
    {
        ActionLog::create([
            'user_id' => Auth::id(),
            'product_id' => $product_id,
            'action' => $action,
        ]);
    }

    public function commentDelete($id)
    {
        Comment::where('id', $id)
            ->where('user_id', Auth::id())
            ->delete();

        Alert::success('Comment Deleted', 'Comment deleted successfully.');

        return back();
    }
}
