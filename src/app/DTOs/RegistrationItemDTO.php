<?php

namespace App\DTOs;

class RegistrationItemDTO
{
    public function __construct(
        public readonly int $contestantId,
        public readonly ?int $eventCategoryId = null,
        public readonly ?int $contestantClassId = null,
        public readonly float $fee = 0,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            contestantId:      (int) $data['contestant_id'],
            eventCategoryId:   isset($data['event_category_id']) ? (int) $data['event_category_id'] : null,
            contestantClassId: isset($data['contestant_class_id']) ? (int) $data['contestant_class_id'] : null,
            fee:               (float) ($data['fee'] ?? 0),
        );
    }

    public function toArray(): array
    {
        return [
            'contestant_id'       => $this->contestantId,
            'event_category_id'   => $this->eventCategoryId,
            'contestant_class_id' => $this->contestantClassId,
            'fee'                 => $this->fee,
        ];
    }
}
