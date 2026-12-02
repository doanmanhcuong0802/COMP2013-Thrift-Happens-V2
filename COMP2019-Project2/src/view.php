<?php
declare(strict_types=1);

function getPriorityLabel(int $priority): string
{
    if ($priority === 1) {
        return 'High';
    }

    if ($priority === 2) {
        return 'Medium';
    }

    if ($priority === 3) {
        return 'Low';
    }

    return '';
}

function getTaskLine(array $task): string
{
    $title = htmlspecialchars($task['title']);

    $priority = getPriorityLabel($task['priority']);

    $status = $task['done'] === 1 ? 'Done' : 'Open';

    return $title . ' (' . $priority . ', ' . $status . ')';
}
