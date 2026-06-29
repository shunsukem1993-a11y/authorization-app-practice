<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PostPolicy
{
    public function create(User $user)
    {
    // 認証済みユーザーは投稿を作成できる
    return true;
    }

    public function update(User $user, Post $post)
    {
    // 自分の投稿のみ更新できる
    return $user->id === $post->user_id;
    }

    public function delete(User $user, Post $post)
    {
    // 自分の投稿のみ削除できる
    return $user->id === $post->user_id;
    }
}
