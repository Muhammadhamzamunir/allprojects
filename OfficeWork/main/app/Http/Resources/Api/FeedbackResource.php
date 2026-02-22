<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class FeedbackResource extends JsonResource
{
    /**
     * @param $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'type' => $this->type,
            'uid' => $this->uid,
            'comment' => $this->comment,
            'created_by' => $this->created_by,
            'status' => $this->status,
            'votes' => $this->votes,
            'parent_id'=>$this->parent_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'replies' => FeedbackResource::collection($this->whenLoaded('replies')),
        ];
    }
}
