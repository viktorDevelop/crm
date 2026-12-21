<?php

namespace crm\models;

use crm\core\PrototypeModel;

class AriaSection extends PrototypeModel
{
    public ?int $id;
    public int $template_id;
    public string $name;
    public int $sort;

    protected function getTable(): string
    {
        return  self::class;
    }
}