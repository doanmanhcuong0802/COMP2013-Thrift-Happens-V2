<?php
declare(strict_types=1);

class TaskForm
{
    private string $title;
    private int $priority;
    private array $errors = [];

    public function __construct(string $title, string $priority)
    {
        $this->title = trim($title);

        $trimmedPriority = trim($priority);

        $validatedPriority = filter_var(
            $trimmedPriority,
            FILTER_VALIDATE_INT
        );

        $this->priority = $validatedPriority === false
            ? 0
            : $validatedPriority;

        if ($this->title === '') {
            $this->errors[] = 'Title is required.';
        }

        if (strlen($this->title) > 100) {
            $this->errors[] = 'Title must be at most 100 characters.';
        }

        if (
            $validatedPriority === false ||
            !in_array($this->priority, [1, 2, 3], true)
        ) {
            $this->errors[] = 'Priority must be 1, 2 or 3.';
        }
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getPriority(): int
    {
        return $this->priority;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    public function isValid(): bool
    {
        return count($this->errors) === 0;
    }
}
