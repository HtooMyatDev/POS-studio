<?php

namespace App\Http\Controllers;

use App\Models\Comment;

use App\Models\ActionLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class CommentController extends Controller
{
    public function comment(Request $request)
    {
        $this->commentValidation($request);
        $this->actionLog($request->productID, "comment");
        Comment::create([
            'user_id' => Auth::user()->id,
            'product_id' => $request->productID,
            'message' => $request->message,
        ]);

        return back();

    }

    public function commentValidation($request)
    {
        $request->validate([
            'message' => 'required',
        ]);
    }

    public function actionLog($product_id, $action)
    {
        ActionLog::create([
            'user_id' => Auth::user()->id,
            'product_id' => $product_id,
            'action' => $action,
        ]);
    }
    public function commentDelete($id)
    {
        Comment::where('id', $id)->delete();
        Alert::success('Comment Deleted', 'Comment Deleted Successfully!');
        return back();
    }
}
