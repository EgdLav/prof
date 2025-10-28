<?php

namespace App\Http\Resources;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $liked = false;
        $token = request()->bearerToken();
        if ($token) {
            $user = User::query()->firstWhere('token', $token);
            if ($user) {
                $liked = $this->likedBy->contains($user->id);
            }
        }

        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'img' => $this->img,
            'liked_it' => $liked,
            'count_likes' => $this->likedBy->count(),
            'post_maker_id' => $this->user_id,
            'created_at' => $this->created_at,
        ];
    }
}
