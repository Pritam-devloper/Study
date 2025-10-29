<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Discussion;
use App\Models\Course;
use App\Models\Comment;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class DiscussionController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $discussions = Discussion::with('user', 'course', 'comments')->latest()->paginate(12);
        return view('discussions.index', compact('discussions'));
    }

    public function create()
    {
        $courses = Course::all();
        return view('discussions.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'topic' => 'required|string|max:255',
            'content' => 'required|string',
            'course_id' => 'nullable|exists:courses,id',
        ]);

        $validated['user_id'] = $request->user()->id;

        Discussion::create($validated);

        return redirect()->route('discussions.index')->with('success', 'Discussion created successfully!');
    }

    public function show(Discussion $discussion)
    {
        $discussion->load('user', 'course', 'comments.user');
        return view('discussions.show', compact('discussion'));
    }

    public function storeComment(Request $request, Discussion $discussion)
    {
        $validated = $request->validate([
            'comment' => 'required|string',
        ]);

        $validated['user_id'] = $request->user()->id;
        $validated['discussion_id'] = $discussion->id;

        Comment::create($validated);

        return redirect()->route('discussions.show', $discussion)->with('success', 'Comment added successfully!');
    }

    public function edit(Discussion $discussion)
    {
        $this->authorize('update', $discussion);
        $courses = Course::all();
        return view('discussions.edit', compact('discussion', 'courses'));
    }

    public function update(Request $request, Discussion $discussion)
    {
        $this->authorize('update', $discussion);
        
        $validated = $request->validate([
            'topic' => 'required|string|max:255',
            'content' => 'required|string',
            'course_id' => 'nullable|exists:courses,id',
        ]);

        $discussion->update($validated);

        return redirect()->route('discussions.show', $discussion)->with('success', 'Discussion updated successfully!');
    }

    public function destroy(Discussion $discussion)
    {
        $this->authorize('delete', $discussion);
        $discussion->delete();

        return redirect()->route('discussions.index')->with('success', 'Discussion deleted successfully!');
    }
}
