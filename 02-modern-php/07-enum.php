<?php
declare(strict_types=1);

enum Status: string
{
    case Draft = 'draft';
    case Published = 'published';

    public function label(): string
    {
        return ucfirst($this->value);
    }
}

$status = Status::from('published');

echo $status->label(), PHP_EOL;
var_dump($status === Status::Published);
