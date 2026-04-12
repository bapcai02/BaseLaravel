<?php

namespace App\Domain\User\Entities;

use App\Models\User as UserModel;

/**
 * Domain user (persistence-agnostic). Maps from {@see UserModel} at the infrastructure edge.
 */
final readonly class User implements \JsonSerializable
{
    public function __construct(
        public int $id,
        public string $name,
        public string $email,
    ) {}

    public static function fromModel(UserModel $model): self
    {
        return new self(
            (int) $model->getKey(),
            (string) $model->name,
            (string) $model->email,
        );
    }

    /**
     * @return array{id: int, name: string, email: string}
     */
    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
        ];
    }
}
