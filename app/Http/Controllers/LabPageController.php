<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class LabPageController extends Controller
{
    private function entries(): array
    {
        return [
            1 => ['id' => 1, 'title' => 'First journal entry'],
            2 => ['id' => 2, 'title' => 'Learning named routes'],
        ];
    }

    public function index(): View
    {
        return view('lab.index', ['posts' => array_values($this->entries())]);
    }

    public function show(int $id): View
    {
        $posts = $this->entries();
        abort_unless(isset($posts[$id]), 404);

        return view('lab.show', ['post' => $posts[$id]]);
    }

    public function summary(int $id): JsonResponse
    {
        $posts = $this->entries();
        abort_unless(isset($posts[$id]), 404);

        return response()->json([
            'id' => $posts[$id]['id'],
            'summary' => "Summary of: {$posts[$id]['title']}",
            'detail_url' => route('lab.posts.show', ['id' => $id]),
        ]);
    }
}
