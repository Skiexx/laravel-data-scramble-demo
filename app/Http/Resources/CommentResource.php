<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property int $id
 * @property string $body
 * @property string $author_name
 * @property string $author_email
 * @property int|null $parent_id
 * @property string $created_at
 */
class CommentResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'body' => $this->body,
            'author_name' => $this->author_name,
            'author_email' => $this->author_email,
            'parent_id' => $this->parent_id,
            'created_at' => $this->created_at,
        ];
    }
}
