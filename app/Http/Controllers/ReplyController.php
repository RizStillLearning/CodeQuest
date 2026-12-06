<?php

namespace App\Http\Controllers;

use App\Models\Discussion;
use App\Models\Reply;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Replies on a discussion page (ForumController@show).
 */
class ReplyController extends Controller
{
    public function store(Request $request, Discussion $discussion): RedirectResponse
    {
        $data = $request->validate([
            'body' => ['required', 'string', 'max:5000'],
        ]);

        $reply = $discussion->replies()->create([...$data, 'user_id' => $request->user()->id]);

        return redirect()->to(route('forum.show', $discussion).'#balasan-'.$reply->id)->with('status', 'Balasanmu sudah dikirim.');
    }

    public function destroy(Request $request, Discussion $discussion, Reply $reply): RedirectResponse
    {
        abort_unless($reply->isAuthoredBy($request->user()), 403);

        $reply->delete();

        return redirect()->to(route('forum.show', $discussion).'#balasan')->with('status', 'Balasanmu sudah dihapus.');
    }
}
