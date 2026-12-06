<?php

namespace App\Http\Controllers;

use App\Models\Discussion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * The discussion forum: learners ask about lessons and questions and answer
 * each other. Every signed-in learner can read and post; only the author can
 * delete a discussion.
 */
class ForumController extends Controller
{
    private const PER_PAGE = 15;

    /**
     * Discussions, most recently active first, optionally of one topic (?topik=python).
     */
    public function index(Request $request): View
    {
        $topics = Discussion::topics();
        $topic = $request->query('topik');
        abort_unless($topic === null || in_array($topic, array_keys($topics), true), 404);

        $discussions = Discussion::query()
            ->when($topic, fn ($query) => $query->where('topic', $topic))
            ->with('user')
            ->withCount('replies')
            ->latest('updated_at')
            ->latest('id')
            ->simplePaginate(self::PER_PAGE, pageName: 'halaman')
            ->withQueryString();

        return view('forum.index', [
            'topics' => $topics,
            'topic' => $topic,
            'discussions' => $discussions,
            'user' => $request->user(),
        ]);
    }

    public function create(): View
    {
        return view('forum.create', [
            'topics' => Discussion::topics(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'topic' => ['required', Rule::in(array_keys(Discussion::topics()))],
            'title' => ['required', 'string', 'max:120'],
            'body' => ['required', 'string', 'max:5000'],
        ]);

        $discussion = $request->user()->discussions()->create($data);

        return redirect()->route('forum.show', $discussion)->with('status', 'Diskusimu sudah dikirim.');
    }

    public function show(Request $request, Discussion $discussion): View
    {
        return view('forum.show', [
            'discussion' => $discussion->load('user'),
            'topic' => Discussion::topics()[$discussion->topic],
            'replies' => $discussion->replies()->with('user')->orderBy('id')->get(),
            'user' => $request->user(),
        ]);
    }

    /**
     * Deletes the discussion with its replies.
     */
    public function destroy(Request $request, Discussion $discussion): RedirectResponse
    {
        abort_unless($discussion->isAuthoredBy($request->user()), 403);

        $discussion->delete();

        return redirect()->route('forum')->with('status', 'Diskusimu sudah dihapus.');
    }
}
